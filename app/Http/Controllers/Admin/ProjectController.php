<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = DB::table('projects')
            ->join('categories', 'projects.category_id', '=', 'categories.id')
            ->select('projects.*', 'categories.name as category_name')
            ->orderBy('projects.created_at', 'desc')
            ->paginate(10);
            
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = DB::table('categories')->get();
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:2048',
            'project_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'technologies' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $validated['image'] = $path;
        }

        $validated['slug'] = Str::slug($validated['title']);
        DB::table('projects')->insert($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Проект успешно создан!');
    }

    public function edit($id)
    {
        $project = DB::table('projects')->where('id', $id)->first();
        if (!$project) {
            abort(404);
        }
        
        $categories = DB::table('categories')->get();
        return view('admin.projects.edit', compact('project', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'project_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'technologies' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $validated['image'] = $path;
        }

        $validated['slug'] = Str::slug($validated['title']);
        DB::table('projects')->where('id', $id)->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Проект успешно обновлен!');
    }

    public function destroy($id)
    {
        DB::table('projects')->where('id', $id)->delete();
        return redirect()->route('admin.projects.index')
            ->with('success', 'Проект успешно удален!');
    }
}
