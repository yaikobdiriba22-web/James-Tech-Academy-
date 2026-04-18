<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class AcademyController
{
    public function index(): void
    {
        view('academy', ['page' => 'academy']);
    }
}
