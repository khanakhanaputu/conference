<?php

namespace App\Http\Controllers;

use App\Models\AgendaItem;
use App\Models\ImportantDate;
use App\Models\Message;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\RegistrationFee;
use App\Models\Speaker;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'speakers' => Speaker::active()->where('type', 'keynote')->ordered()->take(6)->get(),
            'dates' => ImportantDate::active()->chronological()->get(),
            'posts' => Post::published()->orderByDesc('published_at')->take(3)->get(),
            'partners' => Partner::active()->whereIn('type', ['sponsor', 'partner'])->ordered()->get()->groupBy('type'),
        ]);
    }

    public function agenda(): View
    {
        return view('site.agenda', [
            'page' => $this->systemPage('agenda', 'Conference Agenda'),
            'days' => AgendaItem::active()->chronological()->get()->groupBy(fn ($item) => $item->day->toDateString()),
        ]);
    }

    public function callForPapers(): View
    {
        return view('site.call-for-papers', [
            'page' => $this->systemPage('call-for-papers', 'Call for Papers'),
            'topics' => Topic::active()->ordered()->get(),
            'dates' => ImportantDate::active()->chronological()->get(),
        ]);
    }

    public function speakers(): View
    {
        return view('site.speakers', [
            'page' => $this->systemPage('speakers', 'Speakers'),
            'groups' => Speaker::active()->ordered()->get()->groupBy('type'),
        ]);
    }

    public function registration(): View
    {
        return view('site.registration', [
            'page' => $this->systemPage('registration', 'Registration'),
            'periods' => RegistrationFee::active()->ordered()->get()->groupBy('period'),
            'dates' => ImportantDate::active()->chronological()->get(),
        ]);
    }

    public function news(): View
    {
        return view('site.news.index', [
            'page' => $this->systemPage('news', 'News & Announcements'),
            'posts' => Post::published()->orderByDesc('published_at')->paginate(9),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('site.news.show', [
            'post' => $post,
            'related' => Post::published()->whereKeyNot($post->id)->orderByDesc('published_at')->take(3)->get(),
        ]);
    }

    public function contact(): View
    {
        return view('site.contact', [
            'page' => $this->systemPage('contact', 'Contact Us'),
        ]);
    }

    public function contactSend(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['nullable', 'string', 'max:190'],
            'body' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'max:0'], // honeypot: manusia tidak mengisinya
        ]);

        unset($data['website']);

        Message::create($data);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
    }

    public function page(string $slug): View
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        return view('site.page', ['page' => $page]);
    }

    /** Halaman sistem (judul + teks pengantar) dengan fallback bila belum ada di database. */
    private function systemPage(string $slug, string $fallbackTitle): Page
    {
        return Page::where('slug', $slug)->first()
            ?? new Page(['slug' => $slug, 'title' => $fallbackTitle]);
    }
}
