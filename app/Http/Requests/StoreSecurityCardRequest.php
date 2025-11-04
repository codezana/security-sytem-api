<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSecurityCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'uncle_names' => 'nullable|array',
            'aunt_names' => 'nullable|array',
            'national_card_number' => 'nullable|string|max:50',
            'residence_card_number' => 'nullable|string|max:50',
            'photo_path' => 'nullable|string|max:255',
            'personal_info' => 'required|array',
            'ethnicity' => 'nullable|string|max:50',
            'region' => 'nullable|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:100',
            'house' => 'nullable|string|max:50',
            'floor' => 'nullable|string|max:50',
            'code' => 'required|string|unique:security_cards,code|max:100',
            'location_id' => 'required|exists:locations,id',
            'created_by' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'پڕکردنەوەی ناو پێویستە',
            'phone.required' => 'پڕکردنەوەی ژمارەی مۆبایل پێویستە',
            'uncle_names.array' => 'ناوی باوکی دەبێت لیست بێت',
            'aunt_names.array' => 'ناوی دایکی دەبێت لیست بێت',
            'national_card_number.string' => 'ژمارەی کارتی نیشتمان دەبێت دەق بێت',
            'residence_card_number.string' => 'ژمارەی کارتی نیشتەجێبوون دەبێت دەق بێت',
            'photo_path.string' => 'ڕێچوونی وێنە دەبێت دەق بێت',
            'personal_info.required' => 'زانیاری تایبەتی پێویستە',
            'ethnicity.string' => 'نەژاد دەبێت دەق بێت',
            'region.string' => 'هەرێم دەبێت دەق بێت',
            'neighborhood.string' => 'گەڕەک دەبێت دەق بێت',
            'street.string' => 'شەقام دەبێت دەق بێت',
            'house.string' => 'ژمارەی خانوو دەبێت دەق بێت',
            'floor.string' => 'ژمارەی نهۆم-کۆڵان دەبێت دەق بێت',
            'code.required' => 'کۆد پێویستە',
            'code.string' => 'کۆد دەبێت دەق بێت',
            'code.unique' => 'ئەم کۆدە پێشتر تۆمارکراوە',
            'location_id.required' => 'ناسنامەی شوێن پێویستە',
            'location_id.exists' => 'ناسنامەی شوێن هەڵەیە',
            'created_by.required' => 'ناسنامەی بەکارهێنەر پێویستە',
            'created_by.exists' => 'ناسنامەی بەکارهێنەر هەڵەیە',
        ];
    }
}
