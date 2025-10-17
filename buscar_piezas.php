<?php
require_once 'conexion.php';

if (isset($_GET['tipo']) && isset($_GET['valor'])) {
    $tipo = $_GET['tipo'];
    $valor = $_GET['valor'];

    if ($tipo === 'pieza') {
        $sql = "SELECT id_pieza, nombre_pieza, cod_pieza FROM piezas WHERE nombre_pieza LIKE :valor OR cod_pieza LIKE :valor LIMIT 10";
    } elseif ($tipo === 'moto') {
        $sql = "SELECT id_moto, marca, modelo FROM motos WHERE marca LIKE :valor OR modelo LIKE :valor LIMIT 10";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':valor', "%$valor%", PDO::PARAM_STR);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($resultados as $resultado) {
        if ($tipo === 'pieza') {
            echo "<div onclick=\"seleccionarValor(document.getElementById('pieza'), '{$resultado['id_pieza']} - {$resultado['nombre_pieza']} ({$resultado['cod_pieza']})', 'pieza')\">{$resultado['nombre_pieza']} ({$resultado['cod_pieza']})</div>";
        } elseif ($tipo === 'moto') {
            echo "<div onclick=\"seleccionarValor(document.getElementById('moto'), '{$resultado['id_moto']} - {$resultado['marca']} {$resultado['modelo']}', 'moto')\">{$resultado['marca']} {$resultado['modelo']}</div>";
        }
    }
}
?>
