<?php
declare(strict_types=1);
require_once 'includes/config.php';
require_once 'includes/database.php';

// Variabler som används senare
$errors = [];
$username = '';
$registration_success = isset($_GET['registered']) && $_GET['registered'] === 'success';

/// Hantera en post request
/// dvs en användare skickar data via formuläret
/// med HTTP POST-metoden

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // hämta ut datan ur formuläret
    $username = trim($_POST['username'] ?? '');    
    $password = $_POST['password'] ?? '';    

     // Validering
    if (empty($username)) {
        $errors[] = 'Användarnamn är obligatoriskt.';
    }
        if (empty($password)) {
        $errors[] = 'Lösenord är obligatoriskt.';
        }
    
    // Om inga valideringsfel, fortsätt med registreringen
    if (empty ($errors)) {  
        try {
        // hämta pdo    
        $pdo = connect_db();

         // hämta användaren från databasen
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch();

        // Verifiera lösenord – nästa steg!
        if ($user && password_verify($password, $user['password_hash'])) {
            // spara informationen att du är inloggad
            session_regenerate_id(true);  // Säkerhetsåtgärd mot session fixation
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // redirect till admin dashboard, inloggning lyckades – session kommer i nästa steg
                header('Location: admin/index.php');
                exit;
            } else {
                $errors[] = 'Felaktigt användarnamn eller lösenord.';
        }
        } catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            $errors[] = 'Databasfel. Kan inte logga in just nu.';
        }
    }
}
  
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logga in - Bokmalen</title>
    <!-- <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 8px; border: 1px solid #ccc; box-sizing: border-box;
        }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .error-messages { color: red; margin-bottom: 15px; }
        .error-messages ul { list-style: none; padding: 0; }
        .success-message { color: green; margin-bottom: 15px; }
    </style> -->
        <link rel="stylesheet" href="assets/css/main.css">

</head>

<body>

    <?php include "includes/nav.php" ?>

    <?php if ($registration_success): ?>
        <p class="success-message">Registreringen lyckades! Du kan nu logga in.</p>
    <?php endif; ?>

    <h1>Logga in</h1>    

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <strong>Inloggningen misslyckades:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="login.php" method="post">
        <div class="form-group">
            <label for="username">Användarnamn:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Lösenord:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Logga in</button>
    </form>

    <p>Har du inget konto? <a href="register.php">Registrera dig här</a>.</p>
</body>
</html>
