<?php
// pedido.php - Mostrar piezas según la existencia seleccionada y tamaño ingresado
require 'conexion.php';

// Obtener valores del formulario con validación
$existencia_min = isset($_POST['existencia_min']) && is_numeric($_POST['existencia_min']) ? (int)$_POST['existencia_min'] : 1;
$existencia_max = isset($_POST['existencia_max']) && is_numeric($_POST['existencia_max']) ? (int)$_POST['existencia_max'] : 15;
$tamano = isset($_POST['tamano']) ? trim($_POST['tamano']) : '';

// Asegurar que los valores tengan sentido lógico
if ($existencia_min > $existencia_max) {
    $temp = $existencia_min;
    $existencia_min = $existencia_max;
    $existencia_max = $temp;
}

try {
    // Consulta SQL con filtro de existencia y tamaño si se proporciona
    $sql = "SELECT nombre_pieza, cod_pieza, descripcion, tamano, existencia FROM piezas WHERE existencia BETWEEN :existencia_min AND :existencia_max";
    if (!empty($tamano)) {
        $sql .= " AND tamano LIKE :tamano";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':existencia_min', $existencia_min, PDO::PARAM_INT);
    $stmt->bindParam(':existencia_max', $existencia_max, PDO::PARAM_INT);
    if (!empty($tamano)) {
        $tamano = '%' . $tamano . '%';
        $stmt->bindParam(':tamano', $tamano, PDO::PARAM_STR);
    }

    $stmt->execute();
    $piezas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piezas con Existencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Filtrar Piezas por Existencia</h2>

    <!-- Formulario para seleccionar el rango de existencias y el tamaño -->
    <form method="post" action="pedido.php">
        <div class="row mb-3">
            <div class="col-sm-3">
                <label for="existencia_min" class="form-label">Existencia Mínima</label>
                <input type="number" name="existencia_min" id="existencia_min" class="form-control" min="0" value="<?php echo $existencia_min; ?>">
            </div>
            <div class="col-sm-3">
                <label for="existencia_max" class="form-label">Existencia Máxima</label>
                <input type="number" name="existencia_max" id="existencia_max" class="form-control" min="0" value="<?php echo $existencia_max; ?>">
            </div>
            <div class="col-sm-4">
                <label for="tamano" class="form-label">Marca (Opcional)</label>
                <input type="text" name="tamano" id="tamano" class="form-control" placeholder="Ingrese una marca" value="<?php echo htmlspecialchars($tamano); ?>">
            </div>
            <div class="col-sm-2 mt-4">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </div>
    </form>

    <!-- Tabla de piezas -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Código</th>
                <th>Descripción</th>
                <th>Tamaño</th>
                <th>Existencia</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($piezas) > 0): ?>
                <?php foreach ($piezas as $pieza): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pieza['nombre_pieza']); ?></td>
                        <td><?php echo htmlspecialchars($pieza['cod_pieza']); ?></td>
                        <td><?php echo htmlspecialchars($pieza['descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($pieza['tamano']); ?></td>
                        <td class="text-center fw-bold text-danger"><?php echo $pieza['existencia']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No hay piezas en el rango seleccionado o con ese tamaño.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="otros.php" class="btn btn-primary">Volver</a>
</body>
</html>

