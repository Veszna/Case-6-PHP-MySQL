<?php
declare(strict_types=1);
require_once '../includes/config.php';

// skydda routern, det ska endast vara inloggade användare
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}
// hämta hem inloggad användares id
$logged_in_user_id = $_SESSION['user_id'];

// databas-kontakt
require_once '../includes/database.php';
// post -modell för att skapa ny post
require_once '../includes/Post.php';
$post_model = new Post(connect_db()); // själva kopplingen till DB för att kunna göra stegen i denna fil

// Variabler för formuläret
$errors = [];
$title = '';
$body = '';

// ta emot data från formuläret
// dvs. undersöka om requesten är POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $image = $_FILES['image'] ?? null;
    $image_path = null;

    // validera så att title och body ej är tomma
    if (empty($title)) {
        $errors[] = 'Titel är obligatoriskt.';
    }
    if (empty($body)) {
        $errors[] = 'Innehåll är obligatoriskt.';
    }

    // Bildhantering
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 7 * 1024 * 1024;  // 7 MB
        // dubbelkolla att filtypen är tillåten
        if (!in_array($image['type'], $allowed_types)) {
            $errors[] = 'Ogiltig filtyp. Endast JPG, PNG och GIF är tillåtna.';
        } elseif ($image['size'] > $max_size) {
            $errors[] = 'Filen är för stor. Maxstorlek är 7 MB.';
        } else {
            // förbereda för att flytta bilden till uploads-mappen
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION); // unika filnamn på servern, annars kan det bli krockar
            $unique_filename = uniqid('post_img_', true) . '.' . $file_extension;
            $destination = UPLOAD_PATH . $unique_filename;
            // flytta filen
            if (move_uploaded_file($image['tmp_name'], $destination)) {
                $image_path = 'uploads/' . $unique_filename;
            } else {
                $errors[] = 'Kunde inte ladda upp bilden. Kontrollera mapprättigheter.';
            }
        }
    } elseif ($image && $image['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Ett fel uppstod vid bilduppladdning. Felkod: ' . $image['error'];
    }

    // Om både title och body är ok så skapa en ny post med $post_model
    if (empty($errors)) {
        try {
            // skapa en post
            $post_model->create($logged_in_user_id, $title, $body, $image_path);
            // omdirigera till admin/index.php och lägg till created=success
            header('Location: index.php?created=success');
            exit;
            // fånga eventuella fel
        } catch (PDOException $e) {
            error_log("Create Post Error: " . $e->getMessage());
            $errors[] = 'Databasfel. Kan inte spara inlägg just nu.';
            // om uppladdningen gick bra men databasen misslyckas
            // kan vi ta bort filen för att inte lämna kvar oanvända bilder
            if ($image_path && file_exists(UPLOAD_PATH . basename($image_path))) {
                unlink(UPLOAD_PATH . basename($image_path));
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skapa nytt inlägg - Admin</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], textarea {
            width: 100%; padding: 8px; border: 1px solid #ccc; box-sizing: border-box;
        }
        textarea { min-height: 150px; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
        .error-messages { color: red; margin-bottom: 15px; }
        .error-messages ul { list-style: none; padding: 0; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Skapa nytt bokinlägg</h1>
    <?php if (!empty($errors)): ?>
    <div class="error-messages">
        <strong>Inlägget kunde inte sparas:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <p><a href="index.php">&laquo;Tillbaka till Admin Dashboard</a></p>

    <form action="create_post.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Titel:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
        </div>
        <div class="form-group">
            <label for="body">Innehåll:</label>
            <textarea id="body" name="body" required><?php echo htmlspecialchars($body); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Bild (valfritt, max 7 MB, JPG/PNG/GIF):</label>
            <input type="file" id="image" name="image" accept="image/jpeg, image/png, image/gif">
        </div>
        <button type="submit">Spara inlägg</button>
    </form>
</body>
</html>