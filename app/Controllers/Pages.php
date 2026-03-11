<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
    /**
     * Legacy slug aliases kept for compatibility with existing links.
     */
    private array $aliases = [
        'servicii'              => 'services',
        'galerie'               => 'gallery',
        'polish-auto'           => 'services',
        'detailing'             => 'services',
        'detailing-auto'        => 'services',
        'folie-ppf'             => 'services',
        'retapitare-plafon'     => 'services',
        'curatare-motor'        => 'services',
        'curatare-profesionala' => 'services',
        'polimerizare-faruri'   => 'services',
        'service-single'        => 'services',
        'appointment'           => 'programare',
        'blog-single'           => 'blog',
    ];

    public function index(): string
    {
        return view('pages/index', [
            'pageScripts' => $this->getPageScripts('index'),
        ]);
    }

    public function show(string $slug): string
    {
        $slug = strtolower(trim($slug));
        $slug = preg_replace('/\.(php|html)$/', '', $slug) ?? $slug;
        $slug = $this->aliases[$slug] ?? $slug;

        if (! preg_match('/^[a-z0-9\-]+$/', $slug)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $viewPath = APPPATH . 'Views/pages/' . $slug . '.php';
        if (! is_file($viewPath)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = [
            'pageScripts' => $this->getPageScripts($slug),
        ];

        if ($slug === 'programare') {
            $data['services'] = $this->getActiveServices();
        }

        return view('pages/' . $slug, $data);
    }

    private function getPageScripts(string $slug): array
    {
        $scripts = [
            'index'           => ['custom-swiper-3.js'],
            'gallery-carousel'=> ['custom-swiper-1.js'],
            'gallery-slider'  => ['custom-swiper-2.js'],
            'contact'         => ['validation-contact.js'],
            'programare'      => ['validation-booking.js'],
        ];

        return $scripts[$slug] ?? [];
    }

    private function getActiveServices(): array
    {
        try {
            return (new ServiceModel())
                ->where('is_active', 1)
                ->orderBy('display_order', 'ASC')
                ->orderBy('name', 'ASC')
                ->findAll();
        } catch (\Throwable $e) {
            log_message('error', 'getActiveServices failed: {message}', ['message' => $e->getMessage()]);

            return [];
        }
    }
}
