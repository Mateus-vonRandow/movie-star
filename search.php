<?php
require_once("templates/header.php");
require_once("globals.php");
require_once("dao/MovieDAO.php");

// Dao dos filmes
$movieDao = new MovieDAO($conn, $BASE_URL);

// Resgata busca do usuario

$q = trim((string) filter_input(INPUT_GET, "query"));

$movies = $q === "" ? [] : $movieDao->findByTitle($q);

?>

<div id="main-container" class="container-fluid">
    <h2 class="section-title"> Você está buscando por: <span id="search" class="result"><?= htmlspecialchars($q, ENT_QUOTES, "UTF-8") ?></span> </h2>
    <p class="section-description">Resultados de busca retornados com base na sua pesquisa.</p>
    <div class="movies-container">
        <?php foreach ($movies as $movie): ?>
            <?php require("templates/movie_card.php") ?>
        <?php endforeach; ?>
        <?php if (count($movies) == 0): ?>
            <p class="empty-list">Não há filmes para esta busca, <a href="<?= $BASE_URL ?>">Voltar</a>.</p>
        <?php endif; ?>
    </div>
</div>


<?php
require_once("templates/footer.php");
?>