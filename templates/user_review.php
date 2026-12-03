<?php

require_once("templates/header.php");
require_once("models/User.php");
require_once("globals.php");
require_once("dao/UserDAO.php");
require_once("dao/MovieDAO.php");

?>

<div class="col-md-12 review">
    <div class="row">
        <div class="col-md-1">
            <div
                class="profile-image-container review-image"
                style="background-image: url('<?= $BASE_URL ?>img/users/<?= htmlspecialchars(empty($review->image) ? "user.png" : $review->image, ENT_QUOTES, "UTF-8") ?>');">
            </div>
        </div>
        <div class="col-md-9 author-details-container">
            <h4 class="author-name">
                <a href="<?= $BASE_URL ?>profile.php?id=<?= urlencode($review->users_id) ?>"><?= htmlspecialchars($review->name, ENT_QUOTES, "UTF-8") ?></a>
            </h4>
            <p><i class="fas fa-star"></i><?= htmlspecialchars($review->rating, ENT_QUOTES, "UTF-8") ?></p>
        </div>
        <div class="col-md-12">
            <p class="comment-title">Comentário:</p>
            <p><?= nl2br(htmlspecialchars($review->review, ENT_QUOTES, "UTF-8")) ?></p>
        </div>
    </div>
</div>