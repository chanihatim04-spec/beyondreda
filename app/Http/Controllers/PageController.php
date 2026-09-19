<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View { return view('pages.home'); }
    public function pricing(): View { return view('pages.pricing'); }
    public function installation(): View { return view('pages.installation'); }
    public function contact(): View { return view('pages.contact'); }
    public function faq(): View { return view('pages.faq'); }

    public function blog(): View
    {
        return view('pages.blog', ['articles' => $this->articles()]);
    }

    public function article(string $slug): View
    {
        $article = collect($this->articles())->firstWhere('slug', $slug);
        abort_unless($article, 404);

        return view('pages.article', compact('article'));
    }

    private function articles(): array
    {
        return [
            ['slug' => 'iptv-installeren-smart-tv', 'category' => 'Smart TV', 'date' => '18 september 2026', 'read' => '6 min', 'title' => 'IPTV installeren op Samsung en LG Smart TV', 'excerpt' => 'Volg deze praktische stappen om binnen enkele minuten te starten op je Smart TV.', 'image' => 'https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'beste-iptv-apps', 'category' => 'Apps', 'date' => '12 september 2026', 'read' => '5 min', 'title' => 'De beste IPTV-apps voor elk apparaat', 'excerpt' => 'Een heldere vergelijking van Smarters Pro, TiviMate, IBO Player en VLC.', 'image' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'buffering-oplossen', 'category' => 'Tips', 'date' => '4 september 2026', 'read' => '4 min', 'title' => 'Buffering oplossen: 7 snelle controles', 'excerpt' => 'Verbeter je verbinding en instellingen voor een soepelere kijkervaring.', 'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'fire-stick-installatie', 'category' => 'Fire Stick', 'date' => '29 augustus 2026', 'read' => '7 min', 'title' => 'IPTV instellen op Amazon Fire TV Stick', 'excerpt' => 'Van Downloader tot Xtream Codes: de complete installatie uitgelegd.', 'image' => 'https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'internet-snelheid-iptv', 'category' => 'Tips', 'date' => '20 augustus 2026', 'read' => '4 min', 'title' => 'Welke internetsnelheid heb je nodig?', 'excerpt' => 'Dit heb je nodig voor HD, Full HD en 4K op één of meerdere apparaten.', 'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1000&q=80'],
            ['slug' => 'iptv-op-iphone-ipad', 'category' => 'iOS', 'date' => '14 augustus 2026', 'read' => '5 min', 'title' => 'IPTV kijken op iPhone en iPad', 'excerpt' => 'De juiste app kiezen, inloggen en je favorieten organiseren op iOS.', 'image' => 'https://images.unsplash.com/photo-1512499617640-c74ae3a79d37?auto=format&fit=crop&w=1000&q=80'],
        ];
    }
}
