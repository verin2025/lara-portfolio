<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        DB::table('users')->insert([
            'name' => 'Администратор',
            'email' => 'admin@laraportfolio.test',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Create regular user
        DB::table('users')->insert([
            'name' => 'Пользователь',
            'email' => 'user@laraportfolio.test',
            'email_verified_at' => now(),
            'password' => Hash::make('user123'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create categories
        $categories = [
            ['name' => 'Веб-разработка', 'type' => 'both'],
            ['name' => 'Дизайн', 'type' => 'both'],
            ['name' => 'Мобильные приложения', 'type' => 'project'],
            ['name' => 'Laravel', 'type' => 'post'],
            ['name' => 'JavaScript', 'type' => 'post'],
            ['name' => 'UI/UX', 'type' => 'both'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'type' => $category['type'],
                'description' => 'Описание категории ' . $category['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Get category IDs
        $categoryIds = DB::table('categories')->pluck('id')->toArray();
        $userId = DB::table('users')->where('email', 'user@laraportfolio.test')->first()->id;

        // Create posts
        for ($i = 1; $i <= 5; $i++) {
            DB::table('posts')->insert([
                'title' => 'Пример статьи ' . $i,
                'slug' => 'primer-stati-' . $i,
                'content' => '<p>Это содержимое статьи номер ' . $i . '. Здесь может быть много текста, изображений и других элементов.</p><p>Вторая часть статьи с дополнительной информацией.</p>',
                'excerpt' => 'Краткое описание статьи номер ' . $i,
                'image' => 'posts/sample-' . (($i % 3) + 1) . '.jpg',
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'user_id' => $userId,
                'status' => $i > 2 ? 'published' : 'draft',
                'views' => rand(10, 1000),
                'published_at' => now()->subDays(rand(1, 30)),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        // Create projects
        $technologies = ['Laravel, Vue.js, Tailwind CSS', 'React, Node.js, MongoDB', 'Flutter, Firebase', 'WordPress, PHP, MySQL'];
        
        for ($i = 1; $i <= 4; $i++) {
            DB::table('projects')->insert([
                'title' => 'Проект ' . $i,
                'slug' => 'proekt-' . $i,
                'description' => 'Подробное описание проекта номер ' . $i . '. Это может быть веб-сайт, мобильное приложение или другая разработка.',
                'image' => 'projects/project-' . (($i % 4) + 1) . '.jpg',
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'project_url' => 'https://example.com/project' . $i,
                'github_url' => 'https://github.com/username/project' . $i,
                'technologies' => $technologies[($i - 1) % count($technologies)],
                'featured' => $i <= 2,
                'order' => $i,
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now()->subDays(rand(1, 60)),
            ]);
        }
    }
}
