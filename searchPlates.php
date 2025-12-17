<?php
require_once("connection.php");

$input = $_GET["query"] ?? "";

if($input !== "") {
    $sql = "SELECT * FROM snacks WHERE name LIKE ?";
    $searchTerm = "$input%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$searchTerm]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $plates = [];
    foreach($result as $res) {
        $plates [] = $res["name"];
    }
    
    echo json_encode($plates);
}
?>