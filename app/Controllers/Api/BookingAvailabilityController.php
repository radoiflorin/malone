<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BookingRequestModel;
use App\Models\ServiceModel;

class BookingAvailabilityController extends BaseController
{
    private int $workStartHour = 10;
    private int $lastStartHour = 20;
    private int $workEndHour = 21;
    private int $slotStepMinutes = 60;

    public function slots()
    {
        $dateInput = trim((string) $this->request->getGet('date'));
        $serviceId = (int) $this->request->getGet('service_id');
        $durationInput = (int) $this->request->getGet('duration_minutes');

        $date = $this->normalizeDate($dateInput);
        if ($date === null) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'ok'      => false,
                    'message' => 'Data invalida.',
                ]);
        }

        $durationMinutes = $this->resolveDurationMinutes($serviceId, $durationInput);
        $busyIntervals = (new BookingRequestModel())->getBusyIntervalsForDate($date);
        $slots = $this->buildSlots($date, $durationMinutes, $busyIntervals);

        return $this->response->setJSON([
            'ok'               => true,
            'date'             => $date,
            'duration_minutes' => $durationMinutes,
            'busy_count'       => count($busyIntervals),
            'slots'            => $slots,
        ]);
    }

    private function normalizeDate(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $input)) {
            return $input;
        }

        $formats = [
            'm-d-Y',
            'm/d/Y',
            'd-m-Y',
            'd/m/Y',
        ];

        foreach ($formats as $format) {
            $dt = \DateTime::createFromFormat($format, $input);
            if ($dt instanceof \DateTime) {
                return $dt->format('Y-m-d');
            }
        }

        try {
            return (new \DateTime($input))->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function resolveDurationMinutes(int $serviceId, int $durationInput): int
    {
        if ($serviceId > 0) {
            try {
                $serviceRow = (new ServiceModel())
                    ->where('id', $serviceId)
                    ->where('is_active', 1)
                    ->first();

                if (is_array($serviceRow)) {
                    return max(15, (int) ($serviceRow['duration_minutes'] ?? 60));
                }
            } catch (\Throwable $e) {
                log_message('error', 'resolveDurationMinutes failed: {message}', ['message' => $e->getMessage()]);
            }
        }

        return max(15, $durationInput > 0 ? $durationInput : 60);
    }

    private function buildSlots(string $date, int $durationMinutes, array $busyIntervals): array
    {
        $workStart = new \DateTime($date . sprintf(' %02d:00:00', $this->workStartHour));
        $lastStart = new \DateTime($date . sprintf(' %02d:00:00', $this->lastStartHour));
        $workEnd = new \DateTime($date . sprintf(' %02d:00:00', $this->workEndHour));

        $busyRanges = [];
        foreach ($busyIntervals as $interval) {
            try {
                $busyRanges[] = [
                    'start' => new \DateTime((string) ($interval['start_at'] ?? '')),
                    'end'   => new \DateTime((string) ($interval['end_at'] ?? '')),
                ];
            } catch (\Throwable $e) {
                // Ignore malformed intervals.
            }
        }

        $slots = [];
        $cursor = clone $workStart;
        while ($cursor <= $lastStart) {
            $slotStart = clone $cursor;
            $slotEnd = (clone $slotStart)->modify('+' . $durationMinutes . ' minutes');
            $available = $slotEnd <= $workEnd && ! $this->hasOverlap($slotStart, $slotEnd, $busyRanges);

            $slots[] = [
                'time'      => $slotStart->format('H:i'),
                'available' => $available,
            ];

            $cursor->modify('+' . $this->slotStepMinutes . ' minutes');
        }

        return $slots;
    }

    private function hasOverlap(\DateTime $slotStart, \DateTime $slotEnd, array $busyRanges): bool
    {
        foreach ($busyRanges as $range) {
            $busyStart = $range['start'] ?? null;
            $busyEnd = $range['end'] ?? null;
            if (! $busyStart instanceof \DateTime || ! $busyEnd instanceof \DateTime) {
                continue;
            }

            if ($slotStart < $busyEnd && $slotEnd > $busyStart) {
                return true;
            }
        }

        return false;
    }
}
