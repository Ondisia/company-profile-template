<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::active()->ordered()->take(6)->get();
        $portfolios = Portfolio::active()->featured()->ordered()->take(6)->get();
        $testimonials = Testimonial::active()->ordered()->take(6)->get();
        $partners = Partner::active()->ordered()->get();

        return view('pages.home', compact('services', 'portfolios', 'testimonials', 'partners'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        $services = Service::active()->ordered()->get();
        return view('pages.services', compact('services'));
    }

    public function serviceShow(string $slug)
    {
        $service = Service::where('slug', $slug)->active()->firstOrFail();
        $relatedServices = Service::active()->where('id', '!=', $service->id)->ordered()->take(3)->get();
        
        return view('pages.service-detail', compact('service', 'relatedServices'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::active()->ordered()->paginate(12);
        return view('pages.portfolio', compact('portfolios'));
    }

    public function portfolioShow(string $slug)
    {
        $portfolio = Portfolio::where('slug', $slug)->active()->firstOrFail();
        $relatedPortfolios = Portfolio::active()->where('id', '!=', $portfolio->id)->ordered()->take(3)->get();
        
        return view('pages.portfolio-detail', compact('portfolio', 'relatedPortfolios'));
    }

    public function team()
    {
        $teamMembers = TeamMember::active()->ordered()->get();
        return view('pages.team', compact('teamMembers'));
    }

    public function blog()
    {
        $posts = Post::published()->recent()->paginate(12);
        return view('pages.blog', compact('posts'));
    }

    public function blogShow(string $slug)
    {
        $post = Post::where('slug', $slug)->published()->firstOrFail();
        $post->incrementViews();
        
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn($q) => $q->where('category_id', $post->category_id))
            ->recent()
            ->take(3)
            ->get();
        
        return view('pages.blog-detail', compact('post', 'relatedPosts'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
