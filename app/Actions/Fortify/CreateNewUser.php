<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'login' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9]+$/', 'unique:users,login'],
            'password' => $this->passwordRules(),
        ])->validate();

        $roleId = Role::where('name', Role::USER)->value('id');

        $user = User::create([
            'name' => $input['name'],
            'email' => Str::lower($input['email']),
            'login' => Str::lower($input['login']),
            'password' => $input['password'],
            'role_id' => $roleId,
            'registration_date' => now()->toDateString(),
        ]);

        // Email verification is not enabled as a Fortify feature, so mark the
        // freshly registered account as verified right away.
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
}