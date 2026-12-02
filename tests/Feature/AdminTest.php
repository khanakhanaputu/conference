<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Speaker;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/speakers')->assertRedirect(route('admin.login'));
        $this->post('/admin/speakers', ['name' => 'x'])->assertRedirect(route('admin.login'));
    }

    public function test_login_and_logout(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Masuk');

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_every_admin_screen_renders(): void
    {
        $this->actingAs($this->admin);

        foreach (['dashboard', 'settings', 'account', 'messages', 'pages', 'posts', 'menu-items', 'speakers',
            'important-dates', 'registration-fees', 'agenda-items', 'topics', 'partners', 'users'] as $screen) {
            $this->get("/admin/{$screen}")->assertOk();
        }

        foreach (['pages', 'posts', 'menu-items', 'speakers', 'important-dates', 'registration-fees',
            'agenda-items', 'topics', 'partners', 'users'] as $resource) {
            $this->get("/admin/{$resource}/create")->assertOk();
        }
    }

    public function test_every_record_has_a_working_edit_screen(): void
    {
        $this->actingAs($this->admin);

        $models = [
            'pages' => Page::class, 'menu-items' => MenuItem::class, 'speakers' => Speaker::class,
            'posts' => \App\Models\Post::class, 'important-dates' => \App\Models\ImportantDate::class,
            'registration-fees' => \App\Models\RegistrationFee::class, 'agenda-items' => \App\Models\AgendaItem::class,
            'topics' => \App\Models\Topic::class, 'partners' => \App\Models\Partner::class, 'users' => User::class,
        ];

        foreach ($models as $route => $model) {
            $this->get("/admin/{$route}/".$model::first()->getKey().'/edit')->assertOk();
        }
    }

    public function test_speaker_crud_with_photo_upload(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->admin);

        $this->post('/admin/speakers', [
            'name' => 'Dr. Test Person', 'type' => 'invited', 'title' => 'Researcher',
            'sort_order' => '', 'is_active' => '1',
            'photo' => UploadedFile::fake()->image('p.jpg', 400, 500),
        ])->assertRedirect(route('admin.speakers.index'));

        $speaker = Speaker::where('name', 'Dr. Test Person')->firstOrFail();
        $this->assertSame(0, $speaker->sort_order);
        $this->assertTrue($speaker->is_active);
        Storage::disk('uploads')->assertExists($speaker->photo);
        $firstPhoto = $speaker->photo;

        // Ganti foto: file lama harus terhapus.
        $this->put("/admin/speakers/{$speaker->id}", [
            'name' => 'Dr. Test Person', 'type' => 'invited', 'is_active' => '0',
            'photo' => UploadedFile::fake()->image('q.jpg', 400, 500),
        ])->assertRedirect(route('admin.speakers.index'));

        $speaker->refresh();
        $this->assertFalse($speaker->is_active);
        $this->assertNotSame($firstPhoto, $speaker->photo);
        Storage::disk('uploads')->assertMissing($firstPhoto);
        Storage::disk('uploads')->assertExists($speaker->photo);

        $this->get('/speakers')->assertDontSee('Dr. Test Person'); // nonaktif -> tidak tampil

        $photo = $speaker->photo;
        $this->delete("/admin/speakers/{$speaker->id}")->assertRedirect(route('admin.speakers.index'));
        $this->assertModelMissing($speaker);
        Storage::disk('uploads')->assertMissing($photo);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/speakers', ['name' => '', 'type' => 'bogus'])->assertSessionHasErrors(['name', 'type']);
        $this->post('/admin/speakers', ['name' => 'X', 'type' => 'keynote', 'photo' => UploadedFile::fake()->create('a.pdf', 10)])
            ->assertSessionHasErrors('photo');
        $this->post('/admin/important-dates', ['label' => 'A', 'date' => '2027-05-10', 'end_date' => '2027-05-01'])
            ->assertSessionHasErrors('end_date');
        $this->post('/admin/agenda-items', ['title' => 'A', 'day' => '2027-05-10', 'start_time' => '10:00', 'end_time' => '09:00'])
            ->assertSessionHasErrors('end_time');
    }

    public function test_pages_slug_rules(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/pages', ['title' => 'Visa Information', 'content' => '<p>Hi</p>', 'is_published' => '1'])
            ->assertRedirect(route('admin.pages.index'));
        $this->assertDatabaseHas('pages', ['slug' => 'visa-information', 'is_system' => false]);
        $this->get('/visa-information')->assertOk()->assertSee('Hi', false);

        // Slug otomatis dijaga unik.
        $this->post('/admin/pages', ['title' => 'Visa Information']);
        $this->assertDatabaseHas('pages', ['slug' => 'visa-information-2']);

        // Slug yang bentrok dengan route bawaan ditolak.
        $this->post('/admin/pages', ['title' => 'X', 'slug' => 'admin'])->assertSessionHasErrors('slug');
        $this->post('/admin/pages', ['title' => 'X', 'slug' => 'Bad Slug!'])->assertSessionHasErrors('slug');
    }

    public function test_system_pages_are_protected(): void
    {
        $this->actingAs($this->admin);
        $page = Page::where('slug', 'agenda')->firstOrFail();

        $this->delete("/admin/pages/{$page->id}")->assertSessionHas('error');
        $this->assertModelExists($page);

        // Slug halaman sistem tidak bisa diubah, tetapi isinya bisa.
        $this->put("/admin/pages/{$page->id}", ['title' => 'Schedule', 'slug' => 'hacked', 'content' => '<p>New intro</p>', 'is_published' => '1'])
            ->assertRedirect();
        $page->refresh();
        $this->assertSame('agenda', $page->slug);
        $this->assertSame('Schedule', $page->title);
        $this->get('/agenda')->assertSee('New intro', false)->assertSee('Schedule');
    }

    public function test_custom_page_can_be_deleted(): void
    {
        $this->actingAs($this->admin);
        $page = Page::where('slug', 'why-attend')->firstOrFail();

        $this->delete("/admin/pages/{$page->id}")->assertRedirect(route('admin.pages.index'));
        $this->assertModelMissing($page);
    }

    public function test_menu_nesting_is_limited_to_two_levels(): void
    {
        $this->actingAs($this->admin);
        $about = MenuItem::where('label', 'About')->firstOrFail();
        $home = MenuItem::where('label', 'Home')->firstOrFail();

        // Item yang punya submenu tidak boleh dijadikan submenu.
        $this->put("/admin/menu-items/{$about->id}", ['label' => 'About', 'url' => '#', 'parent_id' => $home->id])
            ->assertSessionHasErrors('parent_id');

        $this->post('/admin/menu-items', ['label' => 'Visa', 'url' => '/visa', 'parent_id' => $about->id, 'is_active' => '1'])
            ->assertRedirect();
        $this->get('/')->assertSee('Visa');
    }

    public function test_settings_update_validates_and_saves(): void
    {
        Storage::fake('uploads');
        $this->actingAs($this->admin);

        $payload = fn (array $over = []) => array_merge(['color_primary' => '#112233', 'color_accent' => '#aabbcc'], $over);

        $this->put('/admin/settings', $payload(['color_primary' => 'red']))->assertSessionHasErrors('color_primary');
        $this->put('/admin/settings', $payload(['contact_email' => 'nope']))->assertSessionHasErrors('contact_email');

        $this->put('/admin/settings', $payload([
            'site_name' => 'NEWCONF 2030',
            'hero_title' => 'Hello World',
            'show_news' => '0',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 80),
        ]))->assertRedirect()->assertSessionHas('success');

        $settings = app(Settings::class);
        $this->assertSame('NEWCONF 2030', $settings->get('site_name'));
        $this->assertSame('0', $settings->get('show_news'));
        $this->assertSame('#112233', $settings->get('color_primary'));
        Storage::disk('uploads')->assertExists($settings->get('logo'));

        $this->get('/')->assertSee('NEWCONF 2030')->assertSee('Hello World')->assertSee('uploads/'.$settings->get('logo'), false);
    }

    public function test_messages_flow(): void
    {
        $this->post('/contact', ['name' => 'Ani', 'email' => 'ani@example.com', 'subject' => 'Visa letter', 'body' => 'Need help']);
        $this->actingAs($this->admin);

        $this->get('/admin/dashboard')->assertSee('Visa letter');
        $message = \App\Models\Message::firstOrFail();
        $this->assertNull($message->read_at);

        $this->get("/admin/messages/{$message->id}")->assertOk()->assertSee('Need help');
        $this->assertNotNull($message->fresh()->read_at);

        $this->delete("/admin/messages/{$message->id}")->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($message);
    }

    public function test_user_management_and_account(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/users', ['name' => 'Second Admin', 'email' => 'second@example.com', 'password' => 'secret-pass-1'])
            ->assertRedirect(route('admin.users.index'));
        $second = User::where('email', 'second@example.com')->firstOrFail();
        $this->assertNotSame('secret-pass-1', $second->password); // tersimpan sebagai hash

        // Tidak boleh menghapus diri sendiri.
        $this->delete("/admin/users/{$this->admin->id}")->assertSessionHas('error');
        $this->assertModelExists($this->admin);

        // Ganti password sendiri butuh password lama.
        $this->put('/admin/account', ['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])
            ->assertSessionHasErrors('current_password');
        $this->put('/admin/account', ['name' => 'Admin', 'email' => 'admin@example.com', 'current_password' => 'password', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])
            ->assertSessionHasNoErrors();

        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'new-password-1'])
            ->assertRedirect(route('admin.dashboard'));
    }
}
