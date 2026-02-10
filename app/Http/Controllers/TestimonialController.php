<?php

namespace App\Http\Controllers;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = [
            [
                'name' => 'Andi Pratama',
                'role' => 'Owner UMKM',
                'text' => 'Website saya jadi profesional dan cepat selesai. Pelayanan ramah dan responsif.',
                'rating' => 5,
                'avatar' => 'images/testimoni/user-1.jpg'
            ],
            [
                'name' => 'Siti Rahma',
                'role' => 'Online Seller',
                'text' => 'Desainnya rapi dan sesuai brand. Sangat recommended!',
                'rating' => 5,
                'avatar' => 'images/testimoni/user-2.jpg'
            ],
            [
                'name' => 'Budi Santoso',
                'role' => 'Startup Founder',
                'text' => 'Sistem custom sesuai kebutuhan bisnis kami. Worth it!',
                'rating' => 5,
                'avatar' => 'images/testimoni/user-3.png'
            ],
        ];

        return view('testimoni.index', compact('testimonials'));
    }
}
