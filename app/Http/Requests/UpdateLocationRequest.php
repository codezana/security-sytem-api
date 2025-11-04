<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    public function rules(): array
    {
        $userId = $this->input('user_id');
        $locationId = $this->route('location'); // or route('id')
        return [
            'name' => [
                'required',
                'string',
                Rule::unique('locations', 'name')->ignore($locationId),
            ],
            'address' => 'nullable|string',
            'user_id' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) use ($userId, $locationId) {
                    $user = User::find($userId);
                    if ($user && $user->location_id && $user->location_id != $locationId) {
                        $fail('ئەم بەکارهێنەرە پێشتر ناوچەیەکی هەبووە');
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
