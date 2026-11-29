<?php

namespace App\Http\Requests\Settings;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RscKit\Rsc;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (config('fortify.lowercase_usernames') && is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * The form's fields, which the browser checks before it is sent.
     */
    public function schema(): Type
    {
        return JsonSchema::object(fn ($schema) => [
            'name' => $schema->string()->max(255)->required(),
            'email' => $schema->string()->format('email')->max(255)->required(),
        ]);
    }

    /**
     * The schema's rules, and what only the server can check.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return Rsc::rules($this->schema(), [
            'email' => [Rule::unique(User::class)->ignore($this->user()->id)],
        ]);
    }
}
