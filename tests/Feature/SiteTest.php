<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        $expect = [
            '/' => ['ICITS 2027', 'Technology for <span class="text-accent">Society</span>', 'Keynote Speakers', 'Important Dates', 'Latest News', 'data-countdown'],
            '/agenda' => ['Registration', 'Doctoral Forum', 'Closing Ceremony'],
            '/call-for-papers' => ['Submission types', 'Conference Themes', 'Artificial Intelligence and Society'],
            '/speakers' => ['Prof. Alex Morgan', 'Keynote Speakers', 'Invited Speakers'],
            '/registration' => ['Early Bird', 'IDR 2.500.000', 'USD 160', 'Conference kit'],
            '/news' => ['Call for Papers is now open'],
            '/contact' => ['Send Message', 'Conference Secretariat'],
            '/about' => ['A forum for ideas that matter'],
            '/why-attend' => ['Why you should come'],
            '/doctoral-forum' => ['Doctoral Forum'],
        ];

        foreach ($expect as $uri => $needles) {
            $response = $this->get($uri)->assertOk();
            foreach ($needles as $needle) {
                $response->assertSee($needle, false);
            }
        }
    }

    public function test_navigation_menu_comes_from_database_with_dropdown(): void
    {
        $this->get('/')
            ->assertSee('Call for Papers')
            ->assertSee('About the Conference')
            ->assertSee('data-dropdown', false);
    }

    public function test_news_article_and_missing_pages(): void
    {
        $post = Post::first();

        $this->get('/news/'.$post->slug)->assertOk()->assertSee($post->title);
        $this->get('/news/does-not-exist')->assertNotFound();
        $this->get('/no-such-page')->assertNotFound();
    }

    public function test_unpublished_page_and_future_post_are_hidden(): void
    {
        Page::where('slug', 'about')->update(['is_published' => false]);
        Post::create(['title' => 'Future', 'slug' => 'future', 'published_at' => now()->addWeek(), 'is_published' => true]);

        $this->get('/about')->assertNotFound();
        $this->get('/news/future')->assertNotFound();
        $this->get('/news')->assertDontSee('Future');
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/contact', ['name' => 'Budi', 'email' => 'budi@example.com', 'subject' => 'Hi', 'body' => 'Hello there'])
            ->assertRedirect('/contact');

        $this->assertDatabaseHas('messages', ['email' => 'budi@example.com', 'subject' => 'Hi']);
    }

    public function test_contact_form_validates_and_blocks_honeypot(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'nope', 'body' => ''])
            ->assertSessionHasErrors(['name', 'email', 'body']);

        $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'body' => 'spam', 'website' => 'http://spam'])
            ->assertSessionHasErrors('website');

        $this->assertSame(0, Message::count());
    }

    public function test_settings_drive_the_homepage(): void
    {
        app(Settings::class)->set([
            'hero_title' => 'Selamat Datang di Konferensi Uji',
            'color_primary' => '#123456',
            'show_news' => '0',
        ]);

        $this->get('/')
            ->assertSee('Selamat Datang di Konferensi Uji')
            ->assertSee('--c-primary:#123456', false)
            ->assertDontSee('Latest News');
    }

    public function test_hero_highlight_is_escaped(): void
    {
        app(Settings::class)->set(['hero_subtitle' => '<b>Bold</b> Future', 'hero_highlight' => 'Future']);

        $this->get('/')
            ->assertSee('&lt;b&gt;Bold&lt;/b&gt; <span class="text-accent">Future</span>', false)
            ->assertDontSee('<b>Bold</b>', false);
    }

    public function test_helpers(): void
    {
        $this->assertSame('14–16 September 2027', format_date_range(now()->setDate(2027, 9, 14), now()->setDate(2027, 9, 16)));
        $this->assertSame('30 Aug – 2 Sep 2027', format_date_range(now()->setDate(2027, 8, 30), now()->setDate(2027, 9, 2)));
        $this->assertSame('9 March 2027', format_date_range(now()->setDate(2027, 3, 9)));
        $this->assertSame('AM', initials('Prof. Alex Morgan, Ph.D.'));
        $this->assertSame('TW', initials('Prof. Dr. Tulus Winarsunu'));
        $this->assertSame('SR', initials('Dr. Sam Rivera'));
        $this->assertSame('B', initials('Budi'));
        $this->assertSame('?', initials('Dr.'));
        $this->assertSame('#', menu_href('#'));
        $this->assertSame('https://x.test/a', menu_href('https://x.test/a'));
        $this->assertSame(url('/about'), menu_href('about'));
    }
}
