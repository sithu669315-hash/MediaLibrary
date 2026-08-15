<?php
require BASE_PATH . '/view/layout/header.php';
require_once BASE_PATH . '/inc/CustomPath.php';
?>

<main class="wrapper home-page">

    <div class="home-heading">
        <span class="home-eyebrow">RECOMMENDED</span>

        <h1>May we suggest something?</h1>

        <p>
            Discover something interesting from your personal media collection.
        </p>
    </div>

    <ul class="catalog home-catalog">
        <?php foreach ($random as $item): ?>
            <?= ItemView::render($item); ?>
        <?php endforeach; ?>
    </ul>

</main>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>