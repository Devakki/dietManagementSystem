<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutDoctor;
use App\Models\Post;
use App\Models\PricingPackage;
use App\Models\Program;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $about = AboutDoctor::where('is_active', true)->first();

        $featuredPosts = Post::published()
            ->featured()
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestPosts = Post::published()
            ->latest('published_at')
            ->take(6)
            ->get();

        $reviews = Review::active()->latest('time')->take(9)->get();

        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $packages = PricingPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.home', compact('about', 'featuredPosts', 'latestPosts', 'reviews', 'programs', 'packages'));
    }
}
