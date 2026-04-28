<?php

namespace App\Repositories;

use App\Models\Movie;
use App\Interfaces\MovieRepositoryInterface;

class MovieRepository implements MovieRepositoryInterface
{
    public function create($data)
    {
        return Movie::create($data);
    }

    public function update($id, $data)
    {
        $movie = Movie::findOrFail($id);
        $movie->update($data);

        return $movie;
    }

    public function delete($id)
    {
        $movie = Movie::findOrFail($id);
        return $movie->delete();
    }

    public function findById($id)
    {
        return Movie::findOrFail($id);
    }
}
