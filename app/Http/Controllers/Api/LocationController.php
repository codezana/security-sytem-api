<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\{Location, User};

class LocationController extends Controller
{

    public function index()
    {
        return response()->json(Location::all(), 200);
    }

    public function show($id)
    {
        $location = Location::find($id);
        if (!$location) {
            return response()->json(['message' => 'شوێن نەدۆزرایەوە'], 404);
        }

        return response()->json($location, 200);
    }

    public function store(StoreLocationRequest $request)
    {
        $location = Location::create([
            'name' => $request->name,
            'address' => $request->address,
        ]);

        // Make sure user doesn't already have a location (handled in validation)

        // Assign location to user
        $user = User::find($request->user_id);
        $user->location_id = $location->id;
        $user->save();

        return response()->json([
            'message' => 'شوێن دروستکرا و بۆ بەکارهێنەرەکە زیادکرا بەسەرکەوتوویی',
            'data' => $location
        ], 201);
    }

    public function update(UpdateLocationRequest $request, $id)
    {
        $location = Location::find($id);
        if (!$location) {
            return response()->json(['message' => 'شوێن نەدۆزرایەوە'], 404);
        }

        $location->update([
            'name' => $request->name,
            'address' => $request->address,
        ]);

        // Assign or reassign
        $user = User::find($request->user_id);

        // Remove this location from any previous user (if reassigned)
        User::where('location_id', $location->id)->update(['location_id' => null]);

        // Assign to new user
        $user->location_id = $location->id;
        $user->save();

        return response()->json([
            'message' => 'شوێنەکە نوێکرایەوە و بەکارهێنەرەکە بەردەست کرا',
            'data' => $location
        ]);
    }

    public function destroy($id)
    {
        $location = Location::find($id);
        if (!$location) {
            return response()->json(['message' => 'شوێن نەدۆزرایەوە'], 404);
        }

        // Unassign location from user
        User::where('location_id', $location->id)->update(['location_id' => null]);

        $location->delete();

        return response()->json(['message' => 'شوێنەکە بەسەرکەوتوویی سڕایەوە']);
    }
}
