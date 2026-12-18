<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemeResource;
use App\Http\Resources\RevealedMemeResource;
use App\Models\Meme;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function round(){
        $first = Meme::inRandomOrder()->firstOrFail();
        $second = Meme::where('year', '!=', $first->year)->inRandomOrder()->firstOrFail();

        return MemeResource::collection([$first, $second]);
    }

    public function guess(Request $request)
    {
        $data = $request->validate([
            'chosen_id' => 'required|integer|exists:memes,id',
            'other_id'  => 'required|integer|exists:memes,id|different:chosen_id',
        ]);

        $chosen = Meme::findOrFail($data['chosen_id']);
        $other  = Meme::findOrFail($data['other_id']);

        return response()->json([
            'correct' => $chosen->year < $other->year,
            'chosen'  => new RevealedMemeResource($chosen),
            'other'   => new RevealedMemeResource($other),
        ]);
    }

    public function memes(){
        return MemeResource::collection(Meme::orderBy('name')->paginate(12));
    }
}
