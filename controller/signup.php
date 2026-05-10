<?php
session_start();
require_once __DIR__ . "/config.php";

$nm = $ph = $ml = $er = '';

function motDePasseFort($pw) {
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $pw);
}

if (isset($_POST['bt'])) {

    $nm = trim($_POST['nm'] ?? '');
    $ph = trim($_POST['ph'] ?? '');
    $ml = trim($_POST['ml'] ?? '');
    $pw = $_POST['pw'] ?? '';
    $p2 = $_POST['p2'] ?? '';

    if (empty($nm) || empty($ph) || empty($ml) || empty($pw) || empty($p2)) {
        $er = "Tous les champs sont obligatoires";
    }
    elseif (!filter_var($ml, FILTER_VALIDATE_EMAIL)) {
        $er = "Email invalide";
    }
    elseif ($pw !== $p2) {
        $er = "Les mots de passe sont différents";
    }
    elseif (!motDePasseFort($pw)) {
        $er = "Mot de passe trop faible";
    } 
    else {

        // Vérifier si email existe
        $req = $db->prepare("SELECT user2_id FROM user WHERE user2_mail = ?");
        $req->execute([$ml]);

        if ($req->rowCount() > 0) {
            $er = "Email déjà utilisé";
        } else {

            // Hash mot de passe
            $hs = password_hash($pw, PASSWORD_DEFAULT);

            // Insertion
            $rq = $db->prepare("
                INSERT INTO user (user2_name, user2_phone, user2_mail, user2_pwd)
                VALUES (?, ?, ?, ?)
            ");
            $rq->execute([$nm, $ph, $ml, $hs]);

            // Session
            $_SESSION['user_id'] = $db->lastInsertId();
            $_SESSION['user_name'] = $nm;

            header("Location: dashboard.php");
            exit();
        }
    }
}
?>