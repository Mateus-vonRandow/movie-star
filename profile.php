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

<div id="main-container" class="container-fluid profile-page public-profile-page">
    <div class="profile-content">
        <section class="profile-card public-profile-card">
            <div class="public-profile-header">
                <div id="profile-image-container" class="public-profile-avatar">
                    <img
                        src="<?= $BASE_URL ?>img/users/<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Foto de perfil de <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"
                        class="profile-avatar">
                </div>
                <div class="public-profile-details">
                    <p class="public-profile-eyebrow">Perfil de usuário</p>
                    <h1 class="profile-title"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h1>
                    <h2 class="public-profile-section-title">Sobre:</h2>
                    <?php if (!empty($userData->bio)) : ?>
                        <p class="public-profile-bio"><?= htmlspecialchars($userData->bio, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php else: ?>
                        <p class="public-profile-bio public-profile-bio-empty">O usuário ainda não adicionou uma biografia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="public-profile-movies">
            <div class="public-profile-movies-heading">
                <div>
                    <p class="public-profile-eyebrow">Contribuições</p>
                    <h2 class="public-profile-section-title">Filmes enviados</h2>
                </div>
                <span class="public-profile-movie-count"><?= count($userMovies) ?> <?= count($userMovies) === 1 ? "filme" : "filmes" ?></span>
            </div>
            <div class="profile-movies-container">
                <?php foreach ($userMovies as $movie): ?>
                    <?php require("templates/movie_card.php"); ?>
                <?php endforeach; ?>
                <?php if (count($userMovies) === 0): ?>
                    <p class="public-profile-empty">O usuário ainda não enviou nenhum filme.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<?php
require_once("templates/footer.php");
?>