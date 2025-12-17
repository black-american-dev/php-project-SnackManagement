<?php
session_start();
require_once("connection.php");

function nettoyer($data) {
    return trim(htmlspecialchars($data));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST["email"]) ? nettoyer($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? nettoyer($_POST["password"]) : "";
    $username = isset($_POST["username"]) ? nettoyer($_POST["username"]) : "";
    $date = isset($_POST["date"]) ? nettoyer($_POST["date"]) : "";
    $genre = isset($_POST["genre"]) ? nettoyer($_POST["genre"]) : "";

    $error = [];

    if (empty($username)) {
        $error[] = "Le nom d'utilisateur est requis.";
    }
    if (empty($email)) {
        $error[] = "L'email est requis.";
    }
    if (empty($password)) {
        $error[] = "Le mot de passe est requis.";
    }
    if (empty($date)) {
        $error[] = "La date de naissance est requise.";
    }
    if (empty($genre)) {
        $error[] = "Le genre est requis.";
    }

    if (empty($error)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $error[] = "Ce nom d'utilisateur ou email existe déjà.";
        } else {
            $sql = "INSERT INTO users (username, email, password, genre, date_naissance) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $email, $password, $genre, $date]);
            $_SESSION["role"] = "client";
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            header("Location: client.php");
        exit;
        }
    }
    if(!empty($error)) {
        $message = implode("|",$error);
        header("location:signIn.php?errorSignIn=".urlencode($message));
    }
    
}
?>
