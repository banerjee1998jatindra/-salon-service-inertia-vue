<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubCategoryController extends Controller
{
    public function salonAtHome(){
        return Inertia::render('User/SubCategory');
    }

    public function viewSalonAthomeService(){
        return Inertia::render('User/SubCategoryList');
    }
}
