<?php

namespace App\Repositories;

use Illuminate\Http\Request;

interface AuthRepositoryInterface
{
    public function login(array $data);
    public function register(array $data);
    public function logout();
    public function refresh();
    public function me();
}

