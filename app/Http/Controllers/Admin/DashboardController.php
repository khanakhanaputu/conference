<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgendaItem;
use App\Models\ImportantDate;
use App\Models\Message;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Speaker;
use App\Models\Topic;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['label' => 'Halaman', 'count' => Page::count(), 'route' => 'admin.pages.index', 'color' => 'bg-sky-100 text-sky-700'],
            ['label' => 'Berita', 'count' => Post::count(), 'route' => 'admin.posts.index', 'color' => 'bg-amber-100 text-amber-700'],
            ['label' => 'Pembicara', 'count' => Speaker::count(), 'route' => 'admin.speakers.index', 'color' => 'bg-violet-100 text-violet-700'],
            ['label' => 'Agenda', 'count' => AgendaItem::count(), 'route' => 'admin.agenda-items.index', 'color' => 'bg-emerald-100 text-emerald-700'],
            ['label' => 'Topik', 'count' => Topic::count(), 'route' => 'admin.topics.index', 'color' => 'bg-rose-100 text-rose-700'],
            ['label' => 'Mitra', 'count' => Partner::count(), 'route' => 'admin.partners.index', 'color' => 'bg-slate-200 text-slate-700'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'unread' => Message::unread()->count(),
            'recentMessages' => Message::latest()->take(5)->get(),
            'nextDates' => ImportantDate::active()->where('date', '>=', today())->chronological()->take(5)->get(),
        ]);
    }
}
