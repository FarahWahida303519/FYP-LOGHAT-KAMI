<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('USER_ACCOUNT', function (Blueprint $t) {
            $t->increments('user_id');
            $t->string('speaker_id')->unique();
            $t->string('full_name');
            $t->string('email')->unique();
            $t->string('password_hash');
            $t->string('role', 30)->default('contributor');
            $t->date('date');
        });
        Schema::create('LANGUAGE_EXPERT', function (Blueprint $t) {
            $t->increments('expert_id');
            $t->unsignedInteger('user_id')->unique();
            $t->integer('age');
            $t->boolean('spoken_dialect_since_childhood');
            $t->boolean('eligibility_verified')->default(false);
            $t->foreign('user_id')->references('user_id')->on('USER_ACCOUNT')->restrictOnDelete();
        });
        Schema::create('DIALECT_AREA', function (Blueprint $t) {
            $t->increments('area_id');
            $t->string('area_name')->unique();
        });
        Schema::create('DISTRICT', function (Blueprint $t) {
            $t->increments('district_id');
            $t->unsignedInteger('area_id');
            $t->string('district_name')->unique();
            $t->foreign('area_id')->references('area_id')->on('DIALECT_AREA')->restrictOnDelete();
        });
        Schema::create('VERIFIED_CORPUS', function (Blueprint $t) {
            $t->increments('corpus_id');
            $t->dateTime('last_updated');
        });
        Schema::create('DIALECT_ENTRY', function (Blueprint $t) {
            $t->increments('entry_id');
            $t->unsignedInteger('user_id');
            $t->unsignedInteger('district_id');
            $t->unsignedInteger('corpus_id')->nullable();
            $t->string('word', 80);
            $t->text('contextual_meaning');
            $t->text('example_sentence');
            $t->string('word_category')->nullable();
            $t->string('verification_status', 30)->default('pending')->index();
            $t->dateTime('submitted_at');
            $t->foreign('user_id')->references('user_id')->on('USER_ACCOUNT')->restrictOnDelete();
            $t->foreign('district_id')->references('district_id')->on('DISTRICT')->restrictOnDelete();
            $t->foreign('corpus_id')->references('corpus_id')->on('VERIFIED_CORPUS')->restrictOnDelete();
        });
        Schema::create('AUDIO_RECORDING', function (Blueprint $t) {
            $t->increments('audio_id');
            $t->unsignedInteger('entry_id');
            $t->string('audio_type', 30);
            $t->string('file_path');
            $t->float('duration')->nullable();
            $t->dateTime('uploaded_at');
            $t->unique(['entry_id', 'audio_type']);
            $t->foreign('entry_id')->references('entry_id')->on('DIALECT_ENTRY')->restrictOnDelete();
        });
        Schema::create('AI_SCREENING_RESULT', function (Blueprint $t) {
            $t->increments('screening_id');
            $t->unsignedInteger('entry_id')->unique();
            $t->dateTime('screened_at');
            $t->text('spelling_flags')->nullable();
            $t->text('completeness_flags')->nullable();
            $t->text('language_use_flags')->nullable();
            $t->text('meaning_suggestion')->nullable();
            $t->text('example_sentence_suggestion')->nullable();
            $t->foreign('entry_id')->references('entry_id')->on('DIALECT_ENTRY')->restrictOnDelete();
        });
        Schema::create('VERIFICATION_RECORD', function (Blueprint $t) {
            $t->increments('verification_id');
            $t->unsignedInteger('expert_id');
            $t->unsignedInteger('entry_id');
            $t->dateTime('reviewed_at');
            $t->string('decision', 30);
            $t->string('expert_label')->nullable();
            $t->text('correction_notes');
            $t->foreign('expert_id')->references('expert_id')->on('LANGUAGE_EXPERT')->restrictOnDelete();
            $t->foreign('entry_id')->references('entry_id')->on('DIALECT_ENTRY')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['VERIFICATION_RECORD', 'AI_SCREENING_RESULT', 'AUDIO_RECORDING', 'DIALECT_ENTRY', 'VERIFIED_CORPUS', 'DISTRICT', 'DIALECT_AREA', 'LANGUAGE_EXPERT', 'USER_ACCOUNT'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
