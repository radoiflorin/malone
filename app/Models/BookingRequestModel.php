<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingRequestModel extends Model
{
    private array $blockingStatuses = ['new', 'confirmed'];

    protected $table = 'booking_requests';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useAutoIncrement = true;

    protected $protectFields = true;

    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'service',
        'service_id',
        'service_duration_minutes',
        'appointment_date',
        'appointment_time',
        'appointment_at',
        'message',
        'internal_notes',
        'status',
        'source',
        'ip_address',
        'user_agent',
        'updated_by_admin_id',
    ];

    protected bool $allowEmptyInserts = false;

    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;

    protected $dateFormat = 'datetime';

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';

    public function hasConflict(string $appointmentAt, int $durationMinutes, ?int $excludeBookingId = null): bool
    {
        $start = $this->parseDateTime($appointmentAt);
        if (! $start instanceof \DateTime) {
            return true;
        }

        $durationMinutes = max(15, $durationMinutes);
        $end = (clone $start)->modify('+' . $durationMinutes . ' minutes');

        $placeholders = implode(',', array_fill(0, count($this->blockingStatuses), '?'));
        $sql = "SELECT COUNT(*) AS total
                FROM {$this->table}
                WHERE status IN ({$placeholders})
                  AND appointment_at IS NOT NULL
                  AND appointment_at < ?
                  AND DATE_ADD(appointment_at, INTERVAL COALESCE(service_duration_minutes, 60) MINUTE) > ?";

        $params = array_merge($this->blockingStatuses, [
            $end->format('Y-m-d H:i:s'),
            $start->format('Y-m-d H:i:s'),
        ]);

        if ($excludeBookingId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeBookingId;
        }

        $row = $this->db->query($sql, $params)->getRowArray();

        return (int) ($row['total'] ?? 0) > 0;
    }

    public function getBusyIntervalsForDate(string $date): array
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return [];
        }

        $dayStart = $date . ' 00:00:00';

        try {
            $dayEnd = (new \DateTime($dayStart))
                ->modify('+1 day')
                ->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($this->blockingStatuses), '?'));
        $sql = "SELECT id, service, status, appointment_at, COALESCE(service_duration_minutes, 60) AS duration_minutes
                FROM {$this->table}
                WHERE status IN ({$placeholders})
                  AND appointment_at IS NOT NULL
                  AND appointment_at < ?
                  AND DATE_ADD(appointment_at, INTERVAL COALESCE(service_duration_minutes, 60) MINUTE) > ?
                ORDER BY appointment_at ASC";

        $params = array_merge($this->blockingStatuses, [$dayEnd, $dayStart]);
        $rows = $this->db->query($sql, $params)->getResultArray();

        $intervals = [];
        foreach ($rows as $row) {
            $start = $this->parseDateTime((string) ($row['appointment_at'] ?? ''));
            if (! $start instanceof \DateTime) {
                continue;
            }

            $duration = max(15, (int) ($row['duration_minutes'] ?? 60));
            $end = (clone $start)->modify('+' . $duration . ' minutes');

            $intervals[] = [
                'id'               => (int) ($row['id'] ?? 0),
                'service'          => (string) ($row['service'] ?? ''),
                'status'           => (string) ($row['status'] ?? ''),
                'duration_minutes' => $duration,
                'start_at'         => $start->format('Y-m-d H:i:s'),
                'end_at'           => $end->format('Y-m-d H:i:s'),
            ];
        }

        return $intervals;
    }

    private function parseDateTime(string $value): ?\DateTime
    {
        try {
            return new \DateTime($value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
