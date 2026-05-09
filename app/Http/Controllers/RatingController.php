<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        Rating::create([
            'wisata_id' => $request->wisata_id,
            'rating' => $request->rating
        ]);

        $avg = Rating::where('wisata_id', $request->wisata_id)->avg('rating');

        return response()->json([
            'success' => true,
            'average' => round($avg, 1)
        ]);
    }
}