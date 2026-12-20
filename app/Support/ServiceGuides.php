<?php

namespace App\Support;

/**
 * Texts of the public service pages, keyed by the service slug (see SiteContent::slug of the audience).
 */
class ServiceGuides
{
    /**
     * @return array{lead: string, panel: array{title: string, rows: list<array{string, int}>}, features: list<array{string, string, string}>, steps: list<array{string, string}>, faq: list<array{string, string}>}
     */
    public static function for(string $slug): array
    {
        return self::all()[$slug];
    }

    /**
     * @return array<string, array{lead: string, panel: array{title: string, rows: list<array{string, int}>}, features: list<array{string, string, string}>, steps: list<array{string, string}>, faq: list<array{string, string}>}>
     */
    private static function all(): array
    {
        return [
            'pre-firmy' => [
                'lead' => 'Zamestnancov, oddelenia aj výsledky školenia spravujete na jednom mieste. Administrátor firmy vidí, kto sa kam dostal, bez tabuliek a ručného zisťovania.',
                'panel' => ['title' => 'Splnenie školenia podľa oddelení', 'rows' => [['Účtáreň', 92], ['Obchod', 74], ['Výroba', 58], ['Vedenie', 100]]],
                'features' => [
                    ['users', 'Zamestnanci a oddelenia', 'Ľudí pridáte po jednom alebo naraz zo súboru CSV a zaradíte ich do oddelení.'],
                    ['mail', 'Pozvánky e-mailom', 'Zamestnanec dostane pozvánku a heslo si nastaví sám.'],
                    ['chart', 'Prehľad celej firmy', 'Výsledky testov a splnené kurzy vidíte pre celú organizáciu.'],
                    ['shield', 'Oddelené údaje', 'Každá organizácia pracuje len so svojimi ľuďmi a výsledkami.'],
                ],
                'steps' => [
                    ['Dostanete prístup', 'Vytvoríme organizáciu a účet administrátora.'],
                    ['Pridáte ľudí', 'Import z CSV alebo ručne, potom rozdelenie do oddelení.'],
                    ['Priradíte kurzy', 'Celej firme, oddeleniu alebo vybraným ľuďom.'],
                ],
                'faq' => [
                    ['Treba niečo inštalovať?', 'Nie. Platforma beží v prehliadači na počítači aj v telefóne.'],
                    ['Môže mať firma viac školiteľov?', 'Áno. Administrátor firmy má navyše všetky možnosti školiteľa.'],
                    ['Čo ak zamestnanec odíde?', 'Jeho účet deaktivujete a prestane sa vedieť prihlásiť.'],
                ],
            ],
            'pre-skolitelov' => [
                'lead' => 'Použijete hotové kurzy alebo pripravíte vlastné. Kapitoly, materiály a testy upravíte bez programovania a výsledky máte hneď po ruke.',
                'panel' => ['title' => 'Úspešnosť podľa tém', 'rows' => [['Heslá', 86], ['Phishing', 63], ['GDPR', 71], ['Malvér', 79]]],
                'features' => [
                    ['book', 'Vlastné kurzy', 'Moduly, kapitoly s formátovaným textom a študijné materiály na stiahnutie.'],
                    ['check-circle', 'Šesť typov otázok', 'Jedna alebo viac správnych odpovedí, pravda či nepravda, krátka odpoveď, dopĺňanie a priraďovanie.'],
                    ['adjustments', 'Návrhy otázok od AI', 'Umelá inteligencia navrhne otázky z materiálov. Do testu idú až po vašom schválení.'],
                    ['chart', 'Analytika a export', 'Porovnanie vstupného a výstupného testu a export výsledkov.'],
                ],
                'steps' => [
                    ['Pripravíte obsah', 'Vyberiete hotový kurz alebo vytvoríte vlastný.'],
                    ['Zostavíte test', 'Z banky otázok, s časovým limitom a náhodným poradím.'],
                    ['Sledujete výsledky', 'Vidíte, ktorá téma robí ľuďom problémy.'],
                ],
                'faq' => [
                    ['Musím všetko tvoriť od začiatku?', 'Nie. Môžete vychádzať z hotových kurzov a upraviť ich podľa firmy.'],
                    ['Kontroluje AI aj správnosť otázok?', 'Návrh je len koncept. O tom, čo pôjde do testu, rozhodujete vy.'],
                    ['Dostanú zamestnanci upozornenie?', 'Áno, na priradený kurz, nový test aj blížiaci sa termín.'],
                ],
            ],
            'pre-zamestnancov' => [
                'lead' => 'Krátke lekcie, príklady z bežnej práce a okamžitá spätná väzba. Učiť sa dá po častiach, na počítači aj v telefóne.',
                'panel' => ['title' => 'Môj pokrok', 'rows' => [['Heslá a overenie', 100], ['Phishing', 67], ['Osobné údaje', 33], ['Zariadenia', 0]]],
                'features' => [
                    ['book', 'Kurz krok za krokom', 'Vždy vidíte, čo máte hotové a čo nasleduje.'],
                    ['check-circle', 'Vysvetlenie odpovedí', 'Po teste zistíte nielen výsledok, ale aj prečo je odpoveď správna.'],
                    ['trophy', 'Body a odznaky', 'Levely, odznaky a série motivujú pokračovať.'],
                    ['badge', 'Certifikát', 'Po splnení podmienok ho stiahnete v PDF s QR kódom na overenie.'],
                ],
                'steps' => [
                    ['Prihlásite sa', 'Cez pozvánku, ktorú dostanete e-mailom.'],
                    ['Prejdete lekcie', 'Vlastným tempom, do termínu určeného firmou.'],
                    ['Spravíte test', 'A po úspešnom absolvovaní získate certifikát.'],
                ],
                'faq' => [
                    ['Musím kurz dokončiť naraz?', 'Nie. Môžete sa vrátiť tam, kde ste skončili.'],
                    ['Čo ak v teste neuspejem?', 'Ak test dovoľuje ďalší pokus, preštudujete si vysvetlenia a skúsite to znova.'],
                    ['Vidia kolegovia moje výsledky?', 'Nie. Výsledky vidíte vy, školiteľ a administrátor firmy.'],
                ],
            ],
            'pre-vedenie' => [
                'lead' => 'Potrebujete vedieť, že ľudia povinné základy naozaj prešli. Prehľad ukáže, kto má kurz splnený, a certifikát to doloží.',
                'panel' => ['title' => 'Povinné základy', 'rows' => [['Phishing', 94], ['Heslá', 88], ['GDPR', 81], ['Zariadenia', 76]]],
                'features' => [
                    ['bell', 'Termíny a pripomienky', 'Zamestnanci dostanú upozornenie, keď sa termín blíži.'],
                    ['chart', 'Stav plnenia', 'Vidíte, kto kurz dokončil a komu ešte chýba.'],
                    ['badge', 'Doklad o absolvovaní', 'Certifikát má jedinečný kód a jeho platnosť sa dá verejne overiť.'],
                    ['document', 'Merateľný posun', 'Vstupný a výstupný test ukáže, čo sa ľudia naučili.'],
                ],
                'steps' => [
                    ['Určíte povinné kurzy', 'A termín, do ktorého ich treba splniť.'],
                    ['Priebežne sledujete', 'Bez obvolávania oddelení.'],
                    ['Doložíte výsledok', 'Prehľadom a certifikátmi pri audite či kontrole.'],
                ],
                'faq' => [
                    ['Dá sa overiť pravosť certifikátu?', 'Áno, cez QR kód alebo kód certifikátu na našej stránke.'],
                    ['Ako často školenie opakovať?', 'Bežné je raz ročne a pri nástupe nového zamestnanca. Presné pravidlá si určuje firma.'],
                    ['Splní to za nás zákonné povinnosti?', 'Školenie je ich súčasťou, no rozsah povinností závisí od firmy. Poraďte sa so zodpovednou osobou.'],
                ],
            ],
        ];
    }
}
