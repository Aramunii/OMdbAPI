<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class ApiDocumentationController extends Controller
{
    public function index()
    {

        return view('api-documentation');
    }
}
