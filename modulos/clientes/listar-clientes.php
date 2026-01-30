<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$stmt = $conexion->query("
    SELECT c.*, z.nombre_zona
    FROM clientes c
    INNER JOIN zonas z ON c.id_zona = z.id_zona
    ORDER BY c.nombre_cliente
");
$clientes = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Clientes</h1>
        <a href="crear-cliente.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Cliente
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (count($clientes) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Zona</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td>#<?php echo $cliente['id_cliente']; ?></td>
                        <td><?php echo $cliente['nombre_cliente']; ?></td>
                        <td><?php echo $cliente['nombre_zona']; ?></td>
                        <td><?php echo $cliente['telefono']; ?></td>
                        <td><?php echo $cliente['direccion']; ?></td>
                        <td class="acciones">
                            <a href="editar-cliente.php?id=<?php echo $cliente['id_cliente']; ?>" class="btn-icon" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if (esAdmin()): ?>
                            <a href="eliminar-cliente.php?id=<?php echo $cliente['id_cliente']; ?>" class="btn-icon btn-delete" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-center">No hay clientes registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>