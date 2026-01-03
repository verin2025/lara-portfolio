<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => DB::table('posts')->count(),
            'projects' => DB::table('projects')->count(),
            'messages' => DB::table('contact_messages')->where('read', false)->count(),
            'published_posts' => DB::table('posts')->where('status', 'published')->count(),
        ];

        return view('admin.dashboard.index', compact('stats'));
    }
}