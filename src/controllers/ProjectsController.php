<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class ProjectsController
{
    public function index(): void
    {
        view('projects', ['page' => 'projects']);
    }
}
