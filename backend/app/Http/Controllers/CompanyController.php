<?php

namespace App\Http\Controllers;

use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        return response()->json(Company::select('id', 'name', 'code')->get());
    }
}


