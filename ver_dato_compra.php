<?php
require_once 'conexion.php';

error_reporting(E_ALL & ~E_DEPRECATED);

if (isset($_GET['nombre_pieza'])) {
    $nombre_pieza = $_GET['nombre_pieza'] . '%'; // Permite búsquedas parciales

    $sql = "SELECT * FROM compras WHERE nombre_pieza LIKE :nombre_pieza";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nombre_pieza', $nombre_pieza);

    try {
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Devolver resultados como JSON
        echo json_encode($resultados);
    } catch (PDOException $e) {
        echo json_encode(['error' => "Error en la consulta: " . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'No se proporcionó un nombre de pieza para la búsqueda.']);
}
?>
