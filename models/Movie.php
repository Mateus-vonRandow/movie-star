<?php

class Movie
{

    public $id;
    public $title;
    public $description;
    public $image;
    public $trailer;
    public $category;
    public $length;
    public $users_id;
    public $rating;

    public function imageGenerateName($extension = "jpg")
    {
        return bin2hex(random_bytes(32)) . "." . $extension;
    }
}

interface MovieDAOInterface
{

    public function buildMovie($data);
    public function findAll();
    public function getLatestMovies();
    public function getMoviesByCategory($category);
    public function getMoviesById($id);
    public function findById($id);
    public function findByTitle($title);
    public function create($movie);
    public function update($movie);
    public function destroy($id);
}
