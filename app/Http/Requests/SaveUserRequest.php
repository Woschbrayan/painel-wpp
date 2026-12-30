<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class SaveUserRequest extends FormRequest
{
    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            'is_admin' => ['nullable', 'boolean'],
        ];
    }

    /** @return list<callable> */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->route('user')?->isLastAdmin() && ! $this->boolean('is_admin')) {
                $validator->errors()->add('is_admin', __('The last administrator cannot lose this role.'));
            }
        }];
    }

    public function fillUser(User $user): User
    {
        $user->fill($this->safe(['name', 'email']));
        $user->is_admin = $this->boolean('is_admin');

        if (filled($this->validated('password'))) {
            $user->password = $this->validated('password');
            $user->setRememberToken(null);
        }

        if ($user->exists && $user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        return $user;
    }
}
