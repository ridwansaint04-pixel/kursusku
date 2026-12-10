<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],

            'name' => ['required', 'string', 'min:3', 'max:120'],

            'description' => ['nullable', 'string', 'max:2000'],

            // Upload cover kursus
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Upload ikon kursus
            'icon' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Upload video materi kursus
            'video' => [
                'nullable',
                'file',
                'mimes:mp4,webm,mov',
                'max:20480',
            ],

            'fee' => ['required', 'integer', 'min:0'],

            'quota' => ['required', 'integer', 'between:1,500'],

            'start_date' => ['required', 'date'],

            'status' => ['required', 'in:draft,open,closed'],
        ];
    }
}