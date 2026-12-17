<?php

namespace Database\Seeders;

use App\Models\Meme;
use Illuminate\Database\Seeder;

class MemeSeeder extends Seeder
{
    public function run(): void
    {
        $memes = [
            ['name' => 'Rickroll', 'year' => 2007, 'origin' => 'Saite, kas sola kaut ko interesantu, bet atver Rika Astlija dziesmu "Never Gonna Give You Up". Sākās 4chan forumā.'],
            ['name' => 'Trollface', 'year' => 2008, 'origin' => 'Ar MS Paint zīmēta seja, ko izmantoja interneta trolli. Kļuva par vienu no pirmajiem rage comic tēliem.'],
            ['name' => 'Nyan Cat', 'year' => 2011, 'origin' => 'Pikseļu kaķis ar Pop-Tart ķermeni, kas lido pa kosmosu, atstājot varavīksni. Video ar bezgalīgu dziesmu savāca miljoniem skatījumu.'],
            ['name' => 'Grumpy Cat', 'year' => 2012, 'origin' => 'Kaķis Tardar Sauce ar dabiski nīgru sejas izteiksmi. Kļuva tik slavens, ka parādījās reklāmās un uz preču iepakojumiem.'],
            ['name' => 'Gangnam Style', 'year' => 2012, 'origin' => 'PSY dziesma un deja, kas kļuva par pirmo YouTube video ar miljardu skatījumu.'],
            ['name' => 'Harlem Shake', 'year' => 2013, 'origin' => 'Īsi video, kur viens cilvēks dejo viens pats, bet pēc basa nokrišanas visa telpa sāk trakot.'],
            ['name' => 'Doge', 'year' => 2013, 'origin' => 'Šiba inu suns Kabosu ar sānisku skatienu un krāsainu Comic Sans tekstu, piemēram, "such wow". Foto ir no 2010. gada, bet par memu tas kļuva 2013. gadā.'],
            ['name' => 'Distracted Boyfriend', 'year' => 2017, 'origin' => 'Stock foto, kur puisis atskatās uz citu meiteni, kamēr viņa draudzene ir šokā. Izmanto, lai parādītu, ka kāds izvēlas jaunu lietu vecās vietā.'],
            ['name' => 'Big Chungus', 'year' => 2018, 'origin' => 'Resns Bugs Bunny kadrs no 1941. gada multfilmas, ko internets pārvērta par izdomātu videospēli.'],
            ['name' => 'Skibidi Toilet', 'year' => 2023, 'origin' => 'YouTube Shorts sērija, kur dziedošas galvas no tualetēm karo ar cilvēkiem, kuriem kameru galvas. Kļuva par Gen Alpha brainrot simbolu.'],
        ];

        foreach ($memes as $meme) {
            Meme::create($meme);
        }
    }
}