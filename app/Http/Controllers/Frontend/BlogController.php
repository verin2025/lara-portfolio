<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index()
    {
        $posts = DB::table('posts')
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->select('posts.*', 'categories.name as category_name')
            ->where('posts.status', 'published')
            ->orderBy('posts.created_at', 'desc')
            ->limit(12)
            ->get();
        
        $categories = DB::table('categories')
            ->where('type', 'post')
            ->orWhere('type', 'both')
            ->get();

        return view('frontend.blog.index', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = DB::table('posts')
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->select('posts.*', 'categories.name as category_name')
            ->where('posts.slug', $slug)
            ->where('posts.status', 'published')
            ->first();
            
        if (!$post) {
            abort(404);
        }
        
        $relatedPosts = DB::table('posts')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('frontend.blog.show', compact('post', 'relatedPosts'));
    }
}