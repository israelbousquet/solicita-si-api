<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('user'));
    }

    // Valida somente o nome para manter contrato com Fillable do UserModel
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:45'],
        ];
    }
}
