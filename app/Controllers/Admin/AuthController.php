<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;

class AuthController extends BaseController
{
    public function loginForm(): string
    {
        if (session()->get('admin_user_id')) {
            return redirect()->to($this->adminUrl());
        }

        return view('admin/auth/login');
    }

    public function login()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->to($this->adminUrl('login'))->with('error', 'Email și parolă sunt obligatorii.');
        }

        $model = new AdminUserModel();
        $user = $model->where('email', $email)->first();

        if (! is_array($user) || ! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->to($this->adminUrl('login'))->with('error', 'Date de autentificare invalide.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->to($this->adminUrl('login'))->with('error', 'Contul este inactiv.');
        }

        session()->set([
            'admin_user_id'    => (int) $user['id'],
            'admin_user_name'  => (string) $user['name'],
            'admin_user_email' => (string) $user['email'],
        ]);

        $model->update((int) $user['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to($this->adminUrl())->with('success', 'Autentificare reușită.');
    }

    public function logout()
    {
        session()->remove(['admin_user_id', 'admin_user_name', 'admin_user_email']);
        session()->destroy();

        return redirect()->to($this->adminUrl('login'))->with('success', 'Te-ai delogat.');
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
