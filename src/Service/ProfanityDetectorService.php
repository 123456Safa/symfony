<?php

namespace App\Service;

use ConsoleTVs\Profanity\Builder;

class ProfanityDetectorService
{
    private array $customBadWords = [
        'stupid',
        'idiot',
        'hate'
    ];

    public function containsProfanity(string $text): bool
    {
        $textLower = strtolower($text);

        // 1. Vérification custom list
        foreach ($this->customBadWords as $word) {
            if (str_contains($textLower, strtolower($word))) {
                return true;
            }
        }

        // 2. Vérification library (safe way)
        $badWords = Builder::blocker($text)->badWords();

        return !empty($badWords);
    }

    public function getProfaneWords(string $text): array
    {
        $textLower = strtolower($text);

        $found = [];

        // custom words
        foreach ($this->customBadWords as $word) {
            if (str_contains($textLower, $word)) {
                $found[] = $word;
            }
        }

        // library words
        $found = array_merge($found, Builder::blocker($text)->badWords());

        return array_unique($found);
    }
}