<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function addReview(Request $request)
    {
    
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Lütfen inceleme eklemek için giriş yapın.'
            ], 401);
        }


        $request->validate([
            'movie_id' => 'required|exists:movies,movie_id', 
            'rating'   => 'required|integer|min:1|max:5', 
            'comment'  => 'nullable|string|max:1000', 
        ]);

        if(Review::where('user_id', Auth::id())->where('movie_id', $request->movie_id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Bu filme zaten bir inceleme eklediniz.',
                'already_reviewed' => true,
            ]);
        }

        try {
            Review::create([
                'user_id'  => Auth::id(), 
                'movie_id' => $request->movie_id,
                'rating'   => $request->rating,
                'comment'  => $request->comment,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'İncelemeniz başarıyla eklendi!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İnceleme eklenirken bir hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }
}