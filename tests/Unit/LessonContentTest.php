<?php

namespace Tests\Unit;

use App\Support\LessonContent;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;

class LessonContentTest extends TestCase
{
    public function test_headings_cards_and_callouts_become_separate_blocks(): void
    {
        $html = Str::markdown("Úvod.\n\n## Urobte\n\n- Zamknite počítač.\n\n## Mýtus alebo fakt\n\n- **Mýtus:** Stačí antivírus.\\\n  Nestačí.\n- **Fakt:** Zálohy pomáhajú.\\\n  Áno.\n\n> Overte si to.");

        $sections = (new LessonContent)->sections($html);

        $this->assertSame(['intro', 'do', 'myths', 'remember'], array_column($sections, 'type'));
        $this->assertSame([false, true], array_column($sections[2]['cards'], 'fact'));
        $this->assertSame('Stačí antivírus.', $sections[2]['cards'][0]['statement']);
        $this->assertSame('Nestačí.', $sections[2]['cards'][0]['explanation']);
        $this->assertStringContainsString('Overte si to.', $sections[3]['html']);
    }

    public function test_text_written_by_a_trainer_is_kept_whole(): void
    {
        $sections = (new LessonContent)->sections('<div>Text bez nadpisov</div><h2>Mýtus alebo fakt</h2><p>Voľný text.</p>');

        $this->assertSame(['intro', 'text'], array_column($sections, 'type'));
        $this->assertStringContainsString('Voľný text.', $sections[1]['html']);
    }
}
