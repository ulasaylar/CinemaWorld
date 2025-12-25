<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\Favorited;
use App\Models\WatchedList;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        $movies = Movie::with('genres')
                        ->where('release_date', '>', now()) 
                        ->get();
        return view('home', compact('genres', 'movies'));
    }

    public function movies()
    {
        $genres = Genre::all();
        $movies = Movie::with('genres')->get()->sortBy('release_date');
        return view('movies', compact('genres', 'movies'));
    }

    public function halls()
    {
        $movies = Movie::where('is_active', 1)->with('genres', 'actors')->get();
        return view('halls', compact('movies'));
    }

    public function mylist()
    {
        $favoritedMovies = Favorited::where('user_id', auth()->id())->with('movie')->get();
        $watchedMovies = WatchedList::where('user_id', auth()->id())->with('movie')->get();
        $myReviews = Review::where('user_id', auth()->id())->with('movie')->get();

        return view('mylist', compact('favoritedMovies', 'watchedMovies', 'myReviews'));
    }

    public function forum()
    {
        $topRatedMovies = Movie::with('reviews')
        ->leftJoin('reviews', 'reviews.movie_id', '=', 'movies.movie_id')
        ->select('movies.*', \DB::raw('AVG(reviews.rating) as average_rating'))
        ->groupBy('movies.movie_id')
        ->orderByDesc('average_rating')
        ->take(3)
        ->get();

        $reviews = Review::with('user', 'movie')->latest()->get();
        return view('forum', compact('reviews', 'topRatedMovies'));
    }

    public function login()
    {
        return view('login');
    }

    public function profile()
    {
        return view('profile');
    }

    public function movie_detail($id)
    {
        $movie = Movie::with('genres', 'actors', 'reviews')->find($id);

        if (!$movie) {
            abort(404);
        }

        return view('movie_detail', compact('movie'));
    }
}