<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|unique:locations,name',
            'address' => 'nullable|string',
            'user_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    if (\App\Models\User::where('id', $value)->whereNotNull('location_id')->exists()) {
                        $fail('ئەم بەکارهێنەرە پێشتر ناوچەیەکی هەبووە.');
                    }
                }
            ],

        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'ناوی ناوچە پێویستە',
            'name.unique' => 'ناوی ناوچە دوبارەیە',
            'user_id.required' => 'بەکارھێنەر پێویستە',
            'user_id.exists' => 'بەکارھێنەر نەدۆزرایەوە',
        ];
    }
}
