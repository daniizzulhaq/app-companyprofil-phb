<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rules\Password;

class PasswordUpdateRequest extends AdminFormRequest
{
    protected $errorBag = 'updatePassword';

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers(), 'different:current_password'],
        ];
    }

    public function attributes(): array
    {
        return ['password' => 'password baru', 'current_password' => 'password saat ini'];
    }
}
