<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class ProfileSetupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'avatar' => ['nullable', 'image', 'max:2048'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'headline' => ['required', 'string', 'max:120'],
            'bio' => ['required', 'string', 'min:40', 'max:1000'],
            'location' => ['required', 'string', 'max:255'],
            'education' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'contact_info' => ['nullable', 'string', 'max:255'],
            'availability' => ['nullable', 'string', 'max:120'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', 'max:60'],
            'additional_skills' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->parsedSkills()->isEmpty()) {
                $validator->errors()->add('skills', 'Please add at least one skill.');
            }
        });
    }

    public function parsedSkills(): Collection
    {
        return collect($this->input('skills', []))
            ->merge($this->additionalSkillTokens())
            ->map(fn ($skill) => Str::of($skill)->trim()->squish())
            ->filter()
            ->unique()
            ->values();
    }

    protected function additionalSkillTokens(): Collection
    {
        $raw = (string) $this->input('additional_skills', '');

        return collect(preg_split('/[,\\n]/', $raw));
    }
}
