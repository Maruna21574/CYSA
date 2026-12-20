<?php

namespace App\Support;

/**
 * Longer texts of the public topic pages, keyed by the topic slug (see SiteContent::slug).
 */
class TopicGuides
{
    /**
     * @return array{example: array{from: string, title: string, text: string}, signs: list<array{string, string}>, actions: list<array{string, string}>, faq: list<array{string, string}>}
     */
    public static function for(string $slug): array
    {
        return self::all()[$slug];
    }

    /**
     * @return array<string, array{example: array{from: string, title: string, text: string}, signs: list<array{string, string}>, actions: list<array{string, string}>, faq: list<array{string, string}>}>
     */
    private static function all(): array
    {
        return [
            'hesla-a-autentifikacia' => [
                'example' => ['from' => 'Prihlásenie do firemnej pošty', 'title' => 'Potvrďte prihlásenie', 'text' => 'O druhej v noci vám v mobile vyskočí výzva na potvrdenie prihlásenia. Príde znova, potom ešte päťkrát. Útočník už pozná vaše heslo a čaká, kým ho zo zvyku alebo od únavy schválite.'],
                'signs' => [
                    ['Výzva, ktorú ste nevyvolali', 'Ak sa práve neprihlasujete, žiadosť o potvrdenie posiela niekto iný.'],
                    ['Rovnaké heslo na viacerých miestach', 'Únik z jedného webu tak otvorí aj firemný účet.'],
                    ['Niekto pýta heslo alebo kód', 'IT podpora vaše heslo ani overovací kód nepotrebuje.'],
                    ['Krátke a predvídateľné heslo', 'Meno, rok či názov firmy s výkričníkom sa uhádnu rýchlo.'],
                ],
                'actions' => [
                    ['Výzvu zamietnite', 'Neschvaľujte nič, čo ste sami nespustili.'],
                    ['Zmeňte heslo', 'Na novú, dlhú a jedinečnú frázu, a to všade, kde ste staré použili.'],
                    ['Informujte IT', 'Môžu odhlásiť cudzie zariadenia a skontrolovať prístupy.'],
                    ['Zaveďte správcu hesiel', 'Zapamätáte si jedno silné heslo, ostatné vytvorí a uloží on.'],
                ],
                'faq' => [
                    ['Ako dlhé má byť heslo?', 'Čím dlhšie, tým lepšie. Dobrým základom je aspoň 14 znakov, napríklad veta zo štyroch nesúvisiacich slov.'],
                    ['Treba heslo pravidelne meniť?', 'Vynútené časté zmeny vedú k slabším heslám. Heslo zmeňte hneď, keď máte podozrenie na únik.'],
                    ['Stačí overenie cez SMS?', 'Je oveľa lepšie ako žiadne. Aplikácia na overovanie alebo bezpečnostný kľúč sú však odolnejšie.'],
                ],
            ],
            'phishing' => [
                'example' => ['from' => 'Kuriérska služba <doruceni@zasielka-info.example>', 'title' => 'Zásielku sme nedoručili', 'text' => 'Vaša zásielka čaká na doplatok 1,99 €. Ak ho do 24 hodín neuhradíte, vrátime ju odosielateľovi. Kliknite a zadajte údaje karty.'],
                'signs' => [
                    ['Cudzia doména', 'Adresa odosielateľa vyzerá podobne, ale nepatrí firme, za ktorú sa vydáva.'],
                    ['Časový nátlak', 'Hrozba a krátky termín vás majú donútiť konať bez rozmýšľania.'],
                    ['Odkaz vedie inam', 'Po prejdení myšou vidno inú adresu, než sľubuje text.'],
                    ['Žiada údaje alebo peniaze', 'Heslo, číslo karty či platbu cez odkaz v správe berte vždy ako varovanie.'],
                ],
                'actions' => [
                    ['Neklikajte', 'Neotvárajte odkaz ani prílohu a na správu neodpisujte.'],
                    ['Overte inou cestou', 'Otvorte si stránku sami alebo zavolajte na známe číslo.'],
                    ['Nahláste správu', 'Kolegom mohla prísť rovnaká. IT ju môže zablokovať.'],
                    ['Ak ste údaje zadali, konajte hneď', 'Zmeňte heslo, pri karte volajte banku a informujte IT.'],
                ],
                'faq' => [
                    ['Chodí phishing len e-mailom?', 'Nie. Chodí aj SMS správami, cez četovacie aplikácie, sociálne siete, telefonáty a QR kódy.'],
                    ['Znamená zámok v adresnom riadku, že je stránka bezpečná?', 'Nie. Zámok hovorí len o šifrovanom spojení. Šifrovanú stránku môže mať aj podvodník.'],
                    ['Čo ak som iba klikol, ale nič nevyplnil?', 'Zatvorte stránku, nič nesťahujte a udalosť nahláste, aby IT mohlo zariadenie skontrolovať.'],
                ],
            ],
            'socialne-inzinierstvo' => [
                'example' => ['from' => 'Telefonát „z IT oddelenia“', 'title' => 'Potrebujem váš overovací kód', 'text' => '„Dobrý deň, riešime výpadok a váš účet je postihnutý. Prišiel vám kód, nadiktujte mi ho, inak do hodiny prídete o prístup k pošte.“'],
                'signs' => [
                    ['Autorita', 'Volajúci sa odvoláva na riaditeľa, IT, políciu alebo banku.'],
                    ['Naliehavosť', 'Nemáte dostať čas na premyslenie ani na overenie.'],
                    ['Tajnosť', 'Žiadosť, aby ste to nikomu nehovorili, je vážny varovný znak.'],
                    ['Obchádzanie pravidiel', 'Chce sa po vás výnimka z bežného postupu.'],
                ],
                'actions' => [
                    ['Zastavte sa', 'Skutočná firemná požiadavka znesie pár minút na overenie.'],
                    ['Zavolajte späť', 'Na číslo z firemného adresára, nie na to, ktoré vám nadiktovali.'],
                    ['Slušne odmietnite', 'Heslá a kódy sa nediktujú nikomu.'],
                    ['Nahláste pokus', 'Útočník často skúša viacerých ľudí za sebou.'],
                ],
                'faq' => [
                    ['Prečo na to naletia aj skúsení ľudia?', 'Útok nemieri na vedomosti, ale na emócie: strach, ochotu pomôcť a rešpekt pred nadriadeným.'],
                    ['Dá sa hlas napodobniť?', 'Áno, hlas sa dá umelo vytvoriť. Pri nezvyčajnej žiadosti o peniaze preto vždy overujte druhým kanálom.'],
                    ['Ako sa chrániť pred podvodom s faktúrou?', 'Zmenu čísla účtu dodávateľa vždy overte telefonicky na známom kontakte a platbu nech schvália dvaja ľudia.'],
                ],
            ],
            'socialne-siete' => [
                'example' => ['from' => 'Správa na profesijnej sieti', 'title' => 'Ponuka spolupráce', 'text' => 'Neznámy „náborár“ si prezrel váš profil, pozná vašu pozíciu aj kolegov a posiela dokument s ponukou. Na jeho otvorenie sa treba prihlásiť firemným účtom.'],
                'signs' => [
                    ['Nový alebo prázdny profil', 'Málo kontaktov, žiadna história a príliš dokonalá fotka.'],
                    ['Rýchly presun inam', 'Chce pokračovať cez súkromný e-mail alebo inú aplikáciu.'],
                    ['Súbory a odkazy hneď na začiatku', 'Skôr než sa čokoľvek vysvetlí.'],
                    ['Otázky na firmu', 'Aké systémy používate, kto schvaľuje platby, kto je na dovolenke.'],
                ],
                'actions' => [
                    ['Skontrolujte, čo zverejňujete', 'Fotky pracoviska, vstupné karty a obrazovky na internet nepatria.'],
                    ['Nastavte súkromie', 'Obmedzte, kto vidí kontakty, príspevky a osobné údaje.'],
                    ['Overte si človeka', 'Cez oficiálnu stránku firmy, ktorú zastupuje.'],
                    ['Nahláste falošný profil', 'Prevádzkovateľovi siete aj svojej firme.'],
                ],
                'faq' => [
                    ['Môžem o práci písať?', 'Riaďte sa pravidlami firmy. Interné informácie, klientov a rozpracované projekty nezverejňujte.'],
                    ['Čo ak niekto založí profil na moje meno?', 'Nahláste ho prevádzkovateľovi siete, upozornite kontakty a uschovajte snímky obrazovky.'],
                    ['Sú súkromné skupiny naozaj súkromné?', 'Nespoliehajte sa na to. Každý člen môže obsah odfotiť a poslať ďalej.'],
                ],
            ],
            'osobne-udaje-a-gdpr' => [
                'example' => ['from' => 'Bežný pracovný deň', 'title' => 'E-mail nesprávnemu príjemcovi', 'text' => 'Posielate tabuľku so zákazníkmi a automatické doplnenie vyberie iné meno. Súbor s menami, adresami a telefónmi práve odišiel mimo firmy.'],
                'signs' => [
                    ['Hromadný e-mail s viditeľnými adresami', 'Príjemcovia vidia jeden druhého. Patrí to do skrytej kópie.'],
                    ['Údaje na súkromnom úložisku', 'Firma nad nimi stráca kontrolu.'],
                    ['Dokumenty voľne na stole', 'Vidí ich každý, kto prejde okolo.'],
                    ['Zbieranie údajov „pre istotu“', 'Spracúvať sa má len to, čo je naozaj potrebné.'],
                ],
                'actions' => [
                    ['Ohláste to ihneď', 'Firma má na oznámenie závažného porušenia úradu spravidla 72 hodín.'],
                    ['Požiadajte o zmazanie', 'Nesprávneho príjemcu poproste o vymazanie a potvrdenie.'],
                    ['Zapíšte, čo sa stalo', 'Kedy, aké údaje, koľko ľudí a kto ich dostal.'],
                    ['Neskrývajte chybu', 'Včasné ohlásenie zmenšuje škodu pre dotknutých ľudí aj firmu.'],
                ],
                'faq' => [
                    ['Čo je osobný údaj?', 'Každá informácia o človeku, podľa ktorej ho možno určiť: meno, e-mail, telefón, fotka aj identifikátor zariadenia.'],
                    ['Týka sa GDPR aj malých firiem?', 'Áno. Platí pre každého, kto spracúva osobné údaje zamestnancov alebo zákazníkov.'],
                    ['Komu mám únik nahlásiť?', 'V prvom rade zodpovednej osobe alebo vedeniu. Tí rozhodnú o oznámení Úradu na ochranu osobných údajov.'],
                ],
            ],
            'malver-a-podvodne-aplikacie' => [
                'example' => ['from' => 'Účtáreň <faktury@dodavatel-sk.example>', 'title' => 'Faktúra po splatnosti', 'text' => 'V prílohe je dokument. Po otvorení vyzve: „Pre zobrazenie obsahu povoľte úpravy a makrá.“ Po povolení sa na pozadí spustí program, ktorý začne šifrovať súbory.'],
                'signs' => [
                    ['Príloha chce povoliť makrá', 'Bežná faktúra to nepotrebuje.'],
                    ['Dvojitá prípona', 'Súbor ako faktura.pdf.exe je program, nie dokument.'],
                    ['Program z neznámej stránky', 'Bezplatné „vylepšenia“ často prinesú aj škodlivý kód.'],
                    ['Zariadenie sa správa nezvyčajne', 'Spomalenie, vyskakovacie okná alebo premenované súbory.'],
                ],
                'actions' => [
                    ['Odpojte zariadenie od siete', 'Vypnite Wi-Fi a vytiahnite kábel, aby sa nákaza nešírila.'],
                    ['Zavolajte IT', 'Povedzte, čo ste otvorili a kedy.'],
                    ['Nič sami nemažte', 'Stopy pomôžu zistiť rozsah útoku.'],
                    ['Výkupné neplaťte na vlastnú päsť', 'Platba nezaručí vrátenie údajov. Rozhodnutie patrí vedeniu a odborníkom.'],
                ],
                'faq' => [
                    ['Ochráni nás antivírus?', 'Pomáha, ale nezachytí všetko. Potrebné sú aj aktualizácie, zálohy a pozorní ľudia.'],
                    ['Prečo sú dôležité zálohy?', 'Po útoku ransomvéru umožnia obnoviť údaje. Aspoň jedna kópia má byť oddelená od siete.'],
                    ['Môžem si do pracovného počítača inštalovať programy?', 'Len tie, ktoré firma schválila. Ak niečo potrebujete, požiadajte IT.'],
                ],
            ],
            'bezpecnost-zariadeni' => [
                'example' => ['from' => 'Cesta vlakom', 'title' => 'Notebook a verejná Wi-Fi', 'text' => 'Pripojíte sa na sieť s názvom „Train_Free_WiFi“, otvoríte firemné dokumenty a na chvíľu odídete. Obrazovka ostane odomknutá a sieť mohol vytvoriť ktokoľvek vo vozni.'],
                'signs' => [
                    ['Sieť bez hesla s lákavým názvom', 'Falošný prístupový bod sa ťažko odlišuje od skutočného.'],
                    ['Odkladané aktualizácie', 'Známe chyby ostávajú otvorené.'],
                    ['Neuzamknutá obrazovka', 'Stačí minúta na odfotenie alebo skopírovanie údajov.'],
                    ['Cudzie USB zariadenie', 'Nájdený kľúč nikdy nezapájajte.'],
                ],
                'actions' => [
                    ['Zamykajte obrazovku', 'Aj pri krátkom odchode od stola.'],
                    ['Použite VPN alebo mobilný hotspot', 'Na cestách sú bezpečnejšie ako verejná sieť.'],
                    ['Aktualizujte a zálohujte', 'Najlepšie automaticky.'],
                    ['Stratu hláste okamžite', 'IT môže zariadenie na diaľku zablokovať alebo vymazať.'],
                ],
                'faq' => [
                    ['Môžem pracovať zo súkromného počítača?', 'Len ak to firma dovoľuje a zariadenie spĺňa jej pravidlá: aktualizácie, heslo a šifrovanie.'],
                    ['Je šifrovanie disku potrebné?', 'Áno. Pri strate alebo krádeži sa bez neho údaje dajú prečítať aj bez hesla do systému.'],
                    ['Je nabíjanie z verejného USB bezpečné?', 'Istejšie je použiť vlastnú nabíjačku v zásuvke.'],
                ],
            ],
            'kybersikana' => [
                'example' => ['from' => 'Skupinový čet tímu', 'title' => '„Veď je to len žart“', 'text' => 'Kolega opakovane posiela upravené fotky jedného človeka z tímu, ostatní pridávajú smajlíky. Ten, koho sa to týka, mlčí a prestáva sa zapájať.'],
                'signs' => [
                    ['Opakovanie', 'Nejde o jednu nešikovnú poznámku, ale o sústavné útoky.'],
                    ['Publikum', 'Zosmiešňovanie pred ostatnými znásobuje ublíženie.'],
                    ['Správy mimo pracovného času', 'Obťažovanie pokračuje aj doma.'],
                    ['Kolega sa sťahuje', 'Mlčanie, vyhýbanie sa kolektívu alebo zmena správania.'],
                ],
                'actions' => [
                    ['Uschovajte dôkazy', 'Snímky obrazovky s dátumom a menom odosielateľa.'],
                    ['Nereagujte v afekte', 'Odveta situáciu zvyčajne vyhrotí.'],
                    ['Ozvite sa', 'Nadriadenému, personálnemu oddeleniu alebo dôverníkovi. Aj ako svedok.'],
                    ['Pri vyhrážkach volajte políciu', 'Na čísle 158, pri ohrození života na 112.'],
                ],
                'faq' => [
                    ['Patrí kyberšikana do firemného školenia?', 'Áno. Pracovné čety a e-maily sú súčasťou pracoviska a zamestnávateľ sa má takýmito podnetmi zaoberať.'],
                    ['Čo môžem urobiť ako svedok?', 'Nepridávajte sa, podporte dotknutého súkromne a vec nahláste.'],
                    ['Dá sa obsah odstrániť?', 'Požiadajte autora alebo správcu skupiny, na sociálnych sieťach použite nahlásenie. Najprv si uschovajte dôkaz.'],
                ],
            ],
        ];
    }
}
