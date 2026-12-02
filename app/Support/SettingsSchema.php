<?php

namespace App\Support;

/**
 * Daftar seluruh pengaturan situs yang bisa diedit dari CMS.
 * Dipakai oleh halaman Pengaturan, seeder (nilai awal) dan helper setting().
 *
 * Tipe field: text, textarea, editor, url, email, color, datetime, checkbox, image.
 */
class SettingsSchema
{
    public static function groups(): array
    {
        return [
            'general' => [
                'title' => 'Identitas Konferensi',
                'description' => 'Nama, tanggal, lokasi dan logo konferensi.',
                'fields' => [
                    'site_name' => ['label' => 'Nama Singkat', 'type' => 'text', 'default' => 'ICITS 2027', 'help' => 'Dipakai pada logo teks, judul tab browser dan footer.'],
                    'site_title' => ['label' => 'Nama Lengkap Konferensi', 'type' => 'text', 'default' => 'The 1st International Conference on Innovation, Technology and Society', 'width' => 'full'],
                    'tagline' => ['label' => 'Tagline', 'type' => 'text', 'default' => 'Connecting Ideas, Building Communities, Shaping the Future', 'width' => 'full'],
                    'event_date_text' => ['label' => 'Tanggal Acara (teks)', 'type' => 'text', 'default' => '14–16 September 2027', 'help' => 'Ditampilkan apa adanya di hero dan footer.'],
                    'event_location' => ['label' => 'Lokasi (teks)', 'type' => 'text', 'default' => 'Grand Convention Hall, Yogyakarta, Indonesia'],
                    'event_start' => ['label' => 'Waktu Mulai Acara', 'type' => 'datetime', 'default' => '2027-09-14T08:00', 'help' => 'Dipakai untuk hitung mundur di beranda.'],
                    'meta_description' => ['label' => 'Deskripsi SEO', 'type' => 'textarea', 'default' => 'Official website of the International Conference on Innovation, Technology and Society. Submit your paper, register and find the agenda.', 'width' => 'full', 'help' => 'Ringkasan untuk mesin pencari (maks. 160 karakter).'],
                    'logo' => ['label' => 'Logo (header)', 'type' => 'image', 'default' => null, 'help' => 'Disarankan PNG transparan, tinggi sekitar 80 px (format JPG/PNG/WebP, maks. 5 MB). Kosongkan untuk memakai logo teks.'],
                    'logo_footer' => ['label' => 'Logo (footer, versi terang)', 'type' => 'image', 'default' => null, 'help' => 'Dipakai di footer yang berlatar gelap. Jika kosong, logo header dipakai.'],
                    'favicon' => ['label' => 'Favicon', 'type' => 'image', 'default' => null],
                ],
            ],

            'theme' => [
                'title' => 'Warna Tema',
                'description' => 'Warna utama yang dipakai di seluruh situs publik.',
                'fields' => [
                    'color_primary' => ['label' => 'Warna Dasar (gelap)', 'type' => 'color', 'default' => '#111111', 'help' => 'Teks judul, garis, footer dan blok gelap. Pilih warna yang sangat gelap.'],
                    'color_accent' => ['label' => 'Warna Aksen', 'type' => 'color', 'default' => '#ff4f00', 'help' => 'Tombol utama, ikon bintang dan kata yang disorot. Teks di atasnya berwarna putih.'],
                ],
            ],

            'hero' => [
                'title' => 'Hero (Bagian Atas Beranda)',
                'description' => 'Sambutan utama dan tombol ajakan (call-to-action).',
                'fields' => [
                    'hero_title' => ['label' => 'Baris Atas (huruf tipis)', 'type' => 'text', 'default' => 'ICITS 2027', 'help' => 'Biasanya nama singkat + tahun.'],
                    'hero_subtitle' => ['label' => 'Judul Besar (huruf tebal)', 'type' => 'text', 'default' => 'Technology for Society', 'help' => 'Singkat, 2–4 kata, tampil kapital.'],
                    'hero_highlight' => ['label' => 'Kata yang Disorot', 'type' => 'text', 'default' => 'Society', 'help' => 'Bagian dari Judul Besar yang diberi warna aksen. Kosongkan bila tidak perlu.'],
                    'hero_tagline' => ['label' => 'Paragraf Pengantar', 'type' => 'textarea', 'default' => 'The 1st International Conference on Innovation, Technology and Society brings together researchers, practitioners and policy makers working on how technology serves people.', 'width' => 'full'],
                    'hero_image' => ['label' => 'Foto Hero', 'type' => 'image', 'default' => null, 'help' => 'Foto lebar rasio 2:1 (min. 1600 px). Jika kosong, tanggal & lokasi acara ditampilkan sebagai blok tipografi.'],
                    'header_cta_label' => ['label' => 'Tombol Header — Teks', 'type' => 'text', 'default' => 'Register', 'help' => 'Tombol oranye di kanan atas. Kosongkan untuk menyembunyikan.'],
                    'header_cta_url' => ['label' => 'Tombol Header — URL', 'type' => 'text', 'default' => '/registration'],
                    'cta1_label' => ['label' => 'Tombol 1 — Teks', 'type' => 'text', 'default' => 'Be a Presenter & Author'],
                    'cta1_url' => ['label' => 'Tombol 1 — URL', 'type' => 'text', 'default' => '/registration'],
                    'cta2_label' => ['label' => 'Tombol 2 — Teks', 'type' => 'text', 'default' => 'Join as a Participant'],
                    'cta2_url' => ['label' => 'Tombol 2 — URL', 'type' => 'text', 'default' => '/registration'],
                ],
            ],

            'about' => [
                'title' => 'Bagian "Tentang" di Beranda',
                'description' => 'Pengantar singkat konferensi dan ringkasan angka.',
                'fields' => [
                    'about_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'About Us'],
                    'about_subtitle' => ['label' => 'Sub-judul', 'type' => 'text', 'default' => 'The 1st International Conference on Innovation, Technology and Society'],
                    'about_content' => ['label' => 'Isi', 'type' => 'editor', 'width' => 'full', 'default' => '<p>ICITS is an international academic forum where researchers, practitioners and policy makers meet to share ideas on how innovation and technology shape our societies.</p><p>More than a conference, it is a journey: a place to test early findings, receive honest feedback and build collaborations that last well beyond three days in September.</p><p>Young scholars and seasoned experts sit at the same table, and every voice is welcome.</p>'],
                    'about_button_label' => ['label' => 'Teks Tombol', 'type' => 'text', 'default' => 'General Conference Agenda'],
                    'about_button_url' => ['label' => 'URL Tombol', 'type' => 'text', 'default' => '/agenda'],
                    'stat1_value' => ['label' => 'Angka 1', 'type' => 'text', 'default' => '3'],
                    'stat1_label' => ['label' => 'Label Angka 1', 'type' => 'text', 'default' => 'Days of Sessions'],
                    'stat2_value' => ['label' => 'Angka 2', 'type' => 'text', 'default' => '5+'],
                    'stat2_label' => ['label' => 'Label Angka 2', 'type' => 'text', 'default' => 'Keynote Speakers'],
                    'stat3_value' => ['label' => 'Angka 3', 'type' => 'text', 'default' => '100+'],
                    'stat3_label' => ['label' => 'Label Angka 3', 'type' => 'text', 'default' => 'Expected Papers'],
                    'stat4_value' => ['label' => 'Angka 4', 'type' => 'text', 'default' => '20+'],
                    'stat4_label' => ['label' => 'Label Angka 4', 'type' => 'text', 'default' => 'Countries'],
                ],
            ],

            'venue' => [
                'title' => 'Lokasi / Venue',
                'description' => 'Informasi tempat penyelenggaraan.',
                'fields' => [
                    'venue_title' => ['label' => 'Judul', 'type' => 'text', 'default' => 'Conference Venue'],
                    'venue_subtitle' => ['label' => 'Sub-judul (kota)', 'type' => 'text', 'default' => 'Yogyakarta, Indonesia'],
                    'venue_name' => ['label' => 'Nama Tempat', 'type' => 'text', 'default' => 'Grand Convention Hall'],
                    'venue_map_url' => ['label' => 'Link Google Maps', 'type' => 'url', 'default' => 'https://maps.google.com/?q=Yogyakarta'],
                    'venue_description' => ['label' => 'Deskripsi', 'type' => 'editor', 'width' => 'full', 'default' => '<p>Yogyakarta is a historic city in the heart of Java, known for its universities, arts and welcoming atmosphere. The venue is a short ride from the airport and railway station, with hotels and restaurants within walking distance.</p>'],
                    'venue_image' => ['label' => 'Foto Venue', 'type' => 'image', 'default' => null],
                ],
            ],

            'closing' => [
                'title' => 'Ajakan Penutup',
                'description' => 'Blok kutipan besar di bagian bawah beranda.',
                'fields' => [
                    'closing_text' => ['label' => 'Teks', 'type' => 'textarea', 'width' => 'full', 'default' => 'ICITS values dialogue, collaboration and intellectual courage. Come as you are, bring your questions, and leave with new colleagues. Let us build the future together.'],
                ],
            ],

            'sections' => [
                'title' => 'Tampilan Beranda',
                'description' => 'Pilih bagian mana yang tampil di beranda.',
                'fields' => [
                    'show_countdown' => ['label' => 'Tampilkan hitung mundur', 'type' => 'checkbox', 'default' => '1'],
                    'show_about' => ['label' => 'Tampilkan bagian Tentang', 'type' => 'checkbox', 'default' => '1'],
                    'show_venue' => ['label' => 'Tampilkan bagian Venue', 'type' => 'checkbox', 'default' => '1'],
                    'show_speakers' => ['label' => 'Tampilkan Keynote Speakers', 'type' => 'checkbox', 'default' => '1'],
                    'show_dates' => ['label' => 'Tampilkan Tanggal Penting', 'type' => 'checkbox', 'default' => '1'],
                    'show_news' => ['label' => 'Tampilkan Berita Terbaru', 'type' => 'checkbox', 'default' => '1'],
                    'show_partners' => ['label' => 'Tampilkan Sponsor & Mitra', 'type' => 'checkbox', 'default' => '1'],
                ],
            ],

            'papers' => [
                'title' => 'Call for Papers & Registrasi',
                'description' => 'Link pengiriman makalah dan catatan pendaftaran.',
                'fields' => [
                    'cfp_submit_label' => ['label' => 'Tombol Kirim Abstrak — Teks', 'type' => 'text', 'default' => 'Submit Your Abstract'],
                    'cfp_submit_url' => ['label' => 'Tombol Kirim Abstrak — URL', 'type' => 'text', 'default' => '/contact'],
                    'cfp_guidelines_label' => ['label' => 'Tombol Panduan — Teks', 'type' => 'text', 'default' => 'Submission Guidelines'],
                    'cfp_guidelines_url' => ['label' => 'Tombol Panduan — URL', 'type' => 'text', 'default' => '', 'help' => 'Isi dengan link PDF/Google Docs. Kosongkan untuk menyembunyikan tombol.'],
                    'registration_note' => ['label' => 'Catatan di Halaman Registrasi', 'type' => 'textarea', 'width' => 'full', 'default' => 'All fees are per person. Payment instructions are sent by email after your registration is confirmed.'],
                ],
            ],

            'contact' => [
                'title' => 'Kontak & Media Sosial',
                'description' => 'Tampil di footer dan halaman Kontak.',
                'fields' => [
                    'contact_email' => ['label' => 'Email', 'type' => 'email', 'default' => 'info@example.com'],
                    'contact_phone' => ['label' => 'Telepon / WhatsApp', 'type' => 'text', 'default' => ''],
                    'contact_address' => ['label' => 'Alamat', 'type' => 'textarea', 'width' => 'full', 'default' => ''],
                    'social_instagram' => ['label' => 'Instagram (URL)', 'type' => 'url', 'default' => ''],
                    'social_facebook' => ['label' => 'Facebook (URL)', 'type' => 'url', 'default' => ''],
                    'social_x' => ['label' => 'X / Twitter (URL)', 'type' => 'url', 'default' => ''],
                    'social_youtube' => ['label' => 'YouTube (URL)', 'type' => 'url', 'default' => ''],
                    'social_linkedin' => ['label' => 'LinkedIn (URL)', 'type' => 'url', 'default' => ''],
                ],
            ],

            'footer' => [
                'title' => 'Footer',
                'description' => 'Teks di bagian bawah setiap halaman.',
                'fields' => [
                    'footer_description' => ['label' => 'Deskripsi Singkat', 'type' => 'textarea', 'width' => 'full', 'default' => 'An international forum for researchers, practitioners and policy makers working on innovation, technology and society.'],
                    'footer_menu_title' => ['label' => 'Judul Kolom Menu', 'type' => 'text', 'default' => 'Quick Links'],
                    'footer_partners_title' => ['label' => 'Judul Kolom Pendukung', 'type' => 'text', 'default' => 'Supported By'],
                    'copyright' => ['label' => 'Teks Copyright', 'type' => 'text', 'default' => '© 2027. International Conference on Innovation, Technology and Society', 'width' => 'full'],
                ],
            ],
        ];
    }

    /** Seluruh field dalam satu array datar: key => definisi. */
    public static function fields(): array
    {
        $flat = [];

        foreach (static::groups() as $group) {
            foreach ($group['fields'] as $key => $field) {
                $flat[$key] = $field;
            }
        }

        return $flat;
    }

    public static function defaults(): array
    {
        return array_map(fn ($f) => $f['default'] ?? null, static::fields());
    }

    public static function default(string $key): mixed
    {
        return static::fields()[$key]['default'] ?? null;
    }
}
