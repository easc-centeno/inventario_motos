<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_moto'])) {
    $id_moto = $_POST['id_moto'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM motos WHERE id_moto = :id_moto");
        $stmt->execute([':id_moto' => $id_moto]);
        $moto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$moto) {
            die("<div class='error'>No se encontró la moto seleccionada.</div>");
        }
    } catch (PDOException $e) {
        die("<div class='error'>Error al obtener la moto: " . $e->getMessage() . "</div>");
    }
} else {
    die("<div class='error'>No se ha seleccionado ninguna moto.</div>");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guardar'])) {
    $id_moto = $_POST['id_moto'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];

    try {
        $stmt = $pdo->prepare("UPDATE motos SET marca = :marca, modelo = :modelo, ano = :ano WHERE id_moto = :id_moto");
        $stmt->execute([
            ':marca' => $marca,
            ':modelo' => $modelo,
            ':ano' => $ano,
            ':id_moto' => $id_moto
        ]);

        echo "<div class='success'>Moto actualizada correctamente.</div>";
    } catch (PDOException $e) {
        echo "<div class='error'>Error al actualizar la moto: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <a href="editar_moto.php">Regresar</a>
    <title>Editar Moto</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 50%;
            margin: auto;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background: #28a745;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Moto</h1>
        <form method="POST">
            <input type="hidden" name="id_moto" value="<?= htmlspecialchars($moto['id_moto']) ?>">
            
            <label>Marca:</label>
            <input type="text" name="marca" value="<?= htmlspecialchars($moto['marca']) ?>" required>
            
            <label>Modelo:</label>
            <input type="text" name="modelo" value="<?= htmlspecialchars($moto['modelo']) ?>" required>
            
            <label>Año:</label>
            <input type="number" name="ano" value="<?= htmlspecialchars($moto['ano']) ?>" required>
            
            <button type="submit" name="guardar">Guardar Cambios</button>
        </form>
       
    </div>
</body>
</html>

