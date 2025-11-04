<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Change if you need authorization logic
    }

    public function rules(): array
    {
        return [
            'username' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => ['required', Rule::in(['admin', 'user'])]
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
