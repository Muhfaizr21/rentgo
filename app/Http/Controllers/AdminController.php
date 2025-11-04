<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Contact;

class AdminController extends Controller
{
    /**
     * Halaman Dashboard Admin
     */
    public function index()
    {
        // Data statistik sederhana
        $stats = [
            'totalCars' => Vehicle::count(),
            'totalUsers' => User::count(),
            'totalContacts' => Contact::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
