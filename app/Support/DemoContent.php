<?php

namespace App\Support;

/**
 * Made-up data of the public demo (/ukazka). The demo runs only in the browser:
 * there are no accounts behind it and nothing is stored.
 */
class DemoContent
{
    /**
     * @return array{courses: list<array<string, mixed>>, departments: list<string>, people: list<array<string, mixed>>, topics: list<array{string, int, int}>}
     */
    public static function all(): array
    {
        return [
            'courses' => [self::phishing(), self::passwords(), self::gdpr()],
            'departments' => ['Účtáreň', 'Obchod', 'Výroba', 'Vedenie'],
            'people' => [
                ['name' => 'Jana Kováčová', 'department' => 'Účtáreň', 'progress' => 100, 'score' => 92, 'seen' => 'dnes'],
                ['name' => 'Peter Horváth', 'department' => 'Obchod', 'progress' => 67, 'score' => 74, 'seen' => 'včera'],
                ['name' => 'Mária Tóthová', 'department' => 'Účtáreň', 'progress' => 100, 'score' => 88, 'seen' => 'pred 3 dňami'],
                ['name' => 'Tomáš Varga', 'department' => 'Výroba', 'progress' => 33, 'score' => null, 'seen' => 'pred týždňom'],
                ['name' => 'Lucia Balážová', 'department' => 'Obchod', 'progress' => 100, 'score' => 81, 'seen' => 'dnes'],
                ['name' => 'Martin Kráľ', 'department' => 'Výroba', 'progress' => 0, 'score' => null, 'seen' => 'ešte neprihlásený'],
                ['name' => 'Zuzana Nagyová', 'department' => 'Vedenie', 'progress' => 100, 'score' => 96, 'seen' => 'včera'],
                ['name' => 'Michal Sloboda', 'department' => 'Výroba', 'progress' => 67, 'score' => 69, 'seen' => 'dnes'],
            ],
            // Topic, average of the entry test, average of the exit test.
            'topics' => [['Phishing', 48, 86], ['Heslá', 61, 90], ['Osobné údaje', 55, 79], ['Zariadenia', 52, 74]],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function phishing(): array
    {
        return [
            'title' => 'Phishing a podvodné správy',
            'cover' => asset('demo/kniznica-phishing.jpg'),
            'lessons' => [
                ['title' => 'Čo je phishing', 'text' => ['Phishing je správa, ktorá sa vydáva za niekoho dôveryhodného: banku, kuriéra, kolegu alebo nadriadeného. Cieľom je, aby ste klikli, zadali heslo, otvorili prílohu alebo poslali peniaze.', 'Útočník nepotrebuje prelomiť žiadny systém. Stačí mu, aby jeden človek v ponáhľaní urobil to, o čo ho požiada.'], 'tip' => 'Neočakávaná správa, ktorá niečo súrne žiada, si zaslúži druhý pohľad.'],
                ['title' => 'Ako ho rozpoznať', 'text' => ['Pozrite sa na skutočnú adresu odosielateľa, nie iba na zobrazené meno. Podvodné domény sa líšia o jedno písmeno alebo majú pridané slovo.', 'Skôr než na odkaz kliknete, prejdite po ňom myšou alebo ho v telefóne podržte. Uvidíte, kam naozaj vedie.'], 'tip' => 'Nátlak, hrozba a nezvyčajná požiadavka sú tri najčastejšie varovné znaky.'],
                ['title' => 'Klikol som. Čo teraz?', 'text' => ['Chyba sa môže stať každému. Najhoršie je mlčať. Ak ste zadali heslo, hneď ho zmeňte a informujte IT.', 'Ak ste zadali údaje karty, volajte banku. Ak ste otvorili prílohu, odpojte zariadenie od siete.'], 'tip' => 'Rýchle nahlásenie ochráni aj kolegov, ktorým prišla rovnaká správa.'],
            ],
            'questions' => [
                ['text' => 'Dostanete e-mail „od riaditeľa“ so žiadosťou o súrnu platbu na nový účet. Čo urobíte?', 'options' => ['Zaplatím, riaditeľ to chce hneď', 'Overím si to telefonicky na známom čísle', 'Odpíšem na e-mail a spýtam sa'], 'correct' => [1], 'why' => 'Overenie iným, známym kanálom je jediný spoľahlivý spôsob. Odpoveď na e-mail by prišla útočníkovi.'],
                ['text' => 'Ktorá adresa je podozrivá, ak vaša banka používa doménu banka.example?', 'options' => ['info@banka.example', 'podpora@banka-0verenie.example', 'noreply@banka.example'], 'correct' => [1], 'why' => 'Doména s pridaným slovom a nulou namiesto písmena O banke nepatrí.'],
                ['text' => 'Ktoré znaky patria medzi varovné? Vyberte všetky správne.', 'options' => ['Časový nátlak', 'Žiadosť o heslo', 'Správa obsahuje vaše meno', 'Odkaz vedie na inú adresu, než sľubuje text'], 'correct' => [0, 1, 3], 'why' => 'Vaše meno útočník ľahko zistí, samo o sebe nič nedokazuje ani nevyvracia.'],
                ['text' => 'Zámok v adresnom riadku znamená, že stránka je bezpečná a pravá.', 'options' => ['Pravda', 'Nepravda'], 'correct' => [1], 'why' => 'Zámok hovorí iba o šifrovanom spojení. Môže ho mať aj podvodná stránka.'],
                ['text' => 'Zadali ste heslo na podozrivej stránke. Čo urobíte ako prvé?', 'options' => ['Počkám, či sa niečo stane', 'Zmením heslo a nahlásim to', 'Zmažem e-mail a zabudnem na to'], 'correct' => [1], 'why' => 'Čím skôr heslo zmeníte a IT sa o tom dozvie, tým menej útočník stihne.'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function passwords(): array
    {
        return [
            'title' => 'Heslá a viacfaktorové overenie',
            'cover' => asset('demo/kniznica-hesla.jpg'),
            'lessons' => [
                ['title' => 'Silné heslo', 'text' => ['Dĺžka je dôležitejšia než zložitosť. Veta zo štyroch nesúvisiacich slov sa dobre pamätá a ťažko háda.', 'Každý účet má mať vlastné heslo. Správca hesiel ich vytvorí a zapamätá za vás.'], 'tip' => 'Jedno heslo na viacerých miestach je ako jeden kľúč od domu, auta aj kancelárie.'],
                ['title' => 'Druhý faktor', 'text' => ['Viacfaktorové overenie pridá k heslu druhý dôkaz, napríklad kód v aplikácii. Ukradnuté heslo potom nestačí.', 'Ak vám príde výzva na potvrdenie a neprihlasujete sa, zamietnite ju a zmeňte heslo.'], 'tip' => 'Overovací kód nikomu nediktujte. Ani „technickej podpore“.'],
            ],
            'questions' => [
                ['text' => 'Ktoré heslo je najlepšie?', 'options' => ['Peter1985!', 'modrý-bicykel-čaká-pri-jazere', 'qwerty123'], 'correct' => [1], 'why' => 'Dlhá fráza z nesúvisiacich slov odolá hádaniu oveľa lepšie.'],
                ['text' => 'V noci vám príde výzva na potvrdenie prihlásenia. Čo urobíte?', 'options' => ['Potvrdím, aby prestala', 'Zamietnem ju a zmením heslo', 'Ignorujem ju navždy'], 'correct' => [1], 'why' => 'Niekto už pozná vaše heslo a čaká na potvrdenie.'],
                ['text' => 'Firemné heslo môžem použiť aj na súkromnom e-shope.', 'options' => ['Pravda', 'Nepravda'], 'correct' => [1], 'why' => 'Únik z e-shopu by otvoril aj firemný účet.'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function gdpr(): array
    {
        return [
            'title' => 'Osobné údaje a GDPR',
            'cover' => asset('demo/kniznica-gdpr.jpg'),
            'lessons' => [
                ['title' => 'Čo je osobný údaj', 'text' => ['Každá informácia, podľa ktorej sa dá určiť konkrétny človek: meno, e-mail, telefón, fotografia aj identifikátor zariadenia.', 'Pracujte len s údajmi, ktoré na svoju úlohu naozaj potrebujete.'], 'tip' => 'Ak údaj nepotrebujete, nezbierajte ho.'],
                ['title' => 'Keď údaje uniknú', 'text' => ['E-mail nesprávnemu príjemcovi alebo stratený notebook môže byť porušením ochrany údajov.', 'Ohláste to hneď zodpovednej osobe. Firma má na oznámenie závažného porušenia úradu spravidla 72 hodín.'], 'tip' => 'Skryté chyby sa nedajú napraviť.'],
            ],
            'questions' => [
                ['text' => 'Čo z toho je osobný údaj?', 'options' => ['Pracovný e-mail s menom a priezviskom', 'Otváracie hodiny firmy', 'Cena výrobku'], 'correct' => [0], 'why' => 'Podľa mena v adrese sa dá určiť konkrétny človek.'],
                ['text' => 'Hromadný e-mail zákazníkom pošlete tak, aby ich adresy boli:', 'options' => ['v poli Komu', 'v skrytej kópii', 'v predmete správy'], 'correct' => [1], 'why' => 'V skrytej kópii príjemcovia nevidia adresy ostatných.'],
                ['text' => 'Tabuľku so zákazníkmi ste poslali nesprávnemu človeku. Stačí ho poprosiť o zmazanie a nikomu to nehovoriť.', 'options' => ['Pravda', 'Nepravda'], 'correct' => [1], 'why' => 'Incident treba ohlásiť, aj keď príjemca súbor zmaže.'],
            ],
        ];
    }
}
