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
        $data = $this->handleUpload($file, $data);
        return $this->movieRepository->create($data);
    }

    public function updateMovie($id, $data, $file = null)
    {
        $data = $this->handleUpload($file, $data);
        return $this->movieRepository->update($id, $data);
    }

    public function deleteMovie($id)
    {
        return $this->movieRepository->delete($id);
    }

    private function handleUpload($file, $data)
    {
        if ($file) {
            $data['foto_sampul'] = $file->store('movie_covers', 'public');
        }

        return $data;
    }
}
