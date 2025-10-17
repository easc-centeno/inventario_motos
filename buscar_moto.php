<?php
include('conexion.php'); 

if (isset($_GET['q'])) {
    $search = $_GET['q'];
    $stmt = $pdo->prepare("SELECT * FROM motos WHERE marca LIKE ? OR modelo LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($result);
}
?>

