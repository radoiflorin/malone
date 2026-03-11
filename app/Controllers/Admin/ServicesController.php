<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ServicesController extends BaseController
{
    public function index(): string
    {
        $query = trim((string) $this->request->getGet('q'));
        $active = trim((string) $this->request->getGet('active'));

        $model = new ServiceModel();

        if ($query !== '') {
            $model->like('name', $query);
        }

        if ($active === '1' || $active === '0') {
            $model->where('is_active', (int) $active);
        } else {
            $active = '';
        }

        $services = $model
            ->orderBy('display_order', 'ASC')
            ->orderBy('name', 'ASC')
            ->paginate(30);

        return view('admin/services/index', [
            'title'        => 'Servicii',
            'services'     => $services,
            'pager'        => $model->pager,
            'query'        => $query,
            'active'       => $active,
            'stats'        => $this->buildStats(),
            'createAction' => $this->adminUrl('servicii/nou'),
        ]);
    }

    public function createForm(): string
    {
        return view('admin/services/form', [
            'title'        => 'Adauga serviciu',
            'mode'         => 'create',
            'service'      => $this->emptyService(),
            'formAction'   => $this->adminUrl('servicii/nou'),
            'cancelAction' => $this->adminUrl('servicii'),
        ]);
    }

    public function create()
    {
        $data = $this->collectServiceData();
        if (isset($data['error'])) {
            return redirect()->to($this->adminUrl('servicii/nou'))
                ->withInput()
                ->with('error', $data['error']);
        }

        $model = new ServiceModel();
        $model->insert($data);

        return redirect()->to($this->adminUrl('servicii'))
            ->with('success', 'Serviciul a fost adaugat.');
    }

    public function editForm(int $id): string
    {
        return view('admin/services/form', [
            'title'        => 'Editeaza serviciu',
            'mode'         => 'edit',
            'service'      => $this->findServiceOr404($id),
            'formAction'   => $this->adminUrl('servicii/' . $id . '/edit'),
            'cancelAction' => $this->adminUrl('servicii'),
        ]);
    }

    public function update(int $id)
    {
        $this->findServiceOr404($id);

        $data = $this->collectServiceData($id);
        if (isset($data['error'])) {
            return redirect()->to($this->adminUrl('servicii/' . $id . '/edit'))
                ->withInput()
                ->with('error', $data['error']);
        }

        $model = new ServiceModel();
        $model->update($id, $data);

        return redirect()->to($this->adminUrl('servicii'))
            ->with('success', 'Serviciul a fost actualizat.');
    }

    public function updateStatus(int $id)
    {
        $service = $this->findServiceOr404($id);

        $model = new ServiceModel();
        $model->update($id, ['is_active' => (int) ! (int) ($service['is_active'] ?? 0)]);

        return redirect()->to($this->adminUrl('servicii'))
            ->with('success', 'Statusul serviciului a fost actualizat.');
    }

    public function delete(int $id)
    {
        $this->findServiceOr404($id);

        $model = new ServiceModel();
        $model->delete($id);

        return redirect()->to($this->adminUrl('servicii'))
            ->with('success', 'Serviciul a fost sters.');
    }

    private function collectServiceData(?int $ignoreId = null): array
    {
        $name = trim((string) $this->request->getPost('name'));
        $slugInput = trim((string) $this->request->getPost('slug'));
        $duration = (int) $this->request->getPost('duration_minutes');
        $displayOrder = trim((string) $this->request->getPost('display_order'));
        $isActive = (string) $this->request->getPost('is_active') === '1' ? 1 : 0;

        if ($name === '') {
            return ['error' => 'Numele serviciului este obligatoriu.'];
        }

        if ($duration < 15 || $duration > 1440) {
            return ['error' => 'Durata trebuie sa fie intre 15 si 1440 minute.'];
        }

        $order = 0;
        if ($displayOrder !== '') {
            if (! ctype_digit($displayOrder)) {
                return ['error' => 'Ordinea de afisare este invalida.'];
            }
            $order = (int) $displayOrder;
        }

        $slug = $this->slugify($slugInput !== '' ? $slugInput : $name);
        if ($slug === '') {
            return ['error' => 'Slug invalid.'];
        }

        $model = new ServiceModel();
        $slugQuery = $model->where('slug', $slug);
        if ($ignoreId !== null) {
            $slugQuery->where('id !=', $ignoreId);
        }
        if (is_array($slugQuery->first())) {
            return ['error' => 'Slug-ul exista deja. Schimba numele sau slug-ul.'];
        }

        return [
            'name'             => $name,
            'slug'             => $slug,
            'duration_minutes' => $duration,
            'display_order'    => $order,
            'is_active'        => $isActive,
        ];
    }

    private function buildStats(): array
    {
        return [
            'total'    => (new ServiceModel())->countAllResults(),
            'active'   => (new ServiceModel())->where('is_active', 1)->countAllResults(),
            'inactive' => (new ServiceModel())->where('is_active', 0)->countAllResults(),
        ];
    }

    private function findServiceOr404(int $id): array
    {
        $model = new ServiceModel();
        $service = $model->find($id);

        if (! is_array($service)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $service;
    }

    private function emptyService(): array
    {
        return [
            'name'             => (string) old('name', ''),
            'slug'             => (string) old('slug', ''),
            'duration_minutes' => (string) old('duration_minutes', '60'),
            'display_order'    => (string) old('display_order', '0'),
            'is_active'        => (string) old('is_active', '1'),
        ];
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';

        return trim($value, '-');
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
