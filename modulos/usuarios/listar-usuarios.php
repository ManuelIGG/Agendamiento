<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!esAdmin()) {
    header('Location: ../reportes/dashboard.php');
    exit;
}

$stmt = $conexion->query("SELECT * FROM usuarios ORDER BY nombre");
$usuarios = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-users-cog"></i> Usuarios del Sistema</h1>
        <a href="crear-usuario.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Nuevo Usuario
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (count($usuarios) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td>#<?php echo $usuario['id_usuario']; ?></td>
                        <td><?php echo $usuario['nombre']; ?></td>
                        <td><?php echo $usuario['correo']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $usuario['rol'] === 'administrador' ? 'primary' : 'secondary'; ?>">
                                <?php echo ucfirst($usuario['rol']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $usuario['estado'] === 'activo' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($usuario['estado']); ?>
                            </span>
                        </td>
                        <td class="acciones">
                            <a href="editar-usuario.php?id=<?php echo $usuario['id_usuario']; ?>" class="btn-icon" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($usuario['id_usuario'] != $_SESSION['id_usuario']): ?>
                            <a href="eliminar-usuario.php?id=<?php echo $usuario['id_usuario']; ?>" class="btn-icon btn-delete" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-center">No hay usuarios registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>