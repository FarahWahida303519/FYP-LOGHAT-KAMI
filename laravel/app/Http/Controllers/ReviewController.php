<?php

namespace App\Http\Controllers;

use App\Models\DialectEntry;
use App\Models\VerificationRecord;
use App\Models\VerifiedCorpus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index(EntryController $presenter)
    {
        return DialectEntry::with(['district.area', 'recordings', 'screening', 'reviews'])->orderByDesc('submitted_at')->get()->map(fn ($e) => $presenter->present($e, true));
    }

    public function store(Request $r, DialectEntry $entry)
    {
        $data = $r->validate(['decision' => 'required|in:approved,rejected', 'reason' => 'required|string|max:1500',
            'word' => 'required|string|max:80', 'contextual_meaning' => 'required|string|max:1000', 'example_sentence' => 'required|string|max:1000',
            'word_category' => 'nullable|string|max:255', 'expected_review_id' => 'required|integer|min:0',
            'expert_label' => 'prohibited', 'expert_id' => 'prohibited', 'corpus_id' => 'prohibited', 'verification_status' => 'prohibited']);
        DB::transaction(function () use ($r, $entry, $data) {
            $locked = DialectEntry::whereKey($entry->entry_id)->lockForUpdate()->firstOrFail();
            $latest = (int) $locked->reviews()->max('verification_id');
            abort_if($latest !== (int) $data['expected_review_id'], 409, __('Another review was saved. Reload before making a decision.'));
            $fields = ['word', 'contextual_meaning', 'example_sentence', 'word_category'];
            $before = $locked->only($fields);
            $locked->fill(collect($data)->only($fields)->all());
            $corpus = VerifiedCorpus::whereKey(1)->lockForUpdate()->firstOrFail();
            $locked->verification_status = $data['decision'];
            $locked->corpus_id = $data['decision'] === 'approved' ? $corpus->corpus_id : null;
            $locked->save();
            VerificationRecord::create(['expert_id' => $r->user()->expert->expert_id, 'entry_id' => $locked->entry_id,
                'reviewed_at' => now(), 'decision' => $data['decision'], 'expert_label' => null,
                'correction_notes' => json_encode(['reason' => $data['reason'], 'before' => $before, 'after' => $locked->only($fields)], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
            $corpus->update(['last_updated' => now()]);
        });

        return response()->json(['message' => 'Review saved.']);
    }
}
