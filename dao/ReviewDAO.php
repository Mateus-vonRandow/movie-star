<?php


require_once(__DIR__ . "/../models/Review.php");
require_once(__DIR__ . "/../models/Message.php");
require_once("globals.php");
require_once("db.php");
require_once("dao/UserDAO.php");


class ReviewDAO implements reviewDAOInterface
{

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url)
    {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url);
    }

    public function buildReview($data)
    {

        $reviewObject = new Review();

        $reviewObject->id = $data['id'];
        $reviewObject->rating = $data['rating'];
        $reviewObject->review = $data['review'];
        $reviewObject->users_id = $data['users_id'];
        $reviewObject->movies_id = $data['movies_id'];
        $reviewObject->name = $data['name'];
        $reviewObject->image = $data['image'];

        return $reviewObject;
    }
    public function create(Review $review)
    {

        $stmt = $this->conn->prepare("INSERT INTO reviews (rating, review, movies_id, users_id) VALUES (:rating, :review, :movies_id, :users_id)");

        $stmt->bindParam(":rating", $review->rating);
        $stmt->bindParam(":review", $review->review);
        $stmt->bindParam(":movies_id", $review->movies_id);
        $stmt->bindParam(":users_id", $review->users_id);


        $stmt->execute();

        $this->message->setMessage("Avaliação adicionada com sucesso!", "success", "index.php");
    }

    public function getMoviesReview($id)
    {

        $reviews = [];

        $stmt = $this->conn->prepare("
            SELECT reviews.*, users.name, users.image
            FROM reviews
            INNER JOIN users ON users.id = reviews.users_id
            WHERE reviews.movies_id = :movies_id
        ");

        $stmt->bindParam(":movies_id", $id);

        $stmt->execute();

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $review) {
            $reviews[] = $this->buildReview($review);
        }

        return $reviews;
    }
    public function hasAlreadyReviewed($id, $userId)
    {
        $stmt = $this->conn->prepare("
            SELECT id
            FROM reviews
            WHERE movies_id = :movies_id AND users_id = :users_id
            LIMIT 1
        ");

        $stmt->bindParam(":movies_id", $id);
        $stmt->bindParam(":users_id", $userId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }
    public function getRatings($id)
    {

        $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE movies_id = :movies_id");

        $stmt->bindParam(":movies_id", $id);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {

            $rating = 0;

            $reviews = $stmt->fetchAll();

            foreach ($reviews as $review) {
                $rating += $review["rating"];
            }

            $rating = $rating / count($reviews);
            $rating = number_format((float) $rating, 1, ".", "");
        } else {
            $rating = "Não avaliado";
        }

        return $rating;
    }
}
