<?php 
session_start();
require_once __DIR__ . "/config.php";

$error = '';

if(isset($_POST['btn'])){
    $email = trim($_POST['email'] ?? '');
    $pwd   = $_POST['pwd'] ?? '';

    if(empty($email) || empty($pwd)){
        $error = "Tous les champs sont obligatoires";
    } else {

        $stmt = $db->prepare("SELECT * FROM user WHERE user2_mail = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // ✅ Vérification mot de passe sécurisée
       if($user && $pwd === $user['user2_pwd']){
            
            $_SESSION['user_id'] = $user['user2_id'];
            $_SESSION['user_name'] = $user['user2_name'];
            $_SESSION['user_phone'] = $user['user2_phone'];
            $_SESSION['user_mail'] = $user['user2_mail'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Email ou mot de passe incorrect";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Connexion</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email"
        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>

    <br><br>

    <input type="password" name="pwd" placeholder="Mot de passe" required>

    <br><br>

    <button type="submit" name="btn">Se connecter</button>
</form>

<?php if($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>
    Pas de compte ? <a href="signup.php">S'inscrire</a>
</p>

</body>
</html>