<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UsersController extends BaseController
{
    public function index(): string
    {
        $model = new AdminUserModel();
        $users = $model->orderBy('id', 'DESC')->findAll();

        return view('admin/users/index', [
            'title' => 'Utilizatori Admin',
            'users' => $users,
        ]);
    }

    public function create()
    {
        $name = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            return redirect()->to($this->adminUrl('utilizatori'))
                ->with('error', 'Completează corect nume, email și o parolă de minim 8 caractere.');
        }

        $model = new AdminUserModel();
        if ($model->where('email', $email)->first()) {
            return redirect()->to($this->adminUrl('utilizatori'))
                ->with('error', 'Există deja un utilizator cu acest email.');
        }

        $model->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        return redirect()->to($this->adminUrl('utilizatori'))
            ->with('success', 'Utilizator admin creat.');
    }

    public function updateStatus(int $id)
    {
        $isActive = (int) $this->request->getPost('is_active') === 1 ? 1 : 0;
        $model = new AdminUserModel();
        $user = $model->find($id);

        if (! is_array($user)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $currentAdminId = (int) session()->get('admin_user_id');
        if ($currentAdminId === $id && $isActive === 0) {
            return redirect()->to($this->adminUrl('utilizatori'))
                ->with('error', 'Nu poți dezactiva propriul cont.');
        }

        $model->update($id, ['is_active' => $isActive]);

        return redirect()->to($this->adminUrl('utilizatori'))
            ->with('success', 'Status actualizat.');
    }

    public function updatePassword(int $id)
    {
        $password = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        if (strlen($password) < 8) {
            return redirect()->to($this->adminUrl('utilizatori'))
                ->with('error', 'Parola trebuie să aibă minim 8 caractere.');
        }

        if ($password !== $passwordConfirm) {
            return redirect()->to($this->adminUrl('utilizatori'))
                ->with('error', 'Confirmarea parolei nu coincide.');
        }

        $model = new AdminUserModel();
        $user = $model->find($id);
        if (! is_array($user)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->update($id, [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return redirect()->to($this->adminUrl('utilizatori'))
            ->with('success', 'Parola utilizatorului a fost actualizată.');
    }

    public function account(): string
    {
        $adminId = (int) session()->get('admin_user_id');
        $model = new AdminUserModel();
        $user = $model->find($adminId);

        if (! is_array($user)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/users/account', [
            'title' => 'Contul Meu',
            'user'  => $user,
        ]);
    }

    public function changeMyPassword()
    {
        $adminId = (int) session()->get('admin_user_id');
        $currentPassword = (string) $this->request->getPost('current_password');
        $newPassword = (string) $this->request->getPost('new_password');
        $newPasswordConfirm = (string) $this->request->getPost('new_password_confirm');

        if (strlen($newPassword) < 8) {
            return redirect()->to($this->adminUrl('cont'))
                ->with('error', 'Noua parolă trebuie să aibă minim 8 caractere.');
        }

        if ($newPassword !== $newPasswordConfirm) {
            return redirect()->to($this->adminUrl('cont'))
                ->with('error', 'Confirmarea noii parole nu coincide.');
        }

        $model = new AdminUserModel();
        $user = $model->find($adminId);
        if (! is_array($user)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! password_verify($currentPassword, (string) $user['password_hash'])) {
            return redirect()->to($this->adminUrl('cont'))
                ->with('error', 'Parola curentă este incorectă.');
        }

        $model->update($adminId, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return redirect()->to($this->adminUrl('cont'))
            ->with('success', 'Parola ta a fost schimbată.');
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
