<?php

namespace App\Services\VideoAi;

class PromptModerationService
{
    /** Kembalikan kata terlarang yang ditemukan, atau null bila aman. */
    public function check(string $prompt): ?string
    {
        $lower = mb_strtolower($prompt);
        foreach (config('video-ai.blocked_words', []) as $word) {
            if (str_contains($lower, mb_strtolower($word))) {
                return $word;
            }
        }

        return null;
    }
}
