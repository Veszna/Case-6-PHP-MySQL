<?php
declare(strict_types=1);
require_once "includes/config.php";
require_once "includes/database.php";
require_once "includes/Post.php";

$posts = [];
$fetch_error = null;

// Lagt in filtrering  för att visa inlägg av en viss user från boklistan
try {
    $post_model = new Post(connect_db());
    if (isset($_GET['user'])) {
        $user_id = (int) $_GET['user'];
        $posts = $post_model->showPostsByUser($user_id);
    } else {
        $posts = $post_model->showAll();
    }
} catch (PDOException $e) {
    error_log("Libray Page Error: " . $e->getMessage());
    $fetch_error = "Kunde inte hämta blogginlägg just nu. Försök igen senare.";
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bokmalen - lista</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <!-- <p>
        Installationen av applikationen är gjord. Du kan nu registrera dig :)
    </p> -->    
</head>

<body>
    <?php include "includes/nav.php" ?>

    <div class="list-container">    
    <?php if (isset($_GET['user']) && !empty($posts)) : ?>
        <h3 class="user-filter">
        Boktankar av <?= htmlspecialchars($posts[0]['username']); ?>
        </h3>
    <?php else : ?>
        <h2 class="kotta-one-regular">Välkommen till Bokmalen!</h2>
    <?php endif; ?>

    <?php if (isset($_GET['logged_out']) && $_GET['logged_out'] === 'success'): ?>
        <p class="success-message">Du har loggats ut.</p>
    <?php endif; ?>

    <?php if ($fetch_error): ?>
        <p class="error-message"><?php echo htmlspecialchars($fetch_error); ?></p>
    <?php elseif (empty($posts)): ?>
        <p>Det finns inga bokinlägg ännu.</p> 

    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <article class="post-summary">
                <?php if (!empty($post['image_path'])): ?>
                    <img src="<?php echo htmlspecialchars(BASE_URL . '/' . $post['image_path']); ?>"
                         alt="Inläggsbild" class="post-image-list">
                <?php endif; ?>
                <h2 class="merriweather-sans-h2"><?php echo htmlspecialchars($post['book']); ?></h2>
                <div class="post-meta">
                    Publicerad: <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?>
                    av <a href="library.php?user=<?= $post['user_id']; ?>"><?php echo htmlspecialchars($post['username']); ?></a>
                </div>
                <p class="text-content">
                    <?php
                    $summary = htmlspecialchars($post['review']);
                    if (strlen($summary) > 200) {
                        $summary = substr($summary, 0, 200) . '...';
                    }
                    echo nl2br($summary);
                    ?>
                </p>
                <a href="post.php?id=<?php echo $post['id']; ?>">Läs mer &raquo;</a>
                <div style="clear: both;"></div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</body>
</html>
