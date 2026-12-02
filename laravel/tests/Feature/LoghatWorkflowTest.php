<?php

namespace Tests\Feature;

use App\Models\AudioRecording;
use App\Models\DialectEntry;
use App\Models\District;
use App\Models\LanguageExpert;
use App\Models\User;
use App\Models\VerificationRecord;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoghatWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function account(string $email = 'member@example.com', bool $expert = false): User
    {
        $u = User::create(['email' => $email, 'full_name' => 'Test member', 'speaker_id' => uniqid('SPK-'), 'password_hash' => Hash::make('Testpassword123'), 'role' => $expert ? 'expert' : 'contributor', 'date' => today()]);
        if ($expert) {
            LanguageExpert::create(['user_id' => $u->user_id, 'age' => 55, 'spoken_dialect_since_childhood' => true, 'eligibility_verified' => true]);
        }

        return $u;
    }

    private function contribution(): array
    {
        $district = District::where('district_name', 'Baling')->firstOrFail();

        return ['area_id' => $district->area_id, 'district_id' => $district->district_id, 'word' => 'hang', 'contextual_meaning' => 'Kamu', 'example_sentence' => 'Hang nak pi mana?'];
    }

    private function entry(User $user): DialectEntry
    {
        $data = $this->contribution();
        unset($data['area_id']);

        return DialectEntry::create($data + ['user_id' => $user->user_id, 'verification_status' => 'pending', 'submitted_at' => now()]);
    }

    private function decision(array $overrides = []): array
    {
        return $overrides + ['word' => 'hang', 'contextual_meaning' => 'Kamu', 'example_sentence' => 'Hang nak pi mana?', 'decision' => 'approved', 'reason' => 'Meaning and pronunciation reviewed.', 'expected_review_id' => 0];
    }

    public function test_nine_entities_and_supplied_district_grouping(): void
    {
        foreach (['USER_ACCOUNT', 'LANGUAGE_EXPERT', 'DIALECT_AREA', 'DISTRICT', 'DIALECT_ENTRY', 'AUDIO_RECORDING', 'AI_SCREENING_RESULT', 'VERIFICATION_RECORD', 'VERIFIED_CORPUS'] as $table) {
            $this->assertTrue(Schema::hasTable($table));
        }
        $this->assertDatabaseCount('DISTRICT', 7);
        $this->getJson('/api/geography')->assertOk()->assertJsonCount(2)->assertJsonCount(3, '0.districts')->assertJsonCount(4, '1.districts');
    }

    public function test_registration_hashes_password_and_cannot_assign_expert_role(): void
    {
        $data = ['full_name' => 'Farah', 'email' => 'Farah@example.com', 'password' => 'Securepassword123', 'password_confirmation' => 'Securepassword123'];
        $this->postJson('/api/register', $data + ['role' => 'expert'])->assertUnprocessable();
        $this->postJson('/api/register', $data)->assertCreated()->assertJsonPath('user.role', 'contributor')->assertJsonMissingPath('user.password_hash');
        $u = User::firstOrFail();
        $this->assertTrue(Hash::check($data['password'], $u->password_hash));
        $this->assertSame('farah@example.com', $u->email);
        $this->postJson('/api/logout')->assertOk();
        $this->postJson('/api/login', ['email' => 'farah@example.com', 'password' => $data['password']])->assertOk();
    }

    public function test_guests_cannot_submit_or_open_expert_pages(): void
    {
        $this->postJson('/api/entries', $this->contribution())->assertUnauthorized();
        $this->get('/expert.html')->assertRedirect('/account.html#login');
    }

    public function test_submission_belongs_to_session_user_and_must_match_area(): void
    {
        $u = $this->account();
        $data = $this->contribution();
        $wrong = District::where('district_name', 'Yan')->firstOrFail();
        $this->actingAs($u)->postJson('/api/entries', array_replace($data, ['district_id' => $wrong->district_id]))->assertUnprocessable();
        $this->postJson('/api/entries', $data + ['verification_status' => 'approved'])->assertUnprocessable();
        $this->postJson('/api/entries', $data)->assertCreated();
        $entry = DialectEntry::firstOrFail();
        $this->assertSame($u->user_id, $entry->user_id);
        $this->assertNull($entry->corpus_id);
        $this->assertDatabaseCount('AI_SCREENING_RESULT', 1);
        $this->getJson('/api/submissions')->assertOk()->assertJsonCount(1);
        $other = $this->account('other@example.com');
        $this->actingAs($other)->getJson('/api/submissions')->assertJsonCount(0);
        $this->getJson('/api/entries/'.$entry->entry_id)->assertNotFound();
    }

    public function test_only_eligible_experts_can_review_and_publication_is_atomic_with_history(): void
    {
        $owner = $this->account();
        $entry = $this->entry($owner);
        $this->actingAs($owner)->getJson('/api/expert/entries')->assertForbidden();
        $this->postJson('/api/expert/entries/'.$entry->entry_id.'/review', $this->decision())->assertForbidden();
        $expert = $this->account('expert@example.com', true);
        $this->actingAs($expert)->postJson('/api/expert/entries/'.$entry->entry_id.'/review', $this->decision(['contextual_meaning' => 'Kata ganti nama kedua: kamu.']))->assertOk();
        $entry->refresh();
        $this->assertSame('approved', $entry->verification_status);
        $this->assertSame(1, $entry->corpus_id);
        $record = VerificationRecord::firstOrFail();
        $notes = json_decode($record->correction_notes, true);
        $this->assertSame('Kamu', $notes['before']['contextual_meaning']);
        $this->assertSame($expert->expert->expert_id, $record->expert_id);
        $this->assertNull($record->expert_label);
        $this->postJson('/api/expert/entries/'.$entry->entry_id.'/review', $this->decision())->assertConflict();
        $this->postJson('/api/expert/entries/'.$entry->entry_id.'/review', $this->decision(['decision' => 'rejected', 'expected_review_id' => $record->verification_id]))->assertOk();
        $this->assertNull($entry->fresh()->corpus_id);
        $this->assertDatabaseCount('VERIFICATION_RECORD', 2);
        $expert->expert->update(['eligibility_verified' => false]);
        $expert->unsetRelation('expert');
        $this->getJson('/api/expert/entries')->assertForbidden();
    }

    public function test_corpus_does_not_expose_private_fields_or_pending_records(): void
    {
        $u = $this->account();
        $pending = $this->entry($u);
        $approved = $this->entry($u);
        $approved->update(['verification_status' => 'approved', 'corpus_id' => 1]);
        $this->getJson('/api/corpus')->assertOk()->assertJsonCount(1, 'data')->assertJsonMissingPath('data.0.user_id')->assertJsonMissingPath('data.0.screening');
        $this->getJson('/api/entries/'.$pending->entry_id)->assertNotFound();
        $this->getJson('/api/entries/'.$approved->entry_id)->assertOk()->assertJsonMissingPath('reviews');
    }

    public function test_private_audio_access_and_publication_follow_entry_status(): void
    {
        Storage::fake('local');
        $owner = $this->account();
        $entry = $this->entry($owner);
        Storage::disk('local')->put('recordings/test.wav', 'RIFF-test');
        $audio = AudioRecording::create(['entry_id' => $entry->entry_id, 'audio_type' => 'WORD', 'file_path' => 'recordings/test.wav', 'uploaded_at' => now()]);
        $this->get('/api/audio/'.$audio->audio_id)->assertNotFound();
        $this->actingAs($owner)->get('/api/audio/'.$audio->audio_id)->assertOk();
        $other = $this->account('other@example.com');
        $this->actingAs($other)->get('/api/audio/'.$audio->audio_id)->assertNotFound();
        $entry->update(['verification_status' => 'approved', 'corpus_id' => 1]);
        $this->get('/api/audio/'.$audio->audio_id)->assertOk();
        $entry->update(['verification_status' => 'rejected', 'corpus_id' => null]);
        $this->get('/api/audio/'.$audio->audio_id)->assertNotFound();
    }

    public function test_upload_rejects_non_audio_and_oversized_files(): void
    {
        Storage::fake('local');
        $u = $this->account();
        $this->actingAs($u)->post('/api/entries', $this->contribution() + ['word_audio' => UploadedFile::fake()->create('bad.php', 1, 'text/plain')], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->post('/api/entries', $this->contribution() + ['word_audio' => UploadedFile::fake()->create('big.mp3', 5121, 'audio/mpeg')], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->assertDatabaseCount('DIALECT_ENTRY', 0);
    }

    public function test_two_audio_types_are_stored_separately(): void
    {
        Storage::fake('local');
        $u = $this->account();
        $this->actingAs($u)->post('/api/entries', $this->contribution() + [
            'word_audio' => UploadedFile::fake()->create('word.wav', 2, 'audio/wav'),
            'sentence_audio' => UploadedFile::fake()->create('sentence.wav', 2, 'audio/wav'),
        ], ['Accept' => 'application/json'])->assertCreated();
        $this->assertDatabaseCount('AUDIO_RECORDING', 2);
        foreach (AudioRecording::all() as $audio) {
            Storage::disk('local')->assertExists($audio->file_path);
        }
        $this->assertSame(['EXAMPLE_SENTENCE', 'WORD'], AudioRecording::orderBy('audio_type')->pluck('audio_type')->all());
    }

    public function test_profile_requires_password_and_cannot_change_role(): void
    {
        $u = $this->account();
        $this->actingAs($u)->putJson('/api/profile', ['full_name' => 'New', 'email' => $u->email])->assertUnprocessable();
        $this->putJson('/api/profile', ['full_name' => 'New', 'email' => $u->email, 'current_password' => 'Testpassword123', 'role' => 'expert'])->assertUnprocessable();
        $this->putJson('/api/profile', ['full_name' => 'New', 'email' => $u->email, 'current_password' => 'Testpassword123'])->assertOk();
    }

    public function test_pages_render_with_csrf_tokens_and_no_demo_password(): void
    {
        foreach (['/', '/corpus.html', '/account.html', '/expert-login.html'] as $page) {
            $this->get($page)->assertOk()->assertSee('csrf-token', false)->assertDontSee('expert123');
        }
        $expert = $this->account('expert@example.com', true);
        foreach (['/expert.html', '/expert-review.html', '/review.html', '/contribute.html', '/screening.html', '/submissions.html'] as $page) {
            $this->actingAs($expert)->get($page)->assertOk();
        }
    }

    public function test_login_rate_limit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login',['email' => 'nobody@example.com', 'password' => 'incorrect'])->assertUnprocessable();
        }
        $this->postJson('/api/login',['email' => 'nobody@example.com', 'password' => 'incorrect'])->assertStatus(429);
    }
}
