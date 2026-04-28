<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MovieService
{
    public function createMovie($data, $file = null)
    {
        if ($file) {
            $data['foto_sampul'] = $file->store('movie_covers', 'public');
        }

        return Movie::create($data);
    }

    public function updateMovie($id, $data, $file = null)
    {
        $movie = Movie::findOrFail($id);

        if ($file) {
            $randomName = Str::uuid()->toString();
            $ext = $file->getClientOriginalExtension();
            $fileName = $randomName . '.' . $ext;

            $file->move(public_path('images'), $fileName);

            if (File::exists(public_path('images/' . $movie->foto_sampul))) {
                File::delete(public_path('images/' . $movie->foto_sampul));
            }

            $data['foto_sampul'] = $fileName;
        }

        $movie->update($data);

        return $movie;
    }

    public function deleteMovie($id)
    {
        $movie = Movie::findOrFail($id);

        if (File::exists(public_path('images/' . $movie->foto_sampul))) {
            File::delete(public_path('images/' . $movie->foto_sampul));
        }

        return $movie->delete();
    }
}
