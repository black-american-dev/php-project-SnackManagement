<?php
session_start();
require_once("connection.php"); 

function nettoyer($data) {
    return trim(htmlspecialchars($data));
}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = isset($_POST["email"]) ? nettoyer($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? nettoyer($_POST["password"]) : "";
    $error = [];

    if (empty($email)) {
        $error[] = "Le nom est requis.";
    }
    if (empty($password)) {
        $error[] = "Le mot de passe est requis.";
    }

    if (empty($error)) {
        $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email,$password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user["role"] == "admin") {
            $_SESSION['role'] = "admin";
            $_SESSION['email'] = $user['email'];
            $_SESSION['password'] = $user['password'];
            header("Location: client.php");
            exit;
        }elseif($user && $user["role"] == "client"){
            $_SESSION['role'] = "client";
            $_SESSION['email'] = $user['email'];
            $_SESSION['password'] = $user['password'];
            header("Location: client.php");
            exit;
        } else {
            $error[] = "Nom ou mot de passe incorrect.";
        }
    }
    if(!empty($error)) {
        $message = implode('|', $error);
        header("location:index.php?error=".urlencode($message));
        exit;
    }
}
?>