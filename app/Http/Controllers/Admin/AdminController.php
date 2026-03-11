<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        
        return Inertia::render('Admin/Dashboard');
    }

    public function index2(){
        return Inertia::render('Admina/Dashboard');
    }
}
