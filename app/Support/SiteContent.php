<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Texts of the public website that more than one page shows.
 */
class SiteContent
{
    public static function slug(string $topicTitle): string
    {
        return Str::slug($topicTitle);
    }

    /** Course topics: icon, title, short description. */
    public static function topics(): array
    {
        return [
            ['lock', 'Heslá a autentifikácia', 'Ako vytvoriť silné heslo, prečo používať správcu hesiel a dvojfaktorové overenie.'],
            ['alert', 'Phishing', 'Rozpoznanie podvodných e-mailov, SMS a falošných stránok, ktoré lákajú heslá a peniaze.'],
            ['users', 'Sociálne inžinierstvo', 'Triky útočníkov, ktorí zneužívajú dôveru, strach alebo ochotu pomôcť.'],
            ['squares', 'Sociálne siete', 'Súkromie profilu, bezpečné zdieľanie a čo nezverejňovať o sebe ani o druhých.'],
            ['document', 'Osobné údaje a GDPR', 'Čo sú osobné údaje, aké práva máme a ako s údajmi zaobchádzať.'],
            ['shield', 'Malvér a podvodné aplikácie', 'Vírusy, ransomvér a falošné aplikácie – ako sa im vyhnúť.'],
            ['adjustments', 'Bezpečnosť zariadení', 'Aktualizácie, zálohy, verejné Wi-Fi a zabezpečenie mobilu či počítača.'],
            ['bell', 'Kyberšikana', 'Ako ju rozpoznať, ako sa brániť a kde hľadať pomoc.'],
        ];
    }

    /** For each topic, in the order of topics(): what it is, situations at work, what the employee learns. */
    public static function details(): array
    {
        return [
            [
                'Heslo je najčastejší kľúč k firemným systémom. Slabé alebo opakované heslo umožní útočníkovi prihlásiť sa bez toho, aby čokoľvek prelomil.',
                ['Rovnaké heslo do e-mailu aj do súkromného e-shopu, z ktorého unikli údaje.', 'Heslo na papieriku pri monitore alebo v zdieľanej tabuľke.', 'Nečakaná výzva na potvrdenie prihlásenia v mobile.'],
                ['Vytvoriť dlhé a jedinečné heslo.', 'Používať správcu hesiel.', 'Zapnúť viacfaktorové overenie a neschvaľovať cudzie výzvy.'],
            ],
            [
                'Phishing je podvodná správa, ktorá sa tvári dôveryhodne a chce, aby ste klikli, zadali údaje, otvorili prílohu alebo zaplatili.',
                ['E-mail „od banky“ o zablokovanom účte.', 'Faktúra s prílohou, ktorú nikto neobjednal.', 'SMS o doplatku za zásielku.'],
                ['Skontrolovať doménu odosielateľa a skutočnú adresu odkazu.', 'Rozpoznať nátlak a nezvyčajné požiadavky.', 'Podozrivú správu nahlásiť, nie iba zmazať.'],
            ],
            [
                'Sociálne inžinierstvo je manipulácia ľudí. Útočník nehľadá chybu v počítači, ale využije dôveru, strach, autoritu alebo ochotu pomôcť.',
                ['Telefonát „z IT“, ktorý žiada heslo alebo vzdialený prístup.', 'Správa „od riaditeľa“ so žiadosťou o súrnu platbu.', 'Neznámy človek, ktorý sa nechá pustiť do kancelárie.'],
                ['Overiť si totožnosť iným, známym kanálom.', 'Pokojne odmietnuť žiadosť, ktorá obchádza pravidlá.', 'Vedieť, komu pokus o manipuláciu oznámiť.'],
            ],
            [
                'To, čo o sebe a o firme zverejníme, pomáha útočníkovi pripraviť presvedčivý podvod na mieru.',
                ['Fotka z kancelárie, na ktorej vidno obrazovku alebo vstupnú kartu.', 'Verejný zoznam kolegov a ich pracovných pozícií.', 'Falošný profil, ktorý sa vydáva za kolegu alebo náborára.'],
                ['Nastaviť si súkromie profilov.', 'Rozlíšiť, čo o práci nepatrí na internet.', 'Rozpoznať falošný profil a nahlásiť ho.'],
            ],
            [
                'Zamestnanci denne pracujú s údajmi zákazníkov a kolegov. GDPR určuje, ako s nimi zaobchádzať, a chyba môže firmu stáť peniaze aj dôveru.',
                ['E-mail so zoznamom klientov odoslaný nesprávnemu príjemcovi.', 'Dokumenty s osobnými údajmi voľne na stole alebo v tlačiarni.', 'Stratený notebook či USB kľúč.'],
                ['Poznať, čo je osobný údaj.', 'Spracúvať len to, čo je na prácu potrebné.', 'Únik údajov bezodkladne ohlásiť zodpovednej osobe.'],
            ],
            [
                'Malvér je škodlivý program. Ransomvér dokáže zašifrovať firemné súbory a zastaviť prevádzku.',
                ['Príloha, ktorá žiada povoliť makrá.', 'Bezplatný program stiahnutý z neznámej stránky.', 'Vyskakovacie okno o „zavírenom počítači“.'],
                ['Inštalovať len schválený softvér.', 'Rozpoznať nebezpečnú prílohu.', 'Pri podozrení odpojiť zariadenie od siete a volať IT.'],
            ],
            [
                'Notebook a telefón sú vstupom do firmy aj mimo kancelárie. Treba ich chrániť doma, na cestách aj na verejnej sieti.',
                ['Práca cez verejnú Wi-Fi v kaviarni alebo vo vlaku.', 'Odkladané aktualizácie.', 'Neuzamknutá obrazovka počas prestávky.'],
                ['Aktualizovať a zálohovať.', 'Zamykať obrazovku a šifrovať zariadenie.', 'Bezpečne sa pripájať mimo firmy.'],
            ],
            [
                'Obťažovanie, urážky a zastrašovanie cez internet sa týkajú aj pracovných kolektívov a poškodzujú ľudí aj atmosféru vo firme.',
                ['Zosmiešňujúce správy o kolegovi v skupinovom chate.', 'Výhražné alebo urážlivé e-maily.', 'Zverejnenie fotky bez súhlasu.'],
                ['Rozpoznať, kde končí žart a začína obťažovanie.', 'Uchovať dôkazy a nereagovať v afekte.', 'Vedieť, na koho sa vo firme obrátiť.'],
            ],
        ];
    }

    /** Who the platform is for: icon, audience, title, bullet points. */
    public static function services(): array
    {
        return [
            ['building', 'Pre firmy', 'Správa organizácie', ['Oddelenia a zamestnanci na jednom mieste', 'Import zamestnancov z CSV', 'Prehľad výsledkov celej firmy', 'Bezpečné a v súlade s GDPR']],
            ['book', 'Pre školiteľov', 'Kurzy a testy', ['Kurzy, kapitoly a materiály', 'Testy so 6 typmi otázok', 'AI návrhy otázok z materiálov', 'Analytika a export výsledkov']],
            ['trophy', 'Pre zamestnancov', 'Učenie hrou', ['Kurzy krok za krokom', 'Okamžité vyhodnotenie testov', 'Body, levely a odznaky', 'Certifikát s overením cez QR']],
            ['users', 'Pre vedenie', 'Doklad o školení', ['Povinné základy: phishing, heslá, GDPR', 'Termíny a pripomienky', 'Prehľad, kto má kurz splnený', 'Certifikát ako doklad o absolvovaní']],
        ];
    }

    /** Features listed under "how it works". */
    public static function features(): array
    {
        return [
            'Vstupný a výstupný test na meranie pokroku', 'Automatické vyhodnotenie všetkých typov otázok', 'Certifikáty v PDF s QR overením',
            'Náhodné poradie otázok a časový limit', 'Notifikácie o nových testoch a termínoch', 'Analytika úspešnosti podľa tém',
            'Pozvánky pre zamestnancov e-mailom', 'Oznámenia pre celé oddelenie alebo tím', 'Audit a ochrana osobných údajov',
        ];
    }

    /** The four steps: title and text. */
    public static function steps(): array
    {
        return [
            ['Organizácia sa zaregistruje', 'Administrátor firmy dostane prístup a pridá školiteľov, zamestnancov a oddelenia.'],
            ['Pripraví sa kurz', 'Použijete hotový kurz alebo si vytvoríte vlastný – s materiálmi a testami.'],
            ['Účastníci sa učia', 'Zamestnanci prechádzajú kapitoly, riešia testy a hneď vidia výsledok aj vysvetlenie.'],
            ['Vidíte pokrok', 'Vstupný a výstupný test ukáže, čo sa ľudia naozaj naučili, a prehľad, kto má povinný kurz splnený.'],
        ];
    }
}
