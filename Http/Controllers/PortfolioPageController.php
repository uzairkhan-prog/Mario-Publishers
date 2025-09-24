<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Blog;
use Illuminate\Http\Request;

class PortfolioPageController extends Controller
{
    public function index()
    {
        $services = Service::whereNull('parent_id')->get();
        $portfolios = Portfolio::paginate(30);
        $blogs = Blog::paginate(6); // 6 items per page
        return view('portfolio', compact('services', 'blogs', 'portfolios'));
    }
}
