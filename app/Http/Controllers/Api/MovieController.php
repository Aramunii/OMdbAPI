<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();

        if ($request->has('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        if ($request->has('director')) {
            $query->where('director', 'like', '%' . $request->director . '%');
        }

        if ($request->has('genre')) {
            $query->where('genre', 'like', '%' . $request->genre . '%');
        }

        if ($request->has('rating')) {
            $query->where('imdb_rating', '>=', $request->rating);
        }

        $movies = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $movies->items(),
            'pagination' => [
                'current_page' => $movies->currentPage(),
                'last_page' => $movies->lastPage(),
                'per_page' => $movies->perPage(),
                'total' => $movies->total()
            ]
        ]);
    }

    public function show($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Filme não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $movie
        ]);
    }


}
