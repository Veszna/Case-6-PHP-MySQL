<?php
declare(strict_types=1);
require_once '../includes/config.php'; // återupptar sessionen

// Om ej user_id - tillbaka till Login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// sparar undan den inloggades ID och username
$logged_in_user_id = $_SESSION['user_id'];
$logged_in_username = $_SESSION['username'];  // för att visa "Inloggad som ..."

// vi kontaktar även databasen 
require_once '../includes/database.php';
require_once '../includes/Post.php'; // visa inlogg admins egna posts

$posts = [];
$fetch_error = null;
$success_message = null;
$post_model = new Post(connect_db());


// status-meddelande som vi visar efter utförd handling
if (isset($_GET['created']) && $_GET['created'] === 'success') {
    $success_message = "Nytt inlägg skapat!";
} elseif (isset($_GET['updated']) && $_GET['updated'] === 'success') {
    $success_message = "Inlägg uppdaterat!";
} elseif (isset($_GET['deleted']) && $_GET['deleted'] === 'success') {
    $success_message = "Inlägg raderat!";
}

try {
    // hämta alla posts från given användare
    $posts = $post_model->showAllByUser($logged_in_user_id);
} catch (PDOException $e) {
    error_log("Admin Index Error: " . $e->getMessage());
    $fetch_error = "Kunde inte hämta dina blogginlägg just nu.";
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bokmalen</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
<div class="admin-layout">

    <?php include '../includes/admin-sidebar.php'; ?>

    <main class="dashboard-content">
   

    <!-- <h1>Bokmalen</h1> -->
    <h2 class="kotta-one-regular">Välkommen, <?php echo htmlspecialchars($logged_in_username); ?>!</h2>

    <?php if ($success_message): ?>
        <p class="success-message"><?php echo htmlspecialchars($success_message); ?></p>
    <?php endif; ?>

        <h2 class="merriweather-sans-h2">Dina böcker</h2>
        <a href = "create_post.php"><button class="add">Lägg till bok</button></a>

    <?php if ($fetch_error): ?>
        <p class="error-message"><?php echo htmlspecialchars($fetch_error); ?></p>
    <?php elseif (empty($posts)): ?>
        <p>Du har inte skapat några inlägg ännu.</p>
    <?php else: ?>        
        <table>
            <thead>
                <tr>
                    <th>Titel och författare</th>
                    <th>Skapad</th>
                    <th>Senast ändrad</th>
                    <th>Åtgärder</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($post['book']); ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($post['updated_at'])); ?></td>
                        <td>
                            <div class="action-icons">
                            <a href="../post.php?id=<?= $post['id']; ?>" class="action-icon" title="Visa">
                            <i class="fa-solid fa-eye"></i></a>
                            <a href="edit_post.php?id=<?= $post['id']; ?>" class="action-icon" title="Redigera">
                            <i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="delete_post.php" method="post" style="display: inline;"
                                 onsubmit="return confirm('Är du säker på att du vill radera detta inlägg?');">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <button type="submit" class="delete-btn" title="Radera">
                                <i class="fa-solid fa-trash"></i></button>
                            </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    </main>
</div>
</body>
</html>
