<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        // Menampilkan maksimal 10 kursus terbaru
        $featured = Course::latest()
            ->take(10)
            ->get();

        return view('home', compact('siteName', 'featured'));
    }
}