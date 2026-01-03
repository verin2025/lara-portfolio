<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = DB::table('projects')
            ->join('categories', 'projects.category_id', '=', 'categories.id')
            ->select('projects.*', 'categories.name as category_name')
            ->orderBy('projects.created_at', 'desc')
            ->limit(12)
            ->get();
            
        $categories = DB::table('categories')
            ->where('type', 'project')
            ->orWhere('type', 'both')
            ->get();

        return view('frontend.portfolio.index', compact('projects', 'categories'));
    }

    public function show($slug)
    {
        $project = DB::table('projects')
            ->join('categories', 'projects.category_id', '=', 'categories.id')
            ->select('projects.*', 'categories.name as category_name')
            ->where('projects.slug', $slug)
            ->first();
            
        if (!$project) {
            abort(404);
        }
        
        $relatedProjects = DB::table('projects')
            ->where('category_id', $project->category_id)
            ->where('id', '!=', $project->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('frontend.portfolio.show', compact('project', 'relatedProjects'));
    }
}