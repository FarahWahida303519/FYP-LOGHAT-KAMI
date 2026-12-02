<?php

namespace App\Services;

use App\Models\AIScreeningResult;
use App\Models\DialectEntry;

class TextScreeningService
{
    // Deliberately transparent rule checks. Replace this service when an evaluated AI model is configured.
    public function screen(DialectEntry $entry): void
    {
        $flags = ['Rule-based preliminary checks only. No AI model is connected.'];
        if (DialectEntry::where('word', $entry->word)->where('entry_id', '!=', $entry->entry_id)->exists()) {
            // Do not reveal another user's word, meaning, status or identifier.
            $flags[] = 'A potentially related entry exists. An expert should assess genuine variation.';
        }
        if (! str_contains(mb_strtolower($entry->example_sentence), mb_strtolower($entry->word))) {
            $flags[] = 'Check the relationship between the word and example sentence.';
        }
        AIScreeningResult::updateOrCreate(['entry_id' => $entry->entry_id], [
            'screened_at' => now(), 'spelling_flags' => 'Not assessed: no linguistic AI model connected.',
            'completeness_flags' => 'Required text and district fields supplied. Audio pronunciation is reviewed by experts.',
            'language_use_flags' => implode("\n", $flags), 'meaning_suggestion' => null, 'example_sentence_suggestion' => null,
        ]);
    }
}
