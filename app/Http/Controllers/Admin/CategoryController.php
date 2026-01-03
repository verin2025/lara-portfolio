<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')
            ->select('categories.*', 
                DB::raw('(SELECT COUNT(*) FROM posts WHERE posts.category_id = categories.id) as posts_count'),
                DB::raw('(SELECT COUNT(*) FROM projects WHERE projects.category_id = categories.id) as projects_count'))
            ->paginate(10);
            
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255',
            'type' => 'required|in:post,project,both',
        ]);

        DB::table('categories')->insert([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Категория создана!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $id,
            'type' => 'required|in:post,project,both',
        ]);

        DB::table('categories')->where('id', $id)->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Категория обновлена!');
    }

    public function destroy($id)
    {
        $postsCount = DB::table('posts')->where('category_id', $id)->count();
        $projectsCount = DB::table('projects')->where('category_id', $id)->count();
        
        if ($postsCount > 0 || $projectsCount > 0) {
            return back()->with('error', 'Нельзя удалить категорию с записями!');
        }

        DB::table('categories')->where('id', $id)->delete();
        return back()->with('success', 'Категория удалена!');
    }
}
