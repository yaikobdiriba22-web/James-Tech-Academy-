<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class ContactController
{
    public function index(): void
    {
        view('contact', ['page' => 'contact']);
    }
}
