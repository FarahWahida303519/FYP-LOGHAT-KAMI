<?php

use App\Models\LanguageExpert;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

Artisan::command('loghat:expert {email} {--name=} {--age=} {--since-childhood}', function () {
    $email = Str::lower($this->argument('email'));
    $name = $this->option('name') ?: $this->ask('Full name');
    $age = $this->option('age') ?: $this->ask('Age (50-60)');
    $childhood = $this->option('since-childhood') || $this->confirm('Has this person spoken Kedah dialect since childhood?');
    $password = $this->secret('New password (12+ characters, letters and numbers)');
    $validator = Validator::make(compact('email', 'name', 'age', 'childhood', 'password'), [
        'email' => 'required|email|max:255', 'name' => 'required|string|max:255', 'age' => 'required|integer|between:50,60', 'childhood' => 'accepted',
        'password' => ['required', Password::min(12)->letters()->numbers()],
    ]);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }
    if (User::where('email', $email)->exists()) {
        $this->error('An account already uses this email. Existing accounts are not overwritten.');

        return 1;
    }
    DB::transaction(function () use ($email, $name, $age, $password) {
        $user = User::create(['email' => $email, 'full_name' => $name, 'speaker_id' => 'SPK-'.Str::uuid(),
            'password_hash' => Hash::make($password), 'role' => 'expert', 'date' => today()]);
        LanguageExpert::create(['user_id' => $user->user_id, 'age' => $age, 'spoken_dialect_since_childhood' => true, 'eligibility_verified' => true]);
    });
    $this->info('Expert account created. No default password was stored in source code.');

    return 0;
})->purpose('Manually provision an eligible expert; password is entered privately');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
