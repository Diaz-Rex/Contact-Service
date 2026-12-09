<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CompaniesController extends Controller
{
    public function guest(): View
    {
        return view('companies.guest');
    }


     public function guestAdmin(): View
    {
        return view('companies.guest_admin');
    }
}
