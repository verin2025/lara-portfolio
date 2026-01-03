<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = DB::table('projects')
            ->where('featured', true)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        $latestPosts = DB::table('posts')
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('frontend.home.index', compact('featuredProjects', 'latestPosts'));
    }
}
