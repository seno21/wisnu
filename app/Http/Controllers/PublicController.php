<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\FinancialTransaction;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Team;

class PublicController extends Controller
{
    public function home()
    {
        $announcements = Post::published()->byCategory('Pengumuman')->latest()->take(3)->get();
        $news = Post::published()->byCategory('Berita')->latest()->take(3)->get();
        $agenda = Post::published()->byCategory('Agenda')->latest()->take(3)->get();
        $sambutan = Post::published()->byCategory('Sambutan')->latest()->first();
        $galleries = Gallery::latest()->take(6)->get();
        $balance = FinancialTransaction::sum('amount');
        $totalIncome = FinancialTransaction::income()->sum('amount');
        $totalExpense = FinancialTransaction::expense()->sum('amount');
        $saldo = $totalIncome - $totalExpense;
        $totalCitizens = Citizen::active()->count();

        return view('public.home', compact('announcements', 'news', 'agenda', 'sambutan', 'galleries', 'saldo', 'totalCitizens'));
    }

    public function announcements()
    {
        $posts = Post::published()->latest()->paginate(10);
        return view('public.announcements.index', compact('posts'));
    }

    public function announcementShow(string $slug)
    {
        $post = Post::with('images')->where('slug', $slug)->firstOrFail();
        return view('public.announcements.show', compact('post'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();
        return view('public.gallery.index', compact('galleries'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function team()
    {
        $teams = Team::orderBy('sort_order')->get();
        return view('public.team', compact('teams'));
    }
}
