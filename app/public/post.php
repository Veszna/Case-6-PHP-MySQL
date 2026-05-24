<?php
declare(strict_types=1);
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once "includes/Post.php";

$post_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$post = null;
$fetch_error = null;

//kontrollera om giltigt post id
if ($post_id === false || $post_id <= 0) {
    $fetch_error = "Ogiltigt inläggs-ID.";
} else {
    try {
        $post_model = new Post(connect_db());
        $post = $post_model->showOne($post_id);
        if (!$post) {
            $fetch_error = "Inlägget hittades inte.";
        }
    } catch (PDOException $e) {
        error_log("View Post Error (ID: $post_id): " . $e->getMessage());
        $fetch_error = "Kunde inte hämta blogginlägget just nu.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post ? htmlspecialchars($post['book']) : 'Inlägg'; ?> - Bokmalen</title>
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
    <?php include "includes/nav.php" ?>

   <!-- Vi kollar om vi har felmeddelande -->
    <?php if ($fetch_error): ?>
        <p class="error-message"><?php echo htmlspecialchars($fetch_error); ?></p>
    <?php elseif ($post): ?>
        <!-- annars så visar vi upp -->
         <div class="post-container">
        <article class="post-content">
                <h2 class="merriweather-sans-h2"><?php echo htmlspecialchars($post['book']); ?></h1>
                <div class="post-meta">
                    Publicerad: <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?>
                    av <a href="library.php?user=<?= $post['user_id']; ?>"><?php echo htmlspecialchars($post['username']); ?></a>
                    <?php if ($post['created_at'] !== $post['updated_at']): ?>
                        (Senast ändrad: <?php echo date('Y-m-d H:i', strtotime($post['updated_at'])); ?>)
                    <?php endif; ?>
                </div>
                <?php if (!empty($post['image_path'])): ?>
                    <img src="<?php echo htmlspecialchars(BASE_URL . '/' . $post['image_path']); ?>"
                        alt="<?php echo htmlspecialchars($post['book']); ?>" class="post-image-full">
             <?php endif; ?>
             <div class="text-content"><?php echo nl2br(htmlspecialchars($post['review'])); ?></div>
        </article>
        <p><a href="library.php">&laquo; Tillbaka till alla inlägg</a></p>
        </div>
    <?php endif; ?>
</body>
</html>