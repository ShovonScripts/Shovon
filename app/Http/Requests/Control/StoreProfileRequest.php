<?php

namespace App\Http\Requests\Control;

use App\Models\Profile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manage-content');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $profile = Profile::query()->where('user_id', $this->user()?->id)->first();

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('profiles', 'slug')->ignore($profile?->id),
            ],
            'headline' => ['required', 'string', 'max:255'],
            'subheadline' => ['nullable', 'string', 'max:500'],
            'short_bio' => ['nullable', 'string', 'max:1000'],
            'long_bio' => ['nullable', 'string', 'max:10000'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'public_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'availability' => ['nullable', 'string', 'max:120'],
            'portrait' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'mimetypes:image/jpeg,image/png,image/webp,image/avif', 'max:8192'],
            'portrait_alt' => ['nullable', 'string', 'max:255'],
            'remove_portrait' => ['nullable', 'boolean'],
        ];
    }
}
