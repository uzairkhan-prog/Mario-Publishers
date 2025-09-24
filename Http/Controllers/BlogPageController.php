<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Portfolio;


class BlogPageController extends Controller
{
    public function index()
    {
        $services = Service::whereNull('parent_id')->get();
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(30); // 6 items per page
        $portfolios = Portfolio::all();
        return view('blog', compact('services', 'blogs', 'portfolios'));
    }

    // Display a single blog post by ID
    public function show($id)
    {
        $services = Service::all();
        $blog = Blog::findOrFail($id);
        $latestBlogs = Blog::latest()->take(2)->get();
        $portfolios = Portfolio::all();
        return view('blogs.blog-single', compact('services', 'blog', 'latestBlogs', 'portfolios'));
    }
}
