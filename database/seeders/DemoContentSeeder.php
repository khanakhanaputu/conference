<?php

namespace Database\Seeders;

use App\Models\AgendaItem;
use App\Models\ImportantDate;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\RegistrationFee;
use App\Models\Speaker;
use App\Models\Topic;
use Illuminate\Database\Seeder;

/**
 * Konten contoh agar situs langsung terlihat lengkap.
 * Semua nama, institusi, tanggal dan harga di sini hanya placeholder, ganti lewat CMS.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->pages();
        $this->menu();
        $this->once(Speaker::class, fn () => $this->speakers());
        $this->once(ImportantDate::class, fn () => $this->dates());
        $this->once(RegistrationFee::class, fn () => $this->fees());
        $this->once(AgendaItem::class, fn () => $this->agenda());
        $this->once(Topic::class, fn () => $this->topics());
        $this->once(Partner::class, fn () => $this->partners());
        $this->once(Post::class, fn () => $this->posts());
    }

    private function once(string $model, callable $seed): void
    {
        if ($model::count() === 0) {
            $seed();
        }
    }

    private function pages(): void
    {
        $pages = [
            // Halaman sistem: judul & teks pengantar untuk halaman yang datanya terstruktur.
            ['agenda', 'General Conference Agenda', 'Three days of keynotes, parallel sessions and conversations', '<p>All times are local time. The programme may be adjusted slightly; the latest version is always on this page.</p>', true],
            ['call-for-papers', 'Call for Papers', 'Share your research with an international audience', '<p>We invite original papers on innovation, technology and society. Master\'s and doctoral students are warmly encouraged to present thesis findings and research in progress.</p><h3>Submission types</h3><ul><li>Original research papers</li><li>Conceptual and theoretical papers</li><li>Research in progress (especially doctoral work)</li><li>Case studies and practice reports</li><li>Systematic reviews</li></ul><h3>Publication</h3><p>Accepted papers are presented in thematic sessions and published in the conference proceedings. Selected papers may be recommended to partner journals after an additional review.</p>', true],
            ['speakers', 'Keynote Speakers', 'Distinguished scholars and practitioners', '<p>Our speakers bring perspectives from universities, research institutes and industry across several regions.</p>', true],
            ['registration', 'Registration', 'Secure your place at ICITS 2027', '<p>Registration is open to presenters and non-presenting participants. Early bird rates apply until the end of May.</p>', true],
            ['news', 'News & Announcements', 'Latest updates from the organizing committee', null, true],
            ['contact', 'Contact Us', 'Questions? We are happy to help', '<p>Send us a message and the organizing committee will reply within a few working days.</p>', true],

            // Halaman kustom (bisa diedit, diganti atau dihapus).
            ['about', 'About the Conference', 'Who we are and what we do', '<h2>A forum for ideas that matter</h2><p>The International Conference on Innovation, Technology and Society brings together researchers, practitioners and policy makers who ask how new technology can serve people and communities.</p><p>Over three days, participants take part in keynote talks, parallel paper sessions and a doctoral forum, with plenty of time for informal conversation.</p><h3>Our aims</h3><ul><li>Provide a platform for high-quality, interdisciplinary research.</li><li>Support early-career researchers with mentoring and feedback.</li><li>Build lasting networks across institutions and countries.</li></ul><h3>Organizing committee</h3><p>The conference is organized by a volunteer committee of faculty and researchers. Replace this section with your committee list.</p>', false],
            ['why-attend', 'Why Attend', 'Five reasons to join us', '<h2>Why you should come</h2><ol><li><strong>Present your work</strong> to an engaged, international audience.</li><li><strong>Learn from keynote speakers</strong> who shape the field.</li><li><strong>Get feedback</strong> in small, friendly parallel sessions.</li><li><strong>Meet collaborators</strong> for future projects and publications.</li><li><strong>Explore the host city</strong> during the social programme.</li></ol>', false],
            ['doctoral-forum', 'Doctoral Forum', 'A supportive space for early-career researchers', '<h2>Doctoral Forum</h2><p>The Doctoral Forum is a dedicated session for master\'s and doctoral students. Present your thesis or dissertation in progress and receive constructive feedback from a panel of senior scholars.</p><h3>Who can join?</h3><p>Students currently enrolled in a master\'s or doctoral programme in any field related to the conference themes.</p><h3>How to apply</h3><p>Register as a presenter and select "Doctoral Forum" when submitting your abstract.</p>', false],
        ];

        foreach ($pages as [$slug, $title, $subtitle, $content, $system]) {
            Page::firstOrCreate(
                ['slug' => $slug],
                ['title' => $title, 'subtitle' => $subtitle, 'content' => $content, 'is_system' => $system, 'is_published' => true],
            );
        }
    }

    private function menu(): void
    {
        if (MenuItem::count() > 0) {
            return;
        }

        MenuItem::create(['label' => 'Home', 'url' => '/', 'sort_order' => 10]);

        $about = MenuItem::create(['label' => 'About', 'url' => '#', 'sort_order' => 20]);
        foreach ([['About the Conference', '/about'], ['Why Attend', '/why-attend'], ['Agenda', '/agenda']] as $i => [$label, $url]) {
            MenuItem::create(['label' => $label, 'url' => $url, 'parent_id' => $about->id, 'sort_order' => ($i + 1) * 10]);
        }

        MenuItem::create(['label' => 'Call for Papers', 'url' => '/call-for-papers', 'sort_order' => 30]);
        MenuItem::create(['label' => 'Speakers', 'url' => '/speakers', 'sort_order' => 40]);
        MenuItem::create(['label' => 'Registration', 'url' => '/registration', 'sort_order' => 50]);
        MenuItem::create(['label' => 'Doctoral Forum', 'url' => '/doctoral-forum', 'sort_order' => 60]);
        MenuItem::create(['label' => 'News', 'url' => '/news', 'sort_order' => 70]);
        MenuItem::create(['label' => 'Contact', 'url' => '/contact', 'sort_order' => 80]);
    }

    private function speakers(): void
    {
        $rows = [
            ['Prof. Alex Morgan, Ph.D.', 'Professor of Computer Science', 'University of Example, Indonesia', 'keynote'],
            ['Dr. Sam Rivera', 'Director, Center for Digital Society', 'Example Institute of Technology, Japan', 'keynote'],
            ['Prof. Taylor Nguyen', 'Professor of Public Policy', 'Example National University, Singapore', 'keynote'],
            ['Dr. Priya Raman', 'Principal Researcher, Responsible AI', 'Example Research Lab, India', 'keynote'],
            ['Prof. Daniel Okafor', 'Professor of Information Systems', 'University of Example, Nigeria', 'keynote'],
            ['Dr. Maya Lindqvist', 'Head of Innovation Studies', 'Example University, Sweden', 'keynote'],
            ['Dr. Rizky Pratama', 'Senior Lecturer in Education Technology', 'Example State University, Indonesia', 'invited'],
            ['Dr. Elena Petrova', 'Research Fellow in Data Ethics', 'Example Institute, Germany', 'invited'],
        ];

        foreach ($rows as $i => [$name, $title, $affiliation, $type]) {
            Speaker::create(compact('name', 'title', 'affiliation', 'type') + ['sort_order' => ($i + 1) * 10]);
        }
    }

    private function dates(): void
    {
        $rows = [
            ['Abstract Submission Opens', '2027-02-01', null, false],
            ['Early Bird Registration', '2027-02-01', '2027-05-31', false],
            ['Regular Registration', '2027-06-01', '2027-08-31', false],
            ['Abstract Submission Deadline', '2027-06-30', null, true],
            ['Notification of Acceptance', '2027-07-15', null, false],
            ['Full Paper Submission', '2027-08-31', null, false],
            ['Conference Dates', '2027-09-14', '2027-09-16', true],
        ];

        foreach ($rows as $i => [$label, $date, $end, $highlight]) {
            ImportantDate::create([
                'label' => $label, 'date' => $date, 'end_date' => $end,
                'is_highlight' => $highlight, 'sort_order' => $i * 10,
            ]);
        }
    }

    private function fees(): void
    {
        $inclusions = "Conference kit\nLunch and coffee breaks\nWelcome dinner\nCity tour";
        $rows = [
            ['Early Bird', '1 February – 31 May 2027', 'Academic / Public Presenter', 2500000, 160],
            ['Early Bird', '1 February – 31 May 2027', 'Postgraduate Student Presenter', 1800000, 115],
            ['Early Bird', '1 February – 31 May 2027', 'Conference Participant', 1500000, 95],
            ['Regular', '1 June – 31 August 2027', 'Academic / Public Presenter', 3000000, 190],
            ['Regular', '1 June – 31 August 2027', 'Postgraduate Student Presenter', 2200000, 140],
            ['Regular', '1 June – 31 August 2027', 'Conference Participant', 1800000, 115],
        ];

        foreach ($rows as $i => [$period, $dates, $category, $idr, $usd]) {
            RegistrationFee::create([
                'period' => $period, 'period_dates' => $dates, 'category' => $category,
                'price_idr' => $idr, 'price_usd' => $usd, 'inclusions' => $inclusions,
                'sort_order' => ($i + 1) * 10,
            ]);
        }
    }

    private function agenda(): void
    {
        $rows = [
            ['2027-09-14', '13:00', '15:00', 'Registration', null, 'Main Lobby'],
            ['2027-09-14', '15:00', '17:00', 'Doctoral Forum', 'Master\'s and doctoral students present their work in progress.', 'Room A'],
            ['2027-09-14', '18:00', '21:00', 'Welcome Dinner', 'Informal reception for all participants.', 'Garden Terrace'],
            ['2027-09-15', '09:00', '12:00', 'Keynote Presentations', 'Opening remarks followed by keynote talks and a panel discussion.', 'Main Hall'],
            ['2027-09-15', '12:00', '13:00', 'Lunch Break', null, null],
            ['2027-09-15', '13:00', '17:00', 'Parallel Sessions I', 'Paper presentations in thematic tracks.', 'Rooms A–D'],
            ['2027-09-16', '09:00', '11:00', 'Parallel Sessions II', 'Paper presentations in thematic tracks.', 'Rooms A–D'],
            ['2027-09-16', '11:30', '12:30', 'Closing Ceremony & Awards', 'Best paper and best presenter awards.', 'Main Hall'],
            ['2027-09-16', '13:30', '17:00', 'City Tour', 'Optional guided visit to cultural highlights of the city.', null],
        ];

        foreach ($rows as $i => [$day, $start, $end, $title, $description, $location]) {
            AgendaItem::create(compact('day', 'title', 'description', 'location') + [
                'start_time' => $start, 'end_time' => $end, 'sort_order' => $i,
            ]);
        }
    }

    private function topics(): void
    {
        $topics = [
            'Artificial Intelligence and Society',
            'Digital Transformation in Public and Private Sectors',
            'Sustainable and Green Technology',
            'Smart Cities and Urban Innovation',
            'Education Technology and Lifelong Learning',
            'Health Technology and Well-being',
            'Digital Governance, Law and Policy',
            'Cybersecurity, Privacy and Trust',
            'Innovation, Entrepreneurship and the Creative Economy',
            'Culture, Ethics and Human Values in a Digital Age',
        ];

        foreach ($topics as $i => $title) {
            Topic::create(['title' => $title, 'sort_order' => ($i + 1) * 10]);
        }
    }

    private function partners(): void
    {
        $rows = [
            ['University of Example', 'organizer'],
            ['Example Institute of Technology', 'supporter'],
            ['Acme Foundation', 'sponsor'],
            ['Globex Research Fund', 'sponsor'],
            ['Journal of Example Studies', 'partner'],
            ['Example Press', 'partner'],
        ];

        foreach ($rows as $i => [$name, $type]) {
            Partner::create(['name' => $name, 'type' => $type, 'sort_order' => ($i + 1) * 10]);
        }
    }

    private function posts(): void
    {
        $rows = [
            ['Call for Papers is now open', 'We are accepting abstracts on innovation, technology and society. Submit by 30 June 2027.', '<p>We are delighted to announce that the call for papers for ICITS 2027 is now open.</p><p>Abstracts can be submitted until <strong>30 June 2027</strong>. Please read the topic list on the Call for Papers page before submitting.</p>', '-30 days'],
            ['Keynote speakers announced', 'Meet the first group of keynote speakers joining us in Yogyakarta this September.', '<p>The organizing committee is pleased to introduce the keynote speakers for ICITS 2027.</p><p>Visit the Speakers page to read about their work and the topics they will address.</p>', '-14 days'],
            ['Early bird registration extended', 'Early bird rates are available until 31 May 2027.', '<p>Thanks to your enthusiasm, early bird registration remains open until <strong>31 May 2027</strong>.</p><p>See the Registration page for the full fee table.</p>', '-3 days'],
        ];

        foreach ($rows as [$title, $excerpt, $content, $when]) {
            Post::create([
                'title' => $title,
                'slug' => \Illuminate\Support\Str::slug($title),
                'excerpt' => $excerpt,
                'content' => $content,
                'published_at' => now()->modify($when),
                'is_published' => true,
            ]);
        }
    }
}
