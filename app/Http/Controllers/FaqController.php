<?php
// app/Http/Controllers/FaqController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
{
    public function index()
    {
        // Get current user ID (or 'guest' if not authenticated)
        $currentId = Auth::id(); // This will give the authenticated user's ID, or null if not authenticated

        // Pass the $currentId variable to the view
        return view('faq.index', compact('currentId'));
    }
}
