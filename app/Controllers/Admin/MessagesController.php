<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MessagesController extends BaseController
{
    private array $allowedStatuses = ['new', 'read', 'replied', 'archived'];

    public function index(): string
    {
        $status = strtolower(trim((string) $this->request->getGet('status')));

        $model = new ContactMessageModel();
        if (in_array($status, $this->allowedStatuses, true)) {
            $model->where('status', $status);
        } else {
            $status = '';
        }

        $messages = $model->orderBy('created_at', 'DESC')->paginate(20);

        return view('admin/messages/index', [
            'title'       => 'Mesaje de contact',
            'messages'    => $messages,
            'pager'       => $model->pager,
            'status'      => $status,
            'statusList'  => $this->allowedStatuses,
        ]);
    }

    public function show(int $id): string
    {
        $model = new ContactMessageModel();
        $message = $model->find($id);

        if (! is_array($message)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($message['status'] === 'new') {
            $model->update($id, ['status' => 'read']);
            $message['status'] = 'read';
        }

        return view('admin/messages/show', [
            'title'      => 'Mesaj #' . $id,
            'messageRow' => $message,
            'statusList' => $this->allowedStatuses,
        ]);
    }

    public function updateStatus(int $id)
    {
        $status = strtolower(trim((string) $this->request->getPost('status')));
        if (! in_array($status, $this->allowedStatuses, true)) {
            return redirect()->to($this->adminUrl('mesaje/' . $id))
                ->with('error', 'Status invalid.');
        }

        $model = new ContactMessageModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->update($id, ['status' => $status]);

        return redirect()->to($this->adminUrl('mesaje/' . $id))
            ->with('success', 'Status actualizat.');
    }

    private function adminUrl(string $path = ''): string
    {
        $baseUrl = rtrim((string) config('App')->baseURL, '/');

        if ($path === '') {
            return $baseUrl . '/admin';
        }

        return $baseUrl . '/admin/' . ltrim($path, '/');
    }
}
