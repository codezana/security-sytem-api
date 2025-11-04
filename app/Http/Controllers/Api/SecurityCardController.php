<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSecurityCardRequest;
use App\Http\Requests\UpdateSecurityCardRequest;
use App\Models\SecurityCard;
use Illuminate\Http\Request;

class SecurityCardController extends Controller
{
    /**
     * List all security cards.
     */
    public function index()
    {
        $cards = SecurityCard::with(['location', 'creator'])->get();
        return response()->json($cards, 200);
    }

    /**
     * Store a newly created security card.
     */
    public function store(StoreSecurityCardRequest $request)
    {
        $data = $request->validated();

        // Decode JSON strings if they were passed as encoded JSON
        $data['uncle_names'] = is_string($data['uncle_names'] ?? null) ? json_decode($data['uncle_names'], true) : ($data['uncle_names'] ?? []);
        $data['aunt_names'] = is_string($data['aunt_names'] ?? null) ? json_decode($data['aunt_names'], true) : ($data['aunt_names'] ?? []);
        $data['personal_info'] = is_string($data['personal_info']) ? json_decode($data['personal_info'], true) : $data['personal_info'];

        $card = SecurityCard::create($data);

        return response()->json([
            'message' => 'کارتی ئاسایش بەسەرکەوتوویی دروستکرا',
            'data' => $card
        ], 201);
    }

    /**
     * Display the specified security card.
     */
    public function show(string $id)
    {
        $card = SecurityCard::with(['location', 'creator'])->find($id);

        if (!$card) {
            return response()->json(['message' => 'کارتی ئاسایش نەدۆزرایەوە'], 404);
        }

        return response()->json($card, 200);
    }

    /**
     * Update the specified security card.
     */
    public function update(UpdateSecurityCardRequest $request, string $id)
    {
        $card = SecurityCard::find($id);

        if (!$card) {
             return response()->json(['message' => 'کارتی ئاسایش نەدۆزرایەوە'], 404);
        }

        $data = $request->validated();

        $data['uncle_names'] = is_string($data['uncle_names'] ?? null) ? json_decode($data['uncle_names'], true) : ($data['uncle_names'] ?? []);
        $data['aunt_names'] = is_string($data['aunt_names'] ?? null) ? json_decode($data['aunt_names'], true) : ($data['aunt_names'] ?? []);
        $data['personal_info'] = is_string($data['personal_info']) ? json_decode($data['personal_info'], true) : $data['personal_info'];

        $card->update($data);

        return response()->json([
            'message' => 'کارتی ئاسایش بەسەرکەوتوویی نوێکرایەوە',
            'data' => $card
        ]);
    }

    /**
     * Delete the specified security card.
     */
    public function destroy(string $id)
    {
        $card = SecurityCard::find($id);

        if (!$card) {
             return response()->json(['message' => 'کارتی ئاسایش نەدۆزرایەوە'], 404);
        }

        $card->delete();

        return response()->json(['message' => 'کارتی ئاسایش بەسەرکەوتوویی سڕایەوە']);
    }
}
