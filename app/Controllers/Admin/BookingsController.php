<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingRequestModel;
use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class BookingsController extends BaseController
{
    private array $allowedStatuses = ['new', 'confirmed', 'completed', 'cancelled'];
    private array $allowedSources = ['website', 'phone', 'walkin', 'admin'];

    public function index(): string
    {
        $status = strtolower(trim((string) $this->request->getGet('status')));
        $query = trim((string) $this->request->getGet('q'));
        $dateFrom = trim((string) $this->request->getGet('date_from'));
        $dateTo = trim((string) $this->request->getGet('date_to'));

        $model = new BookingRequestModel();
        if (in_array($status, $this->allowedStatuses, true)) {
            $model->where('status', $status);
        } else {
            $status = '';
        }

        if ($query !== '') {
            $model->groupStart()
                ->like('name', $query)
                ->orLike('email', $query)
                ->orLike('phone', $query)
                ->orLike('service', $query)
                ->groupEnd();
        }

        if ($this->isValidDate($dateFrom)) {
            $model->where('DATE(appointment_at) >=', $dateFrom);
        } else {
            $dateFrom = '';
        }

        if ($this->isValidDate($dateTo)) {
            $model->where('DATE(appointment_at) <=', $dateTo);
        } else {
            $dateTo = '';
        }

        $bookings = $model
            ->orderBy('appointment_at', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        return view('admin/bookings/index', [
            'title'       => 'Modul Programari',
            'bookings'    => $bookings,
            'pager'       => $model->pager,
            'statusList'  => $this->allowedStatuses,
            'status'      => $status,
            'query'       => $query,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
            'statusStats' => $this->statusStats(),
        ]);
    }

    public function calendar(): string
    {
        $monthStart = $this->normalizeMonthStart((string) $this->request->getGet('month'));
        $month = $monthStart->format('Y-m');
        $monthEnd = (clone $monthStart)->modify('+1 month');
        $selectedDate = $this->normalizeDayInMonth((string) $this->request->getGet('day'), $month)
            ?? date('Y-m-d');

        if (substr($selectedDate, 0, 7) !== $month) {
            $selectedDate = $monthStart->format('Y-m-d');
        }

        $rows = $this->fetchMonthBookings($monthStart, $monthEnd);
        $daySummary = [];
        $bookingsByDay = [];

        foreach ($rows as $row) {
            $dateKey = $this->extractBookingDate($row);
            if ($dateKey === null || substr($dateKey, 0, 7) !== $month) {
                continue;
            }

            if (! isset($daySummary[$dateKey])) {
                $daySummary[$dateKey] = [
                    'total' => 0,
                    'new' => 0,
                    'confirmed' => 0,
                    'completed' => 0,
                    'cancelled' => 0,
                    'time_ranges' => [],
                    'day_window' => '',
                    'booking_lines' => [],
                    'booking_preview' => [],
                    'booking_more' => 0,
                ];
            }

            $status = (string) ($row['status'] ?? 'new');
            $daySummary[$dateKey]['total']++;
            if (isset($daySummary[$dateKey][$status])) {
                $daySummary[$dateKey][$status]++;
            }

            $serviceName = trim((string) ($row['service'] ?? ''));
            $row['display_time'] = $this->extractBookingTime($row);
            $displayEndTime = $this->extractBookingEndTime($row);
            $startMinutes = $this->timeToMinutes($row['display_time']);
            $endMinutes = $this->timeToMinutes($displayEndTime);
            if ($startMinutes >= 0 && $endMinutes >= 0) {
                $daySummary[$dateKey]['time_ranges'][] = [
                    'label' => $row['display_time'] . '-' . $displayEndTime,
                    'start' => $startMinutes,
                    'end' => $endMinutes,
                ];
            }

            $intervalLabel = ($startMinutes >= 0 && $endMinutes >= 0)
                ? ($row['display_time'] . '-' . $displayEndTime)
                : ($row['display_time'] !== '--:--' ? $row['display_time'] : 'Ora indisponibila');
            $label = trim($intervalLabel . ' ' . ($serviceName !== '' ? $serviceName : 'Serviciu'));
            $tone = $status === 'confirmed' ? 'confirmed' : 'unconfirmed';

            $daySummary[$dateKey]['booking_lines'][] = [
                'label' => $label,
                'tone' => $tone,
                'start' => $startMinutes >= 0 ? $startMinutes : 9999,
            ];

            $bookingsByDay[$dateKey][] = $row;
        }

        foreach ($daySummary as $dateKey => $summary) {
            $timeRanges = array_values(array_filter((array) ($summary['time_ranges'] ?? []), static function ($range): bool {
                return is_array($range)
                    && isset($range['label'], $range['start'], $range['end'])
                    && (int) $range['start'] >= 0
                    && (int) $range['end'] >= 0;
            }));

            usort($timeRanges, static function (array $a, array $b): int {
                $cmp = ((int) $a['start']) <=> ((int) $b['start']);
                if ($cmp !== 0) {
                    return $cmp;
                }

                return ((int) $a['end']) <=> ((int) $b['end']);
            });

            $timeLabels = [];
            $seen = [];
            foreach ($timeRanges as $range) {
                $label = (string) $range['label'];
                if (isset($seen[$label])) {
                    continue;
                }
                $seen[$label] = true;
                $timeLabels[] = $label;
            }

            $shownTimeLabels = array_slice($timeLabels, 0, 2);
            $remainingTimes = count($timeLabels) - count($shownTimeLabels);
            if ($remainingTimes > 0) {
                $shownTimeLabels[] = '+' . $remainingTimes . ' intervale';
            }

            $daySummary[$dateKey]['time_labels'] = $shownTimeLabels;

            if (! empty($timeRanges)) {
                $first = $timeRanges[0];
                $last = $timeRanges[count($timeRanges) - 1];
                $daySummary[$dateKey]['day_window'] = $this->minutesToTime((int) $first['start']) . '-' . $this->minutesToTime((int) $last['end']);
            }

            $bookingLines = array_values(array_filter((array) ($summary['booking_lines'] ?? []), static function ($line): bool {
                return is_array($line) && isset($line['label'], $line['tone'], $line['start']);
            }));
            usort($bookingLines, static function (array $a, array $b): int {
                return ((int) $a['start']) <=> ((int) $b['start']);
            });

            $preview = array_slice($bookingLines, 0, 3);
            $daySummary[$dateKey]['booking_preview'] = $preview;
            $daySummary[$dateKey]['booking_more'] = max(0, count($bookingLines) - count($preview));
        }

        $selectedDayBookings = $bookingsByDay[$selectedDate] ?? [];
        usort($selectedDayBookings, static function (array $a, array $b): int {
            return strcmp((string) ($a['display_time'] ?? ''), (string) ($b['display_time'] ?? ''));
        });

        $monthStats = [
            'total' => 0,
            'busy_days' => count($daySummary),
        ];
        foreach ($daySummary as $summary) {
            $monthStats['total'] += (int) ($summary['total'] ?? 0);
        }

        return view('admin/bookings/calendar', [
            'title' => 'Calendar Programari',
            'month' => $month,
            'monthLabel' => $this->formatMonthLabel($monthStart),
            'prevMonth' => (clone $monthStart)->modify('-1 month')->format('Y-m'),
            'nextMonth' => (clone $monthStart)->modify('+1 month')->format('Y-m'),
            'calendarCells' => $this->buildCalendarCells($monthStart),
            'selectedDate' => $selectedDate,
            'selectedDayBookings' => $selectedDayBookings,
            'selectedDayBusyIntervals' => (new BookingRequestModel())->getBusyIntervalsForDate($selectedDate),
            'daySummary' => $daySummary,
            'monthStats' => $monthStats,
        ]);
    }

    public function createForm(): string
    {
        return view('admin/bookings/form', [
            'title'        => 'Programare noua',
            'mode'         => 'create',
            'booking'      => $this->emptyBooking(),
            'services'     => $this->getServicesForForm(),
            'statusList'   => $this->allowedStatuses,
            'sourceList'   => $this->allowedSources,
            'formAction'   => $this->adminUrl('programari/nou'),
            'cancelAction' => $this->adminUrl('programari'),
        ]);
    }

    public function create()
    {
        $data = $this->collectBookingData();
        if (isset($data['error'])) {
            return redirect()->to($this->adminUrl('programari/nou'))
                ->withInput()
                ->with('error', $data['error']);
        }

        $model = new BookingRequestModel();
        $newId = $model->insert($data, true);

        return redirect()->to($this->adminUrl('programari/' . (int) $newId))
            ->with('success', 'Programarea a fost creata.');
    }

    public function show(int $id): string
    {
        $booking = $this->findBookingOr404($id);

        return view('admin/bookings/show', [
            'title'      => 'Programare #' . $id,
            'bookingRow' => $booking,
            'statusList' => $this->allowedStatuses,
        ]);
    }

    public function editForm(int $id): string
    {
        $booking = $this->prepareBookingForForm($this->findBookingOr404($id));

        return view('admin/bookings/form', [
            'title'        => 'Editeaza programarea #' . $id,
            'mode'         => 'edit',
            'booking'      => $booking,
            'services'     => $this->getServicesForForm((int) ($booking['service_id'] ?? 0)),
            'statusList'   => $this->allowedStatuses,
            'sourceList'   => $this->allowedSources,
            'formAction'   => $this->adminUrl('programari/' . $id . '/edit'),
            'cancelAction' => $this->adminUrl('programari/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $this->findBookingOr404($id);

        $data = $this->collectBookingData($id);
        if (isset($data['error'])) {
            return redirect()->to($this->adminUrl('programari/' . $id . '/edit'))
                ->withInput()
                ->with('error', $data['error']);
        }

        $model = new BookingRequestModel();
        $model->update($id, $data);

        return redirect()->to($this->adminUrl('programari/' . $id))
            ->with('success', 'Programarea a fost actualizata.');
    }

    public function updateStatus(int $id)
    {
        $status = strtolower(trim((string) $this->request->getPost('status')));
        if (! in_array($status, $this->allowedStatuses, true)) {
            return redirect()->to($this->adminUrl('programari/' . $id))
                ->with('error', 'Status invalid.');
        }

        $model = new BookingRequestModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->update($id, [
            'status'              => $status,
            'updated_by_admin_id' => (int) session()->get('admin_user_id') ?: null,
        ]);

        return redirect()->to($this->adminUrl('programari/' . $id))
            ->with('success', 'Status actualizat.');
    }

    public function delete(int $id)
    {
        $model = new BookingRequestModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->delete($id);

        return redirect()->to($this->adminUrl('programari'))
            ->with('success', 'Programarea a fost stearsa.');
    }

    private function collectBookingData(?int $ignoreBookingId = null): array
    {
        $name = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $phone = trim((string) $this->request->getPost('phone'));
        $serviceId = (int) $this->request->getPost('service_id');
        $service = trim((string) $this->request->getPost('service'));
        $appointmentDate = trim((string) $this->request->getPost('appointment_date'));
        $appointmentTime = trim((string) $this->request->getPost('appointment_time'));
        $message = trim((string) $this->request->getPost('message'));
        $internalNotes = trim((string) $this->request->getPost('internal_notes'));
        $status = strtolower(trim((string) $this->request->getPost('status')));
        $source = strtolower(trim((string) $this->request->getPost('source')));

        if ($name === '' || $phone === '') {
            return ['error' => 'Nume, telefon si serviciu sunt obligatorii.'];
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Email invalid.'];
        }

        if (! in_array($status, $this->allowedStatuses, true)) {
            return ['error' => 'Status invalid.'];
        }

        if (! in_array($source, $this->allowedSources, true)) {
            $source = 'admin';
        }

        if (! $this->isValidDate($appointmentDate)) {
            return ['error' => 'Data programarii este invalida.'];
        }

        if (! preg_match('/^\d{2}:\d{2}$/', $appointmentTime)) {
            return ['error' => 'Ora programarii este invalida.'];
        }

        $appointmentAt = $this->parseAppointmentAt($appointmentDate, $appointmentTime);
        if ($appointmentAt === null) {
            return ['error' => 'Data/ora programarii nu pot fi procesate.'];
        }

        $serviceData = $this->resolveServiceData($serviceId, $service);
        if (isset($serviceData['error'])) {
            return ['error' => $serviceData['error']];
        }

        $durationMinutes = max(15, (int) ($serviceData['service_duration_minutes'] ?? 60));
        $bookingModel = new BookingRequestModel();
        if ($bookingModel->hasConflict($appointmentAt, $durationMinutes, $ignoreBookingId)) {
            return ['error' => 'Intervalul selectat este deja ocupat. Alege alta ora sau alta zi.'];
        }

        return [
            'name'               => $name,
            'email'              => $email,
            'phone'              => $phone,
            'service'            => (string) $serviceData['service'],
            'service_id'         => $serviceData['service_id'],
            'service_duration_minutes' => $durationMinutes,
            'appointment_date'   => $appointmentDate,
            'appointment_time'   => $appointmentTime,
            'appointment_at'     => $appointmentAt,
            'message'            => $message,
            'internal_notes'     => $internalNotes,
            'status'             => $status,
            'source'             => $source,
            'updated_by_admin_id'=> (int) session()->get('admin_user_id') ?: null,
        ];
    }

    private function parseAppointmentAt(string $date, string $time): ?string
    {
        try {
            return (new \DateTime($date . ' ' . $time))->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function isValidDate(string $date): bool
    {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $date);
    }

    private function statusStats(): array
    {
        $stats = array_fill_keys($this->allowedStatuses, 0);

        $model = new BookingRequestModel();
        $rows = $model->select('status, COUNT(*) AS total')
            ->groupBy('status')
            ->findAll();

        foreach ($rows as $row) {
            $status = (string) ($row['status'] ?? '');
            if (array_key_exists($status, $stats)) {
                $stats[$status] = (int) ($row['total'] ?? 0);
            }
        }

        return $stats;
    }

    private function findBookingOr404(int $id): array
    {
        $model = new BookingRequestModel();
        $booking = $model->find($id);
        if (! is_array($booking)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $booking;
    }

    private function prepareBookingForForm(array $booking): array
    {
        $legacyDate = trim((string) ($booking['appointment_date'] ?? ''));
        $legacyTime = trim((string) ($booking['appointment_time'] ?? ''));
        $appointmentAt = trim((string) ($booking['appointment_at'] ?? ''));

        if ($appointmentAt !== '') {
            try {
                $dt = new \DateTime($appointmentAt);
                $booking['appointment_date'] = $dt->format('Y-m-d');
                $booking['appointment_time'] = $dt->format('H:i');
                return $booking;
            } catch (\Throwable $e) {
                // Fall back to legacy fields.
            }
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $legacyDate)) {
            return $booking;
        }

        $parsed = $this->parseLegacyDateTime($legacyDate, $legacyTime);
        if ($parsed !== null) {
            $booking['appointment_date'] = $parsed['date'];
            $booking['appointment_time'] = $parsed['time'];
        }

        return $booking;
    }

    private function parseLegacyDateTime(string $date, string $time): ?array
    {
        $candidate = trim($date) . ' ' . trim($time);
        $formats = [
            'm-d-Y H:i',
            'm/d/Y H:i',
            'd-m-Y H:i',
            'd/m/Y H:i',
            'Y-m-d H:i',
        ];

        foreach ($formats as $format) {
            $dt = \DateTime::createFromFormat($format, $candidate);
            if ($dt instanceof \DateTime) {
                return [
                    'date' => $dt->format('Y-m-d'),
                    'time' => $dt->format('H:i'),
                ];
            }
        }

        return null;
    }

    private function normalizeMonthStart(string $value): \DateTime
    {
        $value = trim($value);
        if (preg_match('/^\d{4}-\d{2}$/', $value)) {
            try {
                $candidate = \DateTime::createFromFormat('Y-m-d', $value . '-01');
                if ($candidate instanceof \DateTime && $candidate->format('Y-m') === $value) {
                    return $candidate;
                }
            } catch (\Throwable $e) {
                // fallback below
            }
        }

        return new \DateTime(date('Y-m-01'));
    }

    private function normalizeDayInMonth(string $value, string $month): ?string
    {
        $value = trim($value);
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            $candidate = new \DateTime($value);
            if ($candidate->format('Y-m-d') !== $value) {
                return null;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return substr($value, 0, 7) === $month ? $value : null;
    }

    private function fetchMonthBookings(\DateTime $monthStart, \DateTime $monthEnd): array
    {
        $startDateTime = $monthStart->format('Y-m-d 00:00:00');
        $endDateTime = $monthEnd->format('Y-m-d 00:00:00');
        $startDate = $monthStart->format('Y-m-d');
        $endDate = (clone $monthEnd)->modify('-1 day')->format('Y-m-d');

        $model = new BookingRequestModel();
        return $model
            ->groupStart()
                ->where('appointment_at >=', $startDateTime)
                ->where('appointment_at <', $endDateTime)
            ->groupEnd()
            ->orGroupStart()
                ->where('appointment_at', null)
                ->where('appointment_date >=', $startDate)
                ->where('appointment_date <=', $endDate)
            ->groupEnd()
            ->orderBy('appointment_at', 'ASC')
            ->orderBy('appointment_date', 'ASC')
            ->findAll();
    }

    private function extractBookingDate(array $booking): ?string
    {
        $appointmentAt = trim((string) ($booking['appointment_at'] ?? ''));
        if ($appointmentAt !== '') {
            try {
                return (new \DateTime($appointmentAt))->format('Y-m-d');
            } catch (\Throwable $e) {
                // fallback below
            }
        }

        $legacyDate = trim((string) ($booking['appointment_date'] ?? ''));
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $legacyDate)) {
            return $legacyDate;
        }

        $legacyTime = trim((string) ($booking['appointment_time'] ?? ''));
        $parsed = $this->parseLegacyDateTime($legacyDate, $legacyTime);
        if (is_array($parsed) && isset($parsed['date'])) {
            return (string) $parsed['date'];
        }

        return null;
    }

    private function extractBookingTime(array $booking): string
    {
        $appointmentAt = trim((string) ($booking['appointment_at'] ?? ''));
        if ($appointmentAt !== '') {
            try {
                return (new \DateTime($appointmentAt))->format('H:i');
            } catch (\Throwable $e) {
                // fallback below
            }
        }

        $legacyTime = trim((string) ($booking['appointment_time'] ?? ''));
        if (preg_match('/^\d{2}:\d{2}$/', $legacyTime)) {
            return $legacyTime;
        }

        $legacyDate = trim((string) ($booking['appointment_date'] ?? ''));
        $parsed = $this->parseLegacyDateTime($legacyDate, $legacyTime);
        if (is_array($parsed) && isset($parsed['time'])) {
            return (string) $parsed['time'];
        }

        return '--:--';
    }

    private function extractBookingEndTime(array $booking): string
    {
        $duration = max(15, (int) ($booking['service_duration_minutes'] ?? 60));
        $appointmentAt = trim((string) ($booking['appointment_at'] ?? ''));

        if ($appointmentAt !== '') {
            try {
                return (new \DateTime($appointmentAt))
                    ->modify('+' . $duration . ' minutes')
                    ->format('H:i');
            } catch (\Throwable $e) {
                // fallback below
            }
        }

        $startTime = $this->extractBookingTime($booking);
        $startMinutes = $this->timeToMinutes($startTime);
        if ($startMinutes < 0) {
            return '--:--';
        }

        return $this->minutesToTime($startMinutes + $duration);
    }

    private function timeToMinutes(string $time): int
    {
        if (! preg_match('/^(\d{2}):(\d{2})$/', $time, $matches)) {
            return -1;
        }

        return ((int) $matches[1] * 60) + (int) $matches[2];
    }

    private function minutesToTime(int $minutes): string
    {
        if ($minutes < 0) {
            $minutes = 0;
        }

        $hours = intdiv($minutes, 60) % 24;
        $mins = $minutes % 60;

        return str_pad((string) $hours, 2, '0', STR_PAD_LEFT) . ':' . str_pad((string) $mins, 2, '0', STR_PAD_LEFT);
    }

    private function buildCalendarCells(\DateTime $monthStart): array
    {
        $startOfGrid = clone $monthStart;
        $weekday = (int) $startOfGrid->format('N');
        $startOfGrid->modify('-' . ($weekday - 1) . ' days');

        $monthToken = $monthStart->format('Y-m');
        $today = date('Y-m-d');
        $cells = [];

        for ($i = 0; $i < 42; $i++) {
            $day = (clone $startOfGrid)->modify('+' . $i . ' days');
            $date = $day->format('Y-m-d');
            $cells[] = [
                'date' => $date,
                'day' => $day->format('d'),
                'in_month' => substr($date, 0, 7) === $monthToken,
                'is_today' => $date === $today,
            ];
        }

        return $cells;
    }

    private function formatMonthLabel(\DateTime $monthStart): string
    {
        $months = [
            1 => 'Ianuarie',
            2 => 'Februarie',
            3 => 'Martie',
            4 => 'Aprilie',
            5 => 'Mai',
            6 => 'Iunie',
            7 => 'Iulie',
            8 => 'August',
            9 => 'Septembrie',
            10 => 'Octombrie',
            11 => 'Noiembrie',
            12 => 'Decembrie',
        ];

        $index = (int) $monthStart->format('n');
        $monthName = $months[$index] ?? $monthStart->format('F');

        return $monthName . ' ' . $monthStart->format('Y');
    }

    private function emptyBooking(): array
    {
        return [
            'name'             => (string) old('name', ''),
            'email'            => (string) old('email', ''),
            'phone'            => (string) old('phone', ''),
            'service_id'       => (string) old('service_id', ''),
            'service'          => (string) old('service', ''),
            'appointment_date' => (string) old('appointment_date', date('Y-m-d')),
            'appointment_time' => (string) old('appointment_time', '10:00'),
            'message'          => (string) old('message', ''),
            'internal_notes'   => (string) old('internal_notes', ''),
            'status'           => (string) old('status', 'new'),
            'source'           => (string) old('source', 'admin'),
        ];
    }

    private function adminUrl(string $path = ''): string
    {
        $baseUrl = rtrim((string) config('App')->baseURL, '/');

        if ($path === '') {
            return $baseUrl . '/admin';
        }

        return $baseUrl . '/admin/' . ltrim($path, '/');
    }

    private function getServicesForForm(int $selectedId = 0): array
    {
        $model = new ServiceModel();
        $builder = $model->builder();
        $builder->select('*');
        $builder->groupStart();
        $builder->where('is_active', 1);
        if ($selectedId > 0) {
            $builder->orWhere('id', $selectedId);
        }
        $builder->groupEnd();
        $builder->orderBy('display_order', 'ASC');
        $builder->orderBy('name', 'ASC');

        return $builder->get()->getResultArray();
    }

    private function resolveServiceData(int $serviceId, string $fallbackServiceName): array
    {
        if ($serviceId > 0) {
            $serviceModel = new ServiceModel();
            $serviceRow = $serviceModel->find($serviceId);

            if (! is_array($serviceRow)) {
                return ['error' => 'Serviciul selectat nu exista.'];
            }

            return [
                'service'                  => (string) $serviceRow['name'],
                'service_id'               => (int) $serviceRow['id'],
                'service_duration_minutes' => (int) $serviceRow['duration_minutes'],
            ];
        }

        $fallbackServiceName = trim($fallbackServiceName);
        if ($fallbackServiceName === '') {
            return ['error' => 'Serviciul este obligatoriu.'];
        }

        return [
            'service'                  => $fallbackServiceName,
            'service_id'               => null,
            'service_duration_minutes' => 60,
        ];
    }
}
