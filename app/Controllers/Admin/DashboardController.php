<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingRequestModel;
use App\Models\ContactMessageModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $messageModel = new ContactMessageModel();
        $bookingModel = new BookingRequestModel();

        $data = [
            'title' => 'Dashboard',
            'stats' => [
                'messages_total' => $messageModel->countAll(),
                'messages_new'   => $messageModel->where('status', 'new')->countAllResults(),
                'bookings_total' => $bookingModel->countAll(),
                'bookings_new'   => $bookingModel->where('status', 'new')->countAllResults(),
            ],
            'recentMessages' => $messageModel->orderBy('created_at', 'DESC')->findAll(5),
            'recentBookings' => $bookingModel->orderBy('created_at', 'DESC')->findAll(5),
        ];

        return view('admin/dashboard/index', $data);
    }
}
