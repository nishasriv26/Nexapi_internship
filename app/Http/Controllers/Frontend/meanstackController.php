<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class meanstackController extends Controller
{
     public function index(){
        return view('Frontend.meanstack');
    }
}
