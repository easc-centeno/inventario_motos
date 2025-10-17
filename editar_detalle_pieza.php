<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pieza'])) {
    $id_pieza = $_POST['id_pieza'];

    if (isset($_POST['nombre_pieza'], $_POST['cod_pieza'], $_POST['descripcion'], $_POST['tamano'],$_POST['tamano_fuera'],$_POST['tamano_dentro'], $_POST['material'], $_POST['color'], $_POST['precio_venta'], $_POST['precio_compra'], $_POST['existencia'], $_POST['ubicacion_inventario'])) {
        $nombre_pieza = trim($_POST['nombre_pieza']);
        $cod_pieza = trim($_POST['cod_pieza']);
        $descripcion = trim($_POST['descripcion']);
        $tamano = trim($_POST['tamano']);
         $tamano_fuera = trim($_POST['tamano_fuera']);
          $tamano_dentro = trim($_POST['tamano_dentro']);
        $material = trim($_POST['material']);
        $color = trim($_POST['color']);
        $precio_venta = floatval($_POST['precio_venta']);
        $precio_compra = floatval($_POST['precio_compra']);
        $existencia = intval($_POST['existencia']);
        $ubicacion_inventario = trim($_POST['ubicacion_inventario']);

        try {
            $query = "UPDATE piezas 
                      SET nombre_pieza = :nombre_pieza,
                          cod_pieza = :cod_pieza,
                          descripcion = :descripcion,
                          tamano = :tamano,
                          tamano_fuera = :tamano_fuera,
                          tamano_dentro = :tamano_dentro,
                          material = :material,
                          color = :color,
                          precio_venta = :precio_venta,
                          precio_compra = :precio_compra,
                          existencia = :existencia,
                          ubicacion_inventario = :ubicacion_inventario
                      WHERE id_pieza = :id_pieza";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':nombre_pieza', $nombre_pieza);
            $stmt->bindParam(':cod_pieza', $cod_pieza);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':tamano', $tamano);
            $stmt->bindParam(':tamano_fuera', $tamano_fuera);
            $stmt->bindParam(':tamano_dentro', $tamano_dentro);
            $stmt->bindParam(':material', $material);
            $stmt->bindParam(':color', $color);
            $stmt->bindParam(':precio_venta', $precio_venta);
            $stmt->bindParam(':precio_compra', $precio_compra);
            $stmt->bindParam(':existencia', $existencia);
            $stmt->bindParam(':ubicacion_inventario', $ubicacion_inventario);
            $stmt->bindParam(':id_pieza', $id_pieza, PDO::PARAM_INT);

            $mensaje = $stmt->execute() ? "¡Pieza actualizada con éxito!" : "Error al actualizar la pieza.";
        } catch (PDOException $e) {
            die('Error en la consulta: ' . $e->getMessage());
        }
    } else {
        $mensaje = "Por favor, completa todos los campos antes de guardar.";
    }
} else {
    $mensaje = "No se recibió un ID de pieza válido.";
}

if (isset($id_pieza)) {
    $query = "SELECT * FROM piezas WHERE id_pieza = :id_pieza";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id_pieza', $id_pieza, PDO::PARAM_INT);
    $stmt->execute();
    $pieza = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$pieza) {
        die("No se encontró la pieza seleccionada.");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pieza</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 20px auto; background-color: #f4f4f4; padding: 20px; border-radius: 10px; }
        h1 { text-align: center; }
        form { display: flex; flex-direction: column; gap: 10px; }
        label { font-weight: bold; }
        input { padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        .mensaje { text-align: center; color: green; }
        .volver { display: block; text-align: center; margin-top: 10px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Editar Pieza</h1>
    <a href="editar_pieza.php">Regresar</a>
    <?php if (isset($mensaje)): ?>
        <p class="mensaje"> <?= htmlspecialchars($mensaje); ?> </p>
    <?php endif; ?>

    <?php if (isset($pieza)): ?>
        <form method="POST">
            <input type="hidden" name="id_pieza" value="<?= htmlspecialchars($pieza['id_pieza']); ?>">
            <label>Nombre de Pieza:</label>
            <input type="text" name="nombre_pieza" value="<?= htmlspecialchars($pieza['nombre_pieza']); ?>" required>
            <label>Código de Pieza:</label>
            <input type="text" name="cod_pieza" value="<?= htmlspecialchars($pieza['cod_pieza']); ?>" required>
            <label>Descripción:</label>
            <input type="text" name="descripcion" value="<?= htmlspecialchars($pieza['descripcion']); ?>">
            <label>Marca:</label>
            <input type="text" name="tamano" value="<?= htmlspecialchars($pieza['tamano']); ?>">
            <label>Tamaño_afuera:</label>
            <input type="text" name="tamano_fuera" value="<?= htmlspecialchars($pieza['tamano_fuera']); ?>">
            <label>Tamaño_dentro:</label>
            <input type="text" name="tamano_dentro" value="<?= htmlspecialchars($pieza['tamano_dentro']); ?>">
            <label>Material:</label>
            <input type="text" name="material" value="<?= htmlspecialchars($pieza['material']); ?>">
            <label>Color:</label>
            <input type="text" name="color" value="<?= htmlspecialchars($pieza['color']); ?>">
            <label>Precio Venta:</label>
            <input type="number" step="0.01" name="precio_venta" value="<?= htmlspecialchars($pieza['precio_venta']); ?>" required>
            <label>Precio Compra:</label>
            <input type="number" step="0.01" name="precio_compra" value="<?= htmlspecialchars($pieza['precio_compra']); ?>" required>
            <label>Existencia:</label>
            <input type="number" name="existencia" value="<?= htmlspecialchars($pieza['existencia']); ?>" required>
            <label>Ubicación en Inventario:</label>
            <input type="text" name="ubicacion_inventario" value="<?= htmlspecialchars($pieza['ubicacion_inventario']); ?>">
            <button type="submit">Guardar Cambios</button>
        </form>
    <?php endif; ?>
</body>
</html>

