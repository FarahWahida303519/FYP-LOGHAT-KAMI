<?php

namespace App\Http\Controllers;

use App\Models\AudioRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AudioController extends Controller
{
    public function show(Request $r, AudioRecording $audio)
    {
        $entry = $audio->entry;
        $public = $entry->verification_status === 'approved' && $entry->corpus_id !== null;
        $private = $r->user() && ($entry->user_id === $r->user()->user_id || $r->user()->isExpert());
        abort_unless($public || $private, 404);
        abort_unless(Storage::disk('local')->exists($audio->file_path), 404);

        return response()->file(Storage::disk('local')->path($audio->file_path), ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }
}
