<?php

namespace App\Http\Requests\Control;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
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
        return [
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,avif,pdf',
                'mimetypes:image/jpeg,image/png,image/webp,image/avif,application/pdf',
                'max:15360',
            ],
            'alt' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $file = $this->file('file');
            if (! $file) {
                return;
            }

            $mime = (string) $file->getMimeType();
            $isImage = str_starts_with($mime, 'image/');

            // Images are capped at 8 MB (docs/11-security-privacy.md).
            if ($isImage && $file->getSize() > 8 * 1024 * 1024) {
                $validator->errors()->add('file', 'Images must be 8 MB or smaller.');
            }
        });
    }
}
