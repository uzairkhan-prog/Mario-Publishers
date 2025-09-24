<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portfolio;

class ServicePageController extends Controller
{
    public function index()
    {
        $services = Service::whereNull('parent_id')->paginate(30);
        $portfolios = Portfolio::all();
        return view('service', compact('services', 'portfolios'));
    }

    // Display a single blog post by ID
    public function show($id)
    {
        // Fetch services with their children using eager loading
        $services = Service::with('children')->whereNull('parent_id')->get();
        $service = Service::with('children')->findOrFail($id); // Load the specific service and its children
        $portfolios = Portfolio::all();
        $latestServices = Service::latest()->take(2)->get();

        return view('services.service-single', compact('services', 'service', 'latestServices', 'portfolios'));
    }
}
