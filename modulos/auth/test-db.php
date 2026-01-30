<?php
require_once __DIR__ . '/../../config/conexion.php';

try {
    $query = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $query->fetchAll();

    echo "<pre>";
    print_r($usuarios);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Error en la consulta: " . $e->getMessage();
}
?>
