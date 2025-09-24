<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Blog;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Method to show the main page with services
    public function index()
    {
        $services = Service::whereNull('parent_id')->get();
        $blogs = Blog::take(6)->get(); // Fetch only the first 6 services
        $portfolios = Portfolio::all();
        return view('index', compact('services', 'blogs', 'portfolios')); // Adjust this to your actual view name
    }

    // Testing
    public function test()
    {
        $services = Service::take(6)->get();
        $blogs = Blog::take(6)->get(); // Fetch only the first 6 services
        return view('test', compact('services', 'blogs')); // Adjust this to your actual view name
    }
}
