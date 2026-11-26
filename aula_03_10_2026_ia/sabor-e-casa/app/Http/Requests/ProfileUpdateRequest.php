<?php

namespace App\Http\Requests;

use App\Support\ImageRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(strip_tags((string) $this->input('name'))),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'bio' => $this->filled('bio') ? trim(strip_tags((string) $this->input('bio'))) : null,
            'city' => $this->filled('city') ? trim(strip_tags((string) $this->input('city'))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users')->ignore($this->user()->id)],
            'bio' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:120'],
            'avatar' => ImageRules::avatar(),
            'remove_avatar' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'bio' => 'sobre você',
            'city' => 'cidade',
            'avatar' => 'foto',
        ];
    }
}
