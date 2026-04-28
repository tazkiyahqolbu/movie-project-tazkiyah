<?php

namespace App\Services;

use App\Interfaces\MovieRepositoryInterface;

class MovieService
{
    protected $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function createMovie($data, $file = null)
    {
        if ($file) {
            $data['foto_sampul'] = $file->store('movie_covers', 'public');
        }

        return $this->movieRepository->create($data);
    }

    public function updateMovie($id, $data, $file = null)
    {
        if ($file) {
            $data['foto_sampul'] = $file->store('movie_covers', 'public');
        }

        return $this->movieRepository->update($id, $data);
    }

    public function deleteMovie($id)
    {
        return $this->movieRepository->delete($id);
    }
}
