<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\vc;
use Illuminate\Http\Request;

class contactsController extends Controller
{
   
    public function index()
    {
        return view('Frontend.contact');
    }

   }
