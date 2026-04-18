<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class AboutController
{
    public function index(): void
    {
        view('about', ['page' => 'about']);
    }
}
