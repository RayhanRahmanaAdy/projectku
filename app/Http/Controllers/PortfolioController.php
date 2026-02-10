<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function getPortfolios()
    {
        return collect([
            [
                'slug' => 'ecommerce',
                'title' => 'Website E-Commerce',
                'category' => 'Website',
                'tech' => 'Laravel, MySQL',
                'image' => 'images/portfolio/ecommerce.png',
                'description' => 'Website penjualan online lengkap dengan sistem transaksi dan manajemen produk.',
                'features' => [
                    'Manajemen produk',
                    'Keranjang & checkout',
                    'Dashboard admin',
                    'Payment gateway'
                ]
            ],
            [
                'slug' => 'chatbot',
                'title' => 'Chatbot Customer Service',
                'category' => 'Sistem',
                'tech' => 'AI Chatbot, API',
                'image' => 'images/portfolio/chatbot.png',
                'description' => 'Chatbot otomatis untuk membantu interaksi pelanggan secara real-time.',
                'features' => [
                    'Auto reply',
                    'Integrasi WhatsApp',
                    'Keyword training'
                ]
            ],
            [
                'slug' => 'authentication-system',
                'title' => 'Authentication System',
                'category' => 'Sistem',
                'tech' => 'Auth & Security',
                'image' => 'images/portfolio/auth.png',
                'description' => 'Sistem login dan keamanan user dengan role & permission.',
                'features' => [
                    'Login & register',
                    'Role management',
                    'Proteksi halaman'
                ]
            ],
            [
                'slug' => 'spk-beasiswa',
                'title' => 'SPK Beasiswa',
                'category' => 'Sistem',
                'tech' => 'Decision Support System',
                'image' => 'images/portfolio/spk.png',
                'description' => 'Sistem pendukung keputusan untuk seleksi penerima beasiswa.',
                'features' => [
                    'Perhitungan kriteria',
                    'Perangkingan otomatis',
                    'Laporan hasil seleksi'
                ]
            ],
            [
                'slug' => 'landing-page',
                'title' => 'Landing Page',
                'category' => 'Landing Page',
                'tech' => 'Company Profile',
                'image' => 'images/portfolio/landing.png',
                'description' => 'Landing page profesional untuk promosi produk atau jasa.',
                'features' => [
                    'Desain modern',
                    'CTA conversion',
                    'Responsive'
                ]
            ],
            [
                'slug' => 'absensi-perusahaan',
                'title' => 'Absensi Perusahaan',
                'category' => 'Sistem',
                'tech' => 'Attendance System',
                'image' => 'images/portfolio/absensi.png',
                'description' => 'Sistem absensi karyawan berbasis web.',
                'features' => [
                    'Check-in & check-out',
                    'Rekap absensi',
                    'Manajemen karyawan'
                ]
            ],
            [
                'slug' => 'penjadwalan-wo',
                'title' => 'Penjadwalan Wedding Organizer',
                'category' => 'Sistem',
                'tech' => 'Scheduling System',
                'image' => 'images/portfolio/wo.png',
                'description' => 'Sistem penjadwalan event untuk wedding organizer.',
                'features' => [
                    'Manajemen event',
                    'Kalender jadwal',
                    'Notifikasi'
                ]
            ],
        ]);
    }

    public function index()
    {
        $portfolios = $this->getPortfolios();

        return view('portfolio.index', compact('portfolios'));
    }

    public function show($slug)
    {
        $portfolio = $this->getPortfolios()->firstWhere('slug', $slug);

        abort_if(!$portfolio, 404);

        return view('portfolio.show', compact('portfolio'));
    }

}
