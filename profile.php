<?php
require_once("templates/header.php");

require_once("dao/UserDAO.php");
require_once("models/User.php");
require_once("globals.php");
require_once("dao/MovieDAO.php");

$user = new User();
$userDao = new UserDAO($conn, $BASE_URL);
$movieDao = new MovieDAO($conn, $BASE_URL);

// Receber id do usuario
$id = filter_input(INPUT_GET, "id");

if(empty($id)) {

    if(!empty($userData->id)) {

        $id = $userData->id;

    } else {

        $message->setMessage("Usuário não encontrado!", "error", "index.php");

    }
    


} else {

    $userData = $userDao->findById($id);

    //Se nao encontrar usuario
    if(!$userData) {

        $message->setMessage("Usuário não encontrado!", "error", "index.php");
    }

}

$fullName = $user->getFullName($userData);
$profileImage = empty($userData->image) ? "user.png" : $userData->image;


// Filmes que o usuario adicionou
$userMovies = $movieDao->getMoviesByUserId($id);

?>

<div id="main-container" class="container-fluid">
    <div class="col-md-8 offset-md-2">
        <div class="row profile-container">
            <div class="col-md-12">
                <h1 class="page-title"><?= $fullName ?></h1>
                <div id="profile-image-container" style="background-image: url('<?= $BASE_URL ?>/img/users/<?= $profileImage ?>');"></div>
                <h3 class="about-title">Sobre:</h3>
                <?php if(!empty($userData->bio)) : ?>
                    <p class="profile-description"><?= $userData->bio; ?></p>
                <?php else: ?>
                    <p class="profile-description">O usuário não adicionou uma biografia.</p>
                <?php endif; ?>
            </div>
            <div class="col-md-12 added-movies-container">
                <h3>Filmes que enviou:</h3>
                <?php foreach($userMovies as $movie): ?>
                    <?php require("templates/movie_card.php"); ?>
                <?php endforeach; ?>
                <?php if(count($userMovies) === 0): ?>
                    <p class="empty-list">O usuário ainda não enviou nenhum filme.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
require_once("templates/footer.php");
?>