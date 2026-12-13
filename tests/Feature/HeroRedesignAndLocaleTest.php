<?php

use App\Models\LearningPath;
use App\Models\Lesson;
use Illuminate\Support\Facades\Config;

test('hero renders split minimalist layout with single h1, anchor CTA, and target projects section', function () {
    $response = $this->get(route('home'));

    $response->assertOk();

    $html = $response->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);

    $response->assertSee('data-hero-section', false)
        ->assertSee('hero-container', false)
        ->assertSee('hero-content', false)
        ->assertSee('hero-visual', false)
        ->assertSee('hero-illustration', false)
        ->assertSee('Hi, I&#039;m', false)
        ->assertSee(e(config('portfolio.profile.role')).'.', false)
        ->assertSee("Let's Talk")
        ->assertSee('href="'.route('contact').'"', false)
        ->assertSee('images/profile/randi-mulyana.webp', false)
        ->assertSee('images/tech/laravel.svg', false)
        ->assertSee('images/tech/nodejs.svg', false);
});

test('hero open to work badge is controlled by config flag', function () {
    Config::set('portfolio.profile.open_to_work', true);

    $enabledResponse = $this->get(route('home'));
    $enabledResponse->assertOk()
        ->assertSee('Available for work');

    Config::set('portfolio.profile.open_to_work', false);

    $disabledResponse = $this->get(route('home'));
    $disabledResponse->assertOk()
        ->assertDontSee('Available for work');
});

test('hero CV button is omitted when cv_url is blank or unsafe and renders safely when configured', function () {
    Config::set('portfolio.profile.cv_url', null);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('>Download CV<', false)
        ->assertDontSee('href="#"', false);

    Config::set('portfolio.profile.cv_url', 'javascript:alert(1)');

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('javascript:alert(1)', false)
        ->assertDontSee('>Download CV<', false);

    Config::set('portfolio.profile.cv_url', 'https://cdn.example.com/randi-cv.pdf');

    $configuredResponse = $this->get(route('home'));
    $configuredResponse->assertOk()
        ->assertSee('>Download CV<', false)
        ->assertSee('href="https://cdn.example.com/randi-cv.pdf"', false)
        ->assertSee('target="_blank"', false)
        ->assertSee('rel="noopener noreferrer"', false);
});

test('hero head script is scoped to homepage only while theme initialization and toggle remain global', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('data-hero-init', false)
        ->assertSee('data-theme-init', false)
        ->assertSee('data-theme-toggle', false)
        ->assertSee('data-language-switcher', false);

    $this->get(route('about'))
        ->assertOk()
        ->assertDontSee('data-hero-init', false)
        ->assertSee('data-theme-init', false)
        ->assertSee('data-theme-toggle', false)
        ->assertSee('data-language-switcher', false);

    $this->get(route('projects.index'))
        ->assertOk()
        ->assertDontSee('data-hero-init', false)
        ->assertSee('data-theme-toggle', false)
        ->assertSee('data-language-switcher', false);
});

test('locale endpoint switches to Indonesian, persists in session, and translates navbar hero and sections', function () {
    Config::set('portfolio.profile.open_to_work', true);
    Config::set('portfolio.profile.cv_url', 'https://cdn.example.com/randi-cv.pdf');

    $postResponse = $this->from(route('home'))
        ->post(route('locale.update'), ['locale' => 'id']);

    $postResponse->assertRedirect(route('home'))
        ->assertSessionHas('locale', 'id');

    $homeResponse = $this->get(route('home'));
    $homeResponse->assertOk()
        ->assertSee('<html lang="id"', false)
        ->assertSee('data-set-locale="id"', false)
        ->assertSee('Tersedia untuk bekerja')
        ->assertSee('Halo, saya')
        ->assertSee('Web Developer — Laravel &amp; Tailwind.', false)
        ->assertSee('Mari Bicara')
        ->assertSee('Unduh CV')
        ->assertSee('Beranda')
        ->assertSee('Tentang')
        ->assertSee('Proyek')
        ->assertSee('Belajar')
        ->assertSee('Kontak')
        ->assertSee('Tentang Karya &amp; Filosofi Saya', false)
        ->assertSee('Proyek Unggulan')
        ->assertSee('Platform Belajar')
        ->assertSee('Artikel Terbaru')
        ->assertSee('Keahlian Teknis &amp; Teknologi', false)
        ->assertSee('Perjalanan Developer');
});

test('locale endpoint switches back from Indonesian to English', function () {
    $this->withSession(['locale' => 'id'])
        ->from(route('home'))
        ->post(route('locale.update'), ['locale' => 'en'])
        ->assertRedirect(route('home'))
        ->assertSessionHas('locale', 'en');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('<html lang="en"', false)
        ->assertSee('Available for work')
        ->assertSee("Let's Talk")
        ->assertSee('Download CV');
});

test('locale endpoint rejects unsupported locales without overwriting current locale', function () {
    $this->withSession(['locale' => 'id'])
        ->from(route('home'))
        ->post(route('locale.update'), ['locale' => 'fr'])
        ->assertRedirect(route('home'))
        ->assertSessionHasErrors('locale')
        ->assertSessionHas('locale', 'id');
});

test('middleware falls back safely to default locale when session holds unsupported value', function () {
    $this->withSession(['locale' => 'xx'])
        ->get(route('home'))
        ->assertOk()
        ->assertSee('<html lang="en"', false)
        ->assertSee('Scroll to explore');
});

test('public pages translate accurately in Indonesian including natural lesson pluralization', function () {
    $path = LearningPath::factory()->create([
        'difficulty' => 'beginner',
    ]);
    Lesson::factory()->count(2)->create([
        'learning_path_id' => $path->id,
    ]);

    $this->withSession(['locale' => 'id'])
        ->get(route('about'))
        ->assertOk()
        ->assertSee('Perjalanan Developer')
        ->assertSee('Kompetensi Teknis')
        ->assertSee('Pemrograman');

    $this->withSession(['locale' => 'id'])
        ->get(route('contact'))
        ->assertOk()
        ->assertSee('Hubungi Saya')
        ->assertSee('Kirim Pesan');

    $this->withSession(['locale' => 'id'])
        ->get(route('learn.index'))
        ->assertOk()
        ->assertSee('Pemula')
        ->assertSee('2 materi')
        ->assertDontSee('materis');
});
