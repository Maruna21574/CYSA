<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Cuts already sanitized chapter HTML at its <h2> headings so the lesson page can lay the parts
 * out differently. A few headings have their own look; any other text is shown as a plain section.
 */
class LessonContent
{
    private const TYPES = [
        'Situácia z praxe' => 'story',
        'Urobte' => 'do',
        'Neurobte' => 'dont',
        'Mýtus alebo fakt' => 'myths',
        'Zamyslite sa' => 'think',
        'Zdroje a ďalšie čítanie' => 'sources',
    ];

    /**
     * @return list<array{type: string, title: ?string, anchor: ?string, html: string, cards: list<array{fact: bool, statement: string, explanation: string}>}>
     */
    public function sections(string $html): array
    {
        $parts = preg_split('~<h2>(.*?)</h2>~su', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];
        $sections = [];

        $this->push($sections, null, (string) array_shift($parts));

        foreach (array_chunk($parts, 2) as [$heading, $body]) {
            $this->push($sections, trim(html_entity_decode(strip_tags($heading), ENT_QUOTES | ENT_HTML5)), $body);
        }

        return $sections;
    }

    /**
     * Adds one section; a callout closing it becomes a block of its own.
     *
     * @param  list<array<string, mixed>>  $sections
     */
    private function push(array &$sections, ?string $title, string $body): void
    {
        $callout = null;

        if (preg_match('~<blockquote>((?:(?!<blockquote>).)*)</blockquote>\s*$~su', $body, $match)) {
            $callout = $match[1];
            $body = substr($body, 0, -strlen($match[0]));
        }

        if ($title !== null || trim($body) !== '') {
            $type = $title === null ? 'intro' : (self::TYPES[$title] ?? 'text');
            $cards = $type === 'myths' ? $this->cards($body) : [];

            $sections[] = [
                'type' => $type === 'myths' && $cards === [] ? 'text' : $type,
                'title' => $title,
                'anchor' => $title === null ? null : 'cast-'.(count($sections) + 1).'-'.Str::slug($title),
                'html' => trim($body),
                'cards' => $cards,
            ];
        }

        if ($callout !== null) {
            $sections[] = ['type' => 'remember', 'title' => null, 'anchor' => null, 'html' => trim($callout), 'cards' => []];
        }
    }

    /**
     * @return list<array{fact: bool, statement: string, explanation: string}>
     */
    private function cards(string $body): array
    {
        preg_match_all('~<li>\s*(?:<p>)?<strong>(Mýtus|Fakt):</strong>(.*?)<br\s*/?>(.*?)(?:</p>)?\s*</li>~su', $body, $matches, PREG_SET_ORDER);

        return array_map(fn (array $match): array => [
            'fact' => $match[1] === 'Fakt',
            'statement' => trim($match[2]),
            'explanation' => trim($match[3]),
        ], $matches);
    }
}
