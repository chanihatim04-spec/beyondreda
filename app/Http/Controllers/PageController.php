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
            ['slug' => 'installation-smart-tv', 'category' => 'Smart TV', 'date' => '18 septembre 2026', 'read' => '6 min', 'title' => 'Installer Beyond Reda sur Smart TV Samsung et LG', 'excerpt' => 'Suivez ces étapes simples pour commencer à regarder en quelques minutes sur votre Smart TV.', 'image' => '/images/content/photo-1593784991095-a205069470b6-w1000.jpg'],
            ['slug' => 'meilleures-applications', 'category' => 'Applications', 'date' => '12 septembre 2026', 'read' => '5 min', 'title' => 'Les meilleures applications pour chaque appareil', 'excerpt' => 'Une comparaison claire de HOT Player, IBO Player Pro et Smarters Player Lite.', 'image' => '/images/content/photo-1551650975-87deedd944c3-w1000.jpg'],
            ['slug' => 'resoudre-buffering', 'category' => 'Astuces', 'date' => '4 septembre 2026', 'read' => '4 min', 'title' => 'Résoudre le buffering : 7 vérifications rapides', 'excerpt' => 'Améliorez votre connexion et vos réglages pour une lecture plus fluide.', 'image' => '/images/content/photo-1451187580459-43490279c0fa-w1000.jpg'],
            ['slug' => 'installation-fire-stick', 'category' => 'Fire Stick', 'date' => '29 août 2026', 'read' => '7 min', 'title' => 'Installer Beyond Reda sur Amazon Fire TV Stick', 'excerpt' => 'De l’Amazon Appstore à l’activation : l’installation complète expliquée.', 'image' => '/images/content/photo-1522869635100-9f4c5e86aa37-w1000.jpg'],
            ['slug' => 'vitesse-internet', 'category' => 'Astuces', 'date' => '20 août 2026', 'read' => '4 min', 'title' => 'Quelle vitesse internet vous faut-il ?', 'excerpt' => 'Ce qu’il vous faut pour la HD, la Full HD et la 4K sur un ou plusieurs appareils.', 'image' => '/images/content/photo-1544197150-b99a580bb7a8-w1000.jpg'],
            ['slug' => 'regarder-sur-iphone-ipad', 'category' => 'iOS', 'date' => '14 août 2026', 'read' => '5 min', 'title' => 'Regarder Beyond Reda sur iPhone et iPad', 'excerpt' => 'Choisir la bonne application, se connecter et organiser vos favoris sur iOS.', 'image' => '/images/content/photo-1512499617640-c74ae3a79d37-w1000.jpg'],
        ];
    }
}
