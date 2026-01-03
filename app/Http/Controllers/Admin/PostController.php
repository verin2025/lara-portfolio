<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = DB::table('posts')
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->select('posts.*', 'categories.name as category_name')
            ->orderBy('posts.created_at', 'desc')
            ->paginate(10);
            
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = DB::table('categories')->get();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        $validated['slug'] = Str::slug($validated['title']);
        $validated['user_id'] = auth()->id();

        DB::table('posts')->insert($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Статья успешно создана!');
    }

    public function edit($id)
    {
        $post = DB::table('posts')->where('id', $id)->first();
        if (!$post) {
            abort(404);
        }
        
        $categories = DB::table('categories')->get();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $validated['image'] = $path;
        }

        $validated['slug'] = Str::slug($validated['title']);
        DB::table('posts')->where('id', $id)->update($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Статья успешно обновлена!');
    }

    public function destroy($id)
    {
        DB::table('posts')->where('id', $id)->delete();
        return redirect()->route('admin.posts.index')
            ->with('success', 'Статья успешно удалена!');
    }
}
