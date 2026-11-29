<?php

namespace App\Http\Requests;

use App\Models\Application;
use App\Models\Requirement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UploadDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $validDocKeys = array_unique(array_merge(
            array_keys(Application::REQUIRED_DOCUMENTS),
            array_keys(Application::DOCUMENT_ALIASES),
            array_values(Application::DOCUMENT_ALIASES),
            Requirement::pluck('code')->toArray()
        ));

        $docType = $this->input('document_type');
        $isScholarshipDoc = is_string($docType) && str_starts_with($docType, 'scholarship_');
        $isPhoto = in_array($docType, ['photo', 'pasfoto', 'formal_photo']);

        $mimesRule = $isPhoto ? 'mimes:jpeg,jpg,png' : ($isScholarshipDoc ? 'mimes:pdf' : 'mimes:pdf,jpeg,jpg,png');

        return [
            'document_type' => [
                'sometimes',
                'required',
                'string',
                function ($attribute, $value, $fail) use ($validDocKeys) {
                    if (is_string($value) && str_starts_with($value, 'scholarship_')) {
                        return;
                    }
                    if (! in_array($value, $validDocKeys, true)) {
                        $fail('Selected document type is invalid in the admission system.');
                    }
                },
            ],
            'document_file' => [
                'required',
                'file',
                $mimesRule,
                'max:2048', // Maksimal 2048 KB (2 MB)
            ],
        ];
    }

    /**
     * Validation error messages in English as per system guidelines.
     */
    public function messages(): array
    {
        $docType = $this->input('document_type');
        $isPhoto = in_array($docType, ['photo', 'pasfoto', 'formal_photo']);
        $isScholarshipDoc = is_string($docType) && str_starts_with($docType, 'scholarship_');

        return [
            'document_type.required' => 'Document type is required.',
            'document_type.in' => 'Selected document type is invalid in the admission system.',
            'document_file.required' => 'Please select a document file to upload.',
            'document_file.file' => 'Upload must be a valid file.',
            'document_file.mimes' => $isPhoto
                ? 'Official photograph must be in JPEG, JPG, or PNG format.'
                : ($isScholarshipDoc
                    ? 'Scholarship supplementary document must be in PDF format (PDF only).'
                    : 'Requirement document must be in PDF, JPG, or PNG format.'),
            'document_file.mimetypes' => $isPhoto
                ? 'Official photograph must be in JPEG, JPG, or PNG format.'
                : 'Requirement document must be in PDF, JPG, or PNG format.',
            'document_file.max' => 'Document file size must not exceed 2048 KB (2 MB).',
        ];
    }

    /**
     * Generate a sanitized, cryptographically unguessable filename to prevent malicious script injection.
     */
    public function getSanitizedFilename(string $docType): string
    {
        $file = $this->file('document_file');
        $isPhoto = in_array($docType, ['photo', 'pasfoto', 'formal_photo']);

        $extension = $file?->getClientOriginalExtension()
            ? strtolower($file->getClientOriginalExtension())
            : ($isPhoto ? 'jpg' : 'pdf');

        $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
        if (! in_array($extension, $allowedExts)) {
            $extension = $isPhoto ? 'jpg' : 'pdf';
        }

        return Str::slug($docType).'_'.Str::random(24).'.'.$extension;
    }
}
