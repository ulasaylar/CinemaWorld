<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailChangedMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Favorited;
use App\Models\WatchedList;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;





class UserController extends Controller
{
    public function register(Request $request)
{
            $request->validate([
                'name' => 'required|string|max:255',
                'surname' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'phone' => 'nullable|string|max:20',
                'password' => 'required|string|min:8|confirmed',
            ]);


            $user = User::create([
                'name' => $request->name,
                'surname' => $request->surname,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'customer',
            ]);

            Mail::to($user->email)->send(new WelcomeMail());

            return response()->json([
                'success' => true,
                'message' => 'Hesabınız başarıyla oluşturuldu!',
                'redirect_url' => route('login')
            ]);
}


    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            return response()->json([
                'success' => true,
                'message' => 'Giriş Başarılı!',
                'redirect_url' => route('index')
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz kullanıcı adı veya şifre.'
            ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index')->with('success', 'Başarıyla çıkış yapıldı.');
    }

    public function update(Request $request)
{
    try {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlemi yapmak için giriş yapmalısınız.'
            ], 401);
        }

        $user = Auth::user();


        if ($user->profile_updated_at) {
            if (now()->diffInDays($user->profile_updated_at) < 7) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil bilgilerinizi 1 hafta sonra değiştirebilirsiniz.'
                ], 403);
            }
        }

        $oldEmail = $user->email;

        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'phone' => $request->phone,
            'profile_updated_at' => now(),
        ]);

        if ($oldEmail !== $request->email) {
            try {
                Mail::to($oldEmail)->send(
                    new EmailChangedMail($request->email)
                );
            } catch (\Exception $e) {
                \Log::error('Email Change Mail Error: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil bilgileriniz başarıyla güncellendi!'
        ]);

    } catch (\Exception $e) {
        \Log::error('User Update Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Bir hata oluştu.'
        ], 500);
    }
}



    public function favoriteMovie(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen önce giriş yapınız.'
                ], 401);
            }

            $request->validate([
                'movie_id' => 'required|exists:movies,movie_id',
            ]);

            $user = Auth::user();

            $favorited = Favorited::where('user_id', $user->id)
                                ->where('movie_id', $request->movie_id)
                                ->first();

            if ($favorited) {
                return response()->json([
                    'success' => false,
                    'already_favorited' => true,
                    'message' => 'Bu film zaten favorilerinizde.'
                ]);
            }

            Favorited::create([
                'user_id' => $user->id,
                'movie_id' => $request->movie_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Film favorilere eklendi.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Favorite Movie Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    public function unfavoriteMovie(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen önce giriş yapınız.'
                ], 401);
            }

            $request->validate([
                'movie_id' => 'required|exists:movies,movie_id',
            ]);

            $user = Auth::user();

            $favorited = Favorited::where('user_id', $user->id)
                                ->where('movie_id', $request->movie_id)
                                ->first();

            if (!$favorited) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu film favorilerinizde bulunamadı.'
                ]);
            }

            $favorited->delete();

            return response()->json([
                'success' => true,
                'message' => 'Film favorilerden kaldırıldı.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Unfavorite Movie Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addWatchedMovie(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen önce giriş yapınız.'
                ], 401);
            }

            $request->validate([
                'movie_id' => 'required|exists:movies,movie_id',
            ]);

            $user = Auth::user();

            $watched = WatchedList::where('user_id', $user->id)
                                    ->where('movie_id', $request->movie_id)
                                    ->first();

            if ($watched) {
                return response()->json([
                    'success' => false,
                    'already_listed' => true,
                    'message' => 'Bu film zaten listenizde.'
                ]);
            }

            WatchedList::create([
                'user_id' => $user->id,
                'movie_id' => $request->movie_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Film izlediklerime eklendi.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Watched Movie Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeWatchedMovie(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen önce giriş yapınız.'
                ], 401);
            }

            $request->validate([
                'movie_id' => 'required|exists:movies,movie_id',
            ]);

            $user = Auth::user();

            $watched = WatchedList::where('user_id', $user->id)
                                    ->where('movie_id', $request->movie_id)
                                    ->first();

            if (!$watched) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu film listenizde bulunamadı.'
                ]);
            }

            $watched->delete();

            return response()->json([
                'success' => true,
                'message' => 'Film izleme listesinden kaldırıldı.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Remove Watched Movie Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteAccount(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen önce giriş yapınız.'
                ], 401);
            }

            $user = Auth::user();
            Auth::logout();

            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'message' => 'Hesabınız başarıyla silindi.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Delete Account Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
}
