<?php
session_start();
require_once("connection.php");

function nettoyer($data) {
    return trim(htmlspecialchars($data));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = isset($_POST["name"]) ? nettoyer($_POST["name"]) : "";
    $id = isset($_POST["id"]) ? nettoyer($_POST["id"]) : "";
    $description = isset($_POST["description"]) ? nettoyer($_POST["description"]) : "";
    $prix = isset($_POST["prix"]) ? nettoyer($_POST["prix"]) : "";
    $error = [];

    if (empty($nom)) {
        $error['name'] = "Le nom est requis.";
    }
    if (empty($id)) {
        $error['id'] = "Le id est requis.";
    }
    if (empty($description)) {
        $error['description'] = "La description est requise.";
    }
    if (empty($prix) || !is_numeric($prix)) {
        $error['prix'] = "Le prix est invalide.";
    }

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $imageName = basename($_FILES["image"]["name"]);
        $targetDir = "photosINdatabse/";
        $targetFile = $targetDir . uniqid() . "_" . $imageName;
        $imageType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($imageType, $allowedTypes)) {
            $error['image'] = "Type d'image non supporté.";
        }

        if (empty($error)) {
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                $sql = "UPDATE snacks SET name = ? , description = ? , price = ? , image = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nom, $description, $prix, $targetFile, $id]);

                $_SESSION['successModify'] = true;
                header("Location: modify.php");
                exit();
            } else {
                $error['image'] = "Erreur lors de l'envoi de l'image.";
            }
        }
    } else {
        $error['image'] = "Veuillez sélectionner une image.";
    }

    if (!empty($error)) {
        $_SESSION['errorsModify'] = $error;
        header("Location: modify.php");
        exit();
    }
}

?>