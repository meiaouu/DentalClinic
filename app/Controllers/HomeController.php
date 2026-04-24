<?php

namespace App\Controllers;

use App\Core\View;
use App\Repositories\ServiceRepository;

class HomeController
{
    private ServiceRepository $services;

    public function __construct()
    {
        $this->services = new ServiceRepository();
    }

    public function index(): void
    {
        View::render('public.home', [
            'services' => $this->services->getActiveServices(),
        ]);
    }
}