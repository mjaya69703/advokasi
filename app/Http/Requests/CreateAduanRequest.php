<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAduanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all users to create aduan
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_pelapor' => 'nullable|string|max:255',
            'nim_pelapor' => 'nullable|string|max:255',
            'keluhan' => 'required|string|min:10',
            'saran' => 'nullable|string',
            'is_anonim' => 'boolean',
            'is_private' => 'boolean',
            'media' => 'nullable|array|max:10',
            'media.*' => 'file|mimes:jpeg,png,jpg,gif,pdf,mp4,mov,avi|max:10240', // 10MB
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'keluhan.required' => 'Keluhan harus diisi',
            'keluhan.min' => 'Keluhan minimal 10 karakter',
            'media.max' => 'Maksimal 10 file media',
            'media.*.mimes' => 'File harus berformat: jpeg, png, jpg, gif, pdf, mp4, mov, avi',
            'media.*.max' => 'Ukuran file maksimal 10MB',
        ];
    }
}
