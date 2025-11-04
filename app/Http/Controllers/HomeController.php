<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 mobil untuk ditampilkan di homepage
        $featuredCars = Vehicle::take(3)->get();
        return view('frontend.index', compact('featuredCars'));
    }

    public function cars()
    {
        $cars = Vehicle::paginate(6);
        return view('frontend.cars', compact('cars'));
    }

    public function carDetail($id)
    {
        $car = Vehicle::findOrFail($id);
        return view('frontend.car-detail', compact('car'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        // Simpan ke database atau kirim email
        \App\Models\Contact::create($validated);

        return back()->with('success', 'Thank you for contacting us!');
    }
}
