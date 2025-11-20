<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\SocialAccountExists;

class UpdateProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // … aturan field lain Anda …

            // Sosial media
            'instagram' => [
                'nullable',
                'regex:/^[A-Za-z0-9._]{1,30}$/', // pola username IG
                new SocialAccountExists('instagram'),
            ],
            'linkedin' => [
                'nullable',
                'regex:/^[A-Za-z0-9-]{3,100}$/', // linkedin.com/in/{username}
                new SocialAccountExists('linkedin'),
            ],
            'github' => [
                'nullable',
                // GitHub: 1–39, tidak boleh mulai/akhir dengan '-', tidak boleh '--'
                'regex:/^(?!-)(?!.*--)[A-Za-z0-9-]{1,39}(?<!-)$/',
                new SocialAccountExists('github'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'instagram.regex' => 'Format username Instagram tidak valid.',
            'linkedin.regex'  => 'Format username LinkedIn tidak valid.',
            'github.regex'    => 'Format username GitHub tidak valid.',
        ];
    }
}
