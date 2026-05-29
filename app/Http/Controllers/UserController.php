<?php

namespace App\Http\Controllers;

use App\Repositories\UserRepository;

class UserController extends Controller
{
    private UserRepository $repository;
    
    public function __construct()
    {
        $this->repository = new UserRepository();
    }
    
    public function show(): void
    {
        $entities = $this->repository->all();
        
        // Передаём данные в представление
        $this->render('home', $entities);
    }
}