<?php
declare(strict_types=1);

namespace JamesTech\Controllers;

class SolutionsController
{
    public function index(): void
    {
        view('solutions', ['page' => 'solutions']);
    }
}
