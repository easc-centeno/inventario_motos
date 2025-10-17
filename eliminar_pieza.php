<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eliminar']) && isset($_POST['id_pieza'])) {
    $id_pieza = $_POST['id_pieza'];

    try {
        $query = "DELETE FROM piezas WHERE id_pieza = :id_pieza";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id_pieza', $id_pieza, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "<script>alert('Pieza eliminada correctamente.'); window.location.href = 'editar_pieza.php';</script>";
        } else {
            echo "<script>alert('Error al eliminar la pieza.'); window.location.href = 'editar_pieza.php';</script>";
        }
    } catch (PDOException $e) {
        die('Error al eliminar la pieza: ' . $e->getMessage());
    }
} else {
    echo "<script>alert('No se ha seleccionado ninguna pieza.'); window.location.href = 'editar_pieza.php';</script>";
}
?>
