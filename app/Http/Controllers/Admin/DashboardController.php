<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blogs;
use App\Models\Gallery;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


public function superadminDashboard(Request $request)
    {
        // Check if the authenticated user is a Superadmin (SA)
        if (Auth::check() && Auth::user()->type === 'SA') {
    
           $totalBlogs = Blogs::count();
           $totalGalleries = Gallery::count();
           $totalContacts = Contact::count();


            // Return Superadmin dashboard view with data
            return view('Admin.superadmindashoard', compact('totalBlogs', 'totalGalleries', 'totalContacts'));
        }
    
        // Redirect to login if not a superadmin
        return redirect()->route('login');
    }






 public function adminDashboard()
    {
        // Check if the authenticated user is an Admin
        if (Auth::check() && Auth::user()->type === 'A') {
    


            return view('Admin.admindashboard'); // Admin dashboard view
        }
    
        return redirect()->route('login'); // Redirect to login if not an admin
    }
    

    





}
