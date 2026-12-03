<?php

require_once("globals.php");
require_once("db.php");
require_once("models/Message.php");
require_once("dao/UserDAO.php");
require_once("models/User.php");
require_once("models/Movie.php");
require_once("dao/MovieDAO.php");
require_once("models/Review.php");
require_once("dao/ReviewDAO.php");

$message = new Message($BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$movieDao = new MovieDAO($conn, $BASE_URL);
$reviewDao = new ReviewDAO($conn, $BASE_URL);

// Resgata dados do usuario
$userData = $userDao->verifyToken(true);


$type = filter_input(INPUT_POST, "type");

if($type === "create") {

    // Recebendo dados do post
    $rating = filter_input(INPUT_POST, "rating");
    $review = filter_input(INPUT_POST, "review");
    $movies_id = filter_input(INPUT_POST, "movies_id");
    
    $reviewObject = new Review();

    $movieData = $movieDao->findById($movies_id);

    if($movieData) {

        // Verificar dados minimos
        if(!empty($rating) && !empty($movies_id) && !empty($review)) {

            if ($reviewDao->hasAlreadyReviewed($movies_id, $userData->id)) {
                $message->setMessage("Você já avaliou este filme!", "error", "movie.php?id=".$movies_id);
            } else {
                $reviewObject->rating = $rating;
                $reviewObject->review = $review;
                $reviewObject->movies_id = $movies_id;
                $reviewObject->users_id = $userData->id;

                $reviewDao->create($reviewObject);
            }

        } else {
            
            $message->setMessage("Você precisa adicionar uma nota e uma avaliação!", "error", "movie.php?id=".$movies_id);
        }

    } else {
        
        $message->setMessage("Informações inválidas!", "error", "index.php");
    }

} else {

    $message->setMessage("Informações inválidas!", "error", "index.php");

}