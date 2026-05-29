<?php
declare(strict_types=1);
require_once 'includes/config.php';
require_once 'includes/database.php';

// Variabler som används senare
$errors = [];
$username = '';
$email = '';

/// Hantera en post request
/// dvs en användare skickar data via formuläret
/// med HTTP POST-metoden

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // hämta ut datan ur formuläret
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

     // Validering
    if (empty($username)) {
    $errors[] = 'Användarnamn är obligatoriskt.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = 'Användarnamnet måste vara mellan 3 och 50 tecken.';
    } elseif (!preg_match('/^[a-zA-Z0-9_\-]+$/', $username)) {
    $errors[] = 'Användarnamnet får endast innehålla bokstäver, siffror, bindestreck och understreck.';
    }
    if (empty($email)) {
        $errors[] = 'E-post är obligatoriskt.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Ogiltig e-postadress.';
    }
    if (empty($password)) {
        $errors[] = 'Lösenord är obligatoriskt.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Lösenordet måste vara minst 6 tecken långt.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Lösenorden matchar inte.';
    }

    // Om inga valideringsfel, fortsätt med registreringen
    if (empty ($errors)) {  
        try {
        // hämta pdo    
        $pdo = connect_db();

         // Kolla om användarnamn eller e-post redan finns
        $stmt_check = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
        $stmt_check->bindParam(':username', $username);
        $stmt_check->bindParam(':email', $email);
        $stmt_check->execute();

        if ($stmt_check->fetch()) {
            $errors[] = 'Användarnamn eller e-postadress är redan registrerad.';
        } else {
            // hasha lösenordet
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            // create new user
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password_hash', $password_hash);

            if ($stmt->execute()) {
                // redirect till login.php
                header('Location: login.php?registered=success');
                exit();
            } else {
                 // om något går fel, meddela användaren
                $errors[] = 'Ett fel uppstod vid registrering. Försök igen.';
            }
        }
        } catch (PDOException $e) {
            error_log("Registration Error: " . $e->getMessage());
            $errors[] = 'Databasfel. Kan inte registrera användare just nu.';
         }
    }  
}
  
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrera dig - Bokmalen</title>
     <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>

    <?php include "includes/nav.php" ?>

    <div class="form-container">
    <h2 class="kotta-one-regular">Registrera nytt konto</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <strong>Registreringen misslyckades:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="register.php" method="post">
        <div class="form-group">
            <label for="username">Användarnamn:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
        </div>
        <div class="form-group">
            <label for="email">E-post:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        </div>
        <div class="form-group">
            <label for="password">Lösenord:</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="form-group">
            <label for="confirm_password">Bekräfta lösenord:</label>
            <input type="password" id="confirm_password" name="confirm_password">
        </div>
        <button type="submit">Registrera</button>
    </form>

    <p class="account">Har du redan ett konto? <a href="login.php">Logga in här</a>.</p>
    </div>
</body>
</html>
