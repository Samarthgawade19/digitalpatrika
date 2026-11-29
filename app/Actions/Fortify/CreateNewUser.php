<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Support\Features;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered customer.
     * Role is never taken from input: every self-registration is a customer.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        // Managed-service mode: customers do not register (POST /register is refused too).
        abort_unless(Features::selfService(), 404);

        $input['email'] = Str::lower(trim((string) ($input['email'] ?? '')));
        $input['phone'] = isset($input['phone']) ? preg_replace('/[\s\-]/', '', (string) $input['phone']) : null;

        Validator::make($input, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:191', Rule::unique(User::class)],
            // Indian mobile number, optional (+91 / 0 prefix allowed).
            'phone' => ['nullable', 'string', 'regex:/^(\+91|0)?[6-9]\d{9}$/'],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'name' => strip_tags($input['name']),
            'email' => $input['email'],
            'phone' => $input['phone'] ?: null,
            'password' => $input['password'],
            'locale' => app()->getLocale(),
        ]);
    }
}
