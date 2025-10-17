<?php
require_once 'conexion.php';

if (isset($_GET['tipo']) && isset($_GET['valor'])) {
    $tipo = $_GET['tipo'];
    $valor = $_GET['valor'];

    if ($tipo === 'pieza') {
        $sql = "SELECT cod_pieza, nombre_pieza, existencia, precio_venta, precio_compra, tamano FROM piezas WHERE nombre_pieza LIKE :valor OR cod_pieza LIKE :valor LIMIT 10";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':valor', "%$valor%", PDO::PARAM_STR);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($resultados as $resultado) {
            echo "<div 
                onclick=\"seleccionarValor(
                    document.getElementById('pieza'), 
                    '{$resultado['cod_pieza']} | {$resultado['nombre_pieza']} | {$resultado['existencia']} | {$resultado['precio_venta']} | {$resultado['precio_compra']},| {$resultado['tamano']}', 
                    'pieza'
                )\"
                data-codigo='{$resultado['cod_pieza']}'
                data-nombre='{$resultado['nombre_pieza']}'
                data-existencia='{$resultado['existencia']}'
                data-precio-venta='{$resultado['precio_venta']}'
                data-precio-compra='{$resultado['precio_compra']}'
                data-tamano='{$resultado['tamano']}'
            >
                {$resultado['nombre_pieza']} ({$resultado['cod_pieza']})
            </div>";
        }
    } elseif ($tipo === 'moto') {
        $sql = "SELECT id_moto, marca, modelo FROM motos WHERE marca LIKE :valor OR modelo LIKE :valor LIMIT 10";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':valor', "%$valor%", PDO::PARAM_STR);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($resultados as $resultado) {
            echo "<div onclick=\"seleccionarValor(document.getElementById('moto'), '{$resultado['id_moto']} - {$resultado['marca']} {$resultado['modelo']}', 'moto')\">{$resultado['marca']} {$resultado['modelo']}</div>";
        }
    }
}
