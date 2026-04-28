<?php

namespace App\Interfaces;

interface MovieRepositoryInterface
{
    public function create($data);
    public function update($id, $data);
    public function delete($id);
    public function findById($id);
}
