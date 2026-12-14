<?php

namespace App\Support;

class Lang
{
    /**
     * Guess whether a text is Bangla or English from its letters:
     * "bn" when more than 30% of the letters are in the Bengali Unicode block.
     */
    public static function detect(?string $text): string
    {
        $text = (string) $text;
        $bangla = preg_match_all('/[\x{0980}-\x{09FF}]/u', $text);
        $letters = preg_match_all('/[\p{L}\p{M}]/u', $text);

        return $letters > 0 && $bangla / $letters > 0.3 ? 'bn' : 'en';
    }
}
