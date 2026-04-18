<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class HomeController
{
    public function index(): void
    {
        view('home', [
            'page' => 'home',
        ]);
    }
}
