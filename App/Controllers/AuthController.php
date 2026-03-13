<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController extends AppController
{

    public function index(): void
    {
        $this->view['auth'];
    }
}
