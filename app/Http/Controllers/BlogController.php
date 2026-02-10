<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    private function getPosts()
    {
        return [
            [
                'title' => 'Berapa Biaya Joki Website di 2025?',
                'slug' => 'biaya-joki-website-2025',
                'category' => 'Website',
                'excerpt' => 'Panduan lengkap biaya jasa joki website, proses kerja, dan tips memilih vendor.',
                'image' => 'images/blog/blog-1.png',
                'date' => '10 Jan 2026',
                'featured' => true,
                'content' => "Biaya jasa joki website di tahun 2025 sangat bervariasi.\n\nTergantung kompleksitas, fitur, dan deadline pengerjaan.\n\nMenggunakan jasa profesional akan menghemat waktu dan tenaga."
            ],
            [
                'title' => 'Website Custom vs Template',
                'slug' => 'website-custom-vs-template',
                'category' => 'Insight',
                'excerpt' => 'Mana yang cocok untuk bisnis kamu? Simak perbedaannya di sini.',
                'image' => 'images/blog/blog-2.png',
                'date' => '8 Jan 2026',
                'featured' => false,
                'content' => "Website custom memberikan fleksibilitas penuh.\n\nSedangkan template lebih cepat dan murah.\n\nPilihan terbaik tergantung kebutuhan bisnismu."
            ],
        ];
    }

    public function index()
    {
        $posts = $this->getPosts();
        return view('blog.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = collect($this->getPosts())
            ->firstWhere('slug', $slug);

        abort_if(!$post, 404);

        return view('blog.show', compact('post'));
    }
}
