<?php

namespace App\Http\Controllers;

use App\Models\AudioRecording;
use App\Models\DialectArea;
use App\Models\DialectEntry;
use App\Services\TextScreeningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EntryController extends Controller
{
    public function geography()
    {
        return DialectArea::with(['districts' => fn ($q) => $q->orderBy('district_name')])->orderBy('area_id')->get();
    }

    public function corpus(Request $r)
    {
        $data = $r->validate(['q' => 'nullable|string|max:255', 'district_id' => 'nullable|integer', 'page' => 'nullable|integer|min:1', 'sort' => 'nullable|in:az,new']);
        $q = DialectEntry::where('verification_status', 'approved')->whereNotNull('corpus_id')->with(['district.area', 'recordings']);
        if ($r->filled('q')) {
            $q->where(function ($query) use ($data) {
                foreach (['word', 'contextual_meaning', 'example_sentence'] as $field) {
                    $query->orWhere($field, 'like', '%'.$data['q'].'%');
                }
            });
        }
        if ($r->filled('district_id')) {
            $q->where('district_id', $data['district_id']);
        }
        $q->orderBy(($data['sort'] ?? 'az') === 'new' ? 'submitted_at' : 'word', ($data['sort'] ?? 'az') === 'new' ? 'desc' : 'asc')->orderBy('entry_id');
        $p = $q->paginate(8);

        return response()->json(['data' => collect($p->items())->map(fn ($e) => $this->present($e)), 'total' => $p->total(), 'current_page' => $p->currentPage(), 'last_page' => $p->lastPage()]);
    }

    public function mine(Request $r)
    {
        return DialectEntry::where('user_id', $r->user()->user_id)->with(['district.area', 'recordings', 'screening', 'reviews'])->orderByDesc('submitted_at')->get()->map(fn ($e) => $this->present($e, true));
    }

    public function show(Request $r, DialectEntry $entry)
    {
        $public = $entry->verification_status === 'approved' && $entry->corpus_id !== null;
        $private = $r->user() && ($entry->user_id === $r->user()->user_id || $r->user()->isExpert());
        abort_unless($public || $private, 404);
        $entry->load(['district.area', 'recordings']);
        if ($private) {
            $entry->load(['screening', 'reviews']);
        }

        return response()->json($this->present($entry, (bool) $private));
    }

    public function store(Request $r, TextScreeningService $screening)
    {
        $data = $r->validate([
            'area_id' => 'required|integer|exists:DIALECT_AREA,area_id',
            'district_id' => ['required', 'integer', Rule::exists('DISTRICT', 'district_id')->where('area_id', $r->input('area_id'))],
            'word' => 'required|string|max:80', 'contextual_meaning' => 'required|string|max:1000', 'example_sentence' => 'required|string|max:1000',
            'word_category' => 'nullable|string|max:255', 'word_audio' => 'nullable|file|max:5120|mimetypes:audio/mpeg,audio/wav,audio/x-wav,audio/ogg,application/ogg,audio/mp4,audio/x-m4a,audio/webm,video/webm',
            'sentence_audio' => 'nullable|file|max:5120|mimetypes:audio/mpeg,audio/wav,audio/x-wav,audio/ogg,application/ogg,audio/mp4,audio/x-m4a,audio/webm,video/webm',
            'user_id' => 'prohibited', 'verification_status' => 'prohibited', 'corpus_id' => 'prohibited',
        ]);
        $paths = [];
        try {
            $entry = DB::transaction(function () use ($r, $data, $screening, &$paths) {
                $entry = DialectEntry::create(['user_id' => $r->user()->user_id, 'district_id' => $data['district_id'], 'word' => $data['word'],
                    'contextual_meaning' => $data['contextual_meaning'], 'example_sentence' => $data['example_sentence'],
                    'word_category' => $data['word_category'] ?? null, 'verification_status' => 'pending', 'submitted_at' => now()]);
                foreach (['word_audio' => 'WORD', 'sentence_audio' => 'EXAMPLE_SENTENCE'] as $field => $type) {
                    if ($r->hasFile($field)) {
                        $path = $r->file($field)->store('recordings', 'local');
                        if (! $path) {
                            throw new \RuntimeException('Audio storage failed.');
                        }
                        $paths[] = $path;
                        AudioRecording::create(['entry_id' => $entry->entry_id, 'audio_type' => $type, 'file_path' => $path, 'duration' => null, 'uploaded_at' => now()]);
                    }
                }
                $screening->screen($entry);

                return $entry;
            });
        } catch (\Throwable $e) {
            foreach ($paths as $path) {
                Storage::disk('local')->delete($path);
            } throw $e;
        }

        return response()->json(['entry_id' => $entry->entry_id], 201);
    }

    public function present(DialectEntry $entry, bool $private = false): array
    {
        $data = $entry->only(['entry_id', 'district_id', 'word', 'contextual_meaning', 'example_sentence', 'word_category', 'verification_status', 'submitted_at']);
        $data['district'] = $entry->district?->district_name;
        $data['area_id'] = $entry->district?->area_id;
        $data['area'] = $entry->district?->area?->area_name;
        $data['recordings'] = $entry->recordings->map(fn ($a) => ['audio_id' => $a->audio_id, 'audio_type' => $a->audio_type, 'url' => url('/api/audio/'.$a->audio_id)]);
        if ($private) {
            $data['screening'] = $entry->screening;
            $data['reviews'] = $entry->reviews->sortBy('verification_id')->values();
        }

        return $data;
    }
}
