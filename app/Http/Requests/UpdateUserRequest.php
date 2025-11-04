<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'username' => 'sometimes|required|string|max:255',
            'email' => [
                'nullable',
                'email',
                Rule::unique('users')->ignore($userId),
            ],
            'password' => 'sometimes|required|string|min:6',
            'role' => ['sometimes', 'required', Rule::in(['admin', 'user'])]
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'تکایە ناوی بەکارهێنەر پڕبکەوە',
            'email.email' => 'تکایە ئیمەیڵێکی دروست بنووسە',
            'email.unique' => 'ئەم ئیمەیڵە پێشتر تۆمارکراوە',
            'password.required' => 'تکایە وشەی نهێنی پڕبکەوە',
            'password.min' => 'وشەی نهێنی دەبێت لانی کەم ٦ پیت بێت',
            'role.required' => 'تکایە ڕۆڵ دیاری بکە',
            'role.in' => 'ڕۆڵ دەبێت یان "ئەدمین" یان "بەکارهێنەر" بێت'
        ];
    }
}
