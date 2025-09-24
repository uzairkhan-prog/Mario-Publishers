<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portfolio;

class AboutPageController extends Controller
{
    // Method to show the main page with services
    public function index()
    {
        $services = Service::whereNull('parent_id')->get();
        $portfolios = Portfolio::all();
        return view('about', compact('services', 'portfolios')); // Adjust this to your actual view name
    }
}
