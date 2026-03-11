<?php

namespace App\Controllers;

use App\Models\BookingRequestModel;
use App\Models\ContactMessageModel;
use App\Models\ServiceModel;

class Forms extends BaseController
{
    public function contact(): string
    {
        if (! $this->request->is('post')) {
            return 'failed';
        }

        $name = trim((string) $this->request->getPost('name'));
        $email = trim((string) $this->request->getPost('email'));
        $phone = trim((string) $this->request->getPost('phone'));
        $message = trim((string) $this->request->getPost('message'));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $message === '') {
            return 'failed';
        }

        $subject = 'Mesaj nou - Formular Contact';
        $to = 'office@ruraldetailing.ro';
        $body = "Name: {$name}\n";
        $body .= "Email: {$email}\n";
        $body .= "Phone: {$phone}\n";
        $body .= "Message: {$message}\n";

        $saved = $this->saveContactMessage($name, $email, $phone, $message);
        $mailSent = $this->sendMail($to, $subject, $body, $name, $email);

        return ($saved || $mailSent) ? 'sent' : 'failed';
    }

    public function booking(): string
    {
        if (! $this->request->is('post')) {
            return 'failed';
        }

        $name = trim((string) $this->request->getPost('name'));
        $email = trim((string) $this->request->getPost('email'));
        $phone = trim((string) $this->request->getPost('phone'));
        $serviceId = (int) $this->request->getPost('service_id');
        $service = trim((string) $this->request->getPost('service'));
        $date = trim((string) $this->request->getPost('date'));
        $time = trim((string) $this->request->getPost('time'));
        $message = trim((string) $this->request->getPost('message'));

        if (
            $name === '' ||
            ! filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $phone === '' ||
            $this->isPlaceholder($date) ||
            $this->isPlaceholder($time)
        ) {
            return 'failed';
        }

        $serviceData = $this->resolvePublicServiceData($serviceId, $service);
        if (isset($serviceData['error'])) {
            return 'failed';
        }

        $appointmentAt = $this->parseAppointmentAt($date, $time);
        if ($appointmentAt === null) {
            return 'failed';
        }

        $durationMinutes = max(15, (int) ($serviceData['service_duration_minutes'] ?? 60));
        $bookingModel = new BookingRequestModel();
        if ($bookingModel->hasConflict($appointmentAt, $durationMinutes)) {
            return 'failed';
        }

        $subject = 'Programare noua - Website';
        $to = 'office@ruraldetailing.ro';
        $body = "Name: {$name}\n";
        $body .= "Email: {$email}\n";
        $body .= "Phone: {$phone}\n";
        $body .= "Service: {$serviceData['service']}\n";
        $body .= "Date: {$date}\n";
        $body .= "Time: {$time}\n";
        if ($message !== '') {
            $body .= "Message: {$message}\n";
        }

        $saved = $this->saveBookingRequest(
            $name,
            $email,
            $phone,
            (string) $serviceData['service'],
            $date,
            $time,
            $appointmentAt,
            $message,
            $serviceData['service_id'],
            $durationMinutes
        );
        $mailSent = $this->sendMail($to, $subject, $body, $name, $email);

        return ($saved || $mailSent) ? 'sent' : 'failed';
    }

    private function sendMail(string $to, string $subject, string $body, string $name, string $email): bool
    {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "From: {$name} <{$email}>\r\n";
        $headers .= "Reply-To: {$email}\r\n";

        return @mail($to, $subject, $body, $headers);
    }

    private function saveContactMessage(string $name, string $email, string $phone, string $message): bool
    {
        try {
            $model = new ContactMessageModel();

            return (bool) $model->insert([
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'message'    => $message,
                'status'     => 'new',
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => substr((string) $this->request->getUserAgent(), 0, 255),
            ], false);
        } catch (\Throwable $e) {
            log_message('error', 'saveContactMessage failed: {message}', ['message' => $e->getMessage()]);

            return false;
        }
    }

    private function saveBookingRequest(
        string $name,
        string $email,
        string $phone,
        string $service,
        string $date,
        string $time,
        string $appointmentAt,
        string $message,
        ?int $serviceId = null,
        ?int $serviceDurationMinutes = null
    ): bool {
        try {
            $model = new BookingRequestModel();

            return (bool) $model->insert([
                'name'             => $name,
                'email'            => $email,
                'phone'            => $phone,
                'service'          => $service,
                'service_id'       => $serviceId,
                'service_duration_minutes' => $serviceDurationMinutes,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'appointment_at'   => $appointmentAt,
                'message'          => $message,
                'status'           => 'new',
                'source'           => 'website',
                'ip_address'       => $this->request->getIPAddress(),
                'user_agent'       => substr((string) $this->request->getUserAgent(), 0, 255),
            ], false);
        } catch (\Throwable $e) {
            log_message('error', 'saveBookingRequest failed: {message}', ['message' => $e->getMessage()]);

            return false;
        }
    }

    private function isPlaceholder(string $value): bool
    {
        $normalized = strtolower(trim($value));

        return $normalized === ''
            || str_starts_with($normalized, 'select ');
    }

    private function resolvePublicServiceData(int $serviceId, string $fallbackServiceName): array
    {
        if ($serviceId > 0) {
            try {
                $serviceModel = new ServiceModel();
                $serviceRow = $serviceModel->where('id', $serviceId)->where('is_active', 1)->first();
            } catch (\Throwable $e) {
                log_message('error', 'resolvePublicServiceData failed: {message}', ['message' => $e->getMessage()]);
                return ['error' => 'invalid_service'];
            }

            if (! is_array($serviceRow)) {
                return ['error' => 'invalid_service'];
            }

            return [
                'service'                  => (string) $serviceRow['name'],
                'service_id'               => (int) $serviceRow['id'],
                'service_duration_minutes' => (int) $serviceRow['duration_minutes'],
            ];
        }

        $fallbackServiceName = trim($fallbackServiceName);
        if ($this->isPlaceholder($fallbackServiceName)) {
            return ['error' => 'missing_service'];
        }

        return [
            'service'                  => $fallbackServiceName,
            'service_id'               => null,
            'service_duration_minutes' => 60,
        ];
    }

    private function parseAppointmentAt(string $date, string $time): ?string
    {
        $candidate = trim($date) . ' ' . trim($time);
        $formats = [
            'Y-m-d H:i',
            'Y-m-d H:i:s',
            'm-d-Y H:i',
            'm-d-Y H:i:s',
            'm/d/Y H:i',
            'm/d/Y H:i:s',
            'd-m-Y H:i',
            'd-m-Y H:i:s',
            'd/m/Y H:i',
            'd/m/Y H:i:s',
        ];

        foreach ($formats as $format) {
            $dateTime = \DateTime::createFromFormat($format, $candidate);
            if ($dateTime instanceof \DateTime) {
                return $dateTime->format('Y-m-d H:i:s');
            }
        }

        try {
            return (new \DateTime($candidate))->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
