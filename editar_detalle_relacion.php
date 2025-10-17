<?php
require_once 'conexion.php';

$mensaje = "";

// **Verificar si se recibe ID de relación**
if (isset($_POST['id_relacion'])) {
    $id_relacion = $_POST['id_relacion'];
} elseif (isset($_GET['id_relacion'])) {
    $id_relacion = $_GET['id_relacion'];
} else {
    die("ID de relación no válido.");
}

// **Obtener datos actuales de la relación**
$stmt = $pdo->prepare("SELECT pm.id_relacion, pm.ubicacion, pm.id_moto, 
                              p.id_pieza, p.nombre_pieza, p.cod_pieza, 
                              m.marca, m.modelo 
                       FROM piezas_motos pm
                       INNER JOIN piezas p ON pm.id_pieza = p.id_pieza
                       INNER JOIN motos m ON pm.id_moto = m.id_moto
                       WHERE pm.id_relacion = :id_relacion");
$stmt->execute(['id_relacion' => $id_relacion]);
$relacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$relacion) {
    die("No se encontró la relación de pieza-moto.");
}

// **Obtener todas las motos disponibles para el cambio**
$motosStmt = $pdo->query("SELECT id_moto, marca, modelo FROM motos ORDER BY marca, modelo");
$motos = $motosStmt->fetchAll(PDO::FETCH_ASSOC);

// **Actualizar la relación si se envía el formulario**
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $nueva_ubicacion = $_POST['ubicacion'];
    $nueva_moto = $_POST['id_moto'];

    $updateStmt = $pdo->prepare("UPDATE piezas_motos SET ubicacion = :ubicacion, id_moto = :id_moto WHERE id_relacion = :id_relacion");
    $updateStmt->execute([
        'ubicacion' => $nueva_ubicacion, 
        'id_moto' => $nueva_moto, 
        'id_relacion' => $id_relacion
    ]);

    $mensaje = "Relación actualizada con éxito.";
    $relacion['ubicacion'] = $nueva_ubicacion;
    $relacion['id_moto'] = $nueva_moto;

    // **Actualizar los datos de la moto seleccionada**
    foreach ($motos as $moto) {
        if ($moto['id_moto'] == $nueva_moto) {
            $relacion['marca'] = $moto['marca'];
            $relacion['modelo'] = $moto['modelo'];
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Detalle de Relación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input, select, button {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            color: green;
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
        }
        a {
            text-align: center;
            display: block;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Relación de Pieza y Moto</h2>
<a href="editar_relacion_moto.php">Regresar</a>
    <?php if ($mensaje): ?>
        <p class="message"><?= $mensaje ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="id_relacion" value="<?= htmlspecialchars($relacion['id_relacion']) ?>">

        <label for="cod_pieza">Código de Pieza:</label>
        <input type="text" id="cod_pieza" value="<?= htmlspecialchars($relacion['cod_pieza']) ?>" disabled><br>

        <label for="nombre_pieza">Nombre de Pieza:</label>
        <input type="text" id="nombre_pieza" value="<?= htmlspecialchars($relacion['nombre_pieza']) ?>" disabled><br>

        <label for="ubicacion">Ubicación:</label>
        <input type="text" id="ubicacion" name="ubicacion" value="<?= htmlspecialchars($relacion['ubicacion']) ?>" required><br>

        <label for="id_moto">Seleccionar Moto:</label>
        <select id="id_moto" name="id_moto" required>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= $moto['id_moto'] ?>" <?= $moto['id_moto'] == $relacion['id_moto'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($moto['marca']) . " - " . htmlspecialchars($moto['modelo']) ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit" name="actualizar">Actualizar</button>
    </form>

    
</div>

</body>
</html>
