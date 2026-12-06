<?php

namespace App\Http\Requests\Admin;

use App\Security\PdfStructureValidator;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

final class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'administrator';
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('title'))) {
            $this->merge(['title' => trim($this->input('title'))]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'position' => ['required', 'integer', 'min:1', 'max:100000'],
            'pdf' => ['bail', $this->isMethod('post') ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480', function (string $attribute, mixed $value, Closure $fail): void {
                if (! $value || ! $value->isValid()) {
                    return;
                }
                $handle = fopen($value->getRealPath(), 'rb');
                $signature = $handle === false ? false : fread($handle, 5);
                if (is_resource($handle)) {
                    fclose($handle);
                }
                if ($signature !== '%PDF-' || ! app(PdfStructureValidator::class)->isSafe($value->getRealPath())) {
                    $fail('The PDF is invalid or contains unsupported active content.');
                }
            }],
            'created_by' => ['prohibited'], 'updated_by' => ['prohibited'], 'file_path' => ['prohibited'],
        ];
    }
}
