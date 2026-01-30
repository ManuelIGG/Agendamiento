<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

if (!esAdmin()) {
    header('Location: ../reportes/dashboard.php');
    exit;
}

$id_usuario = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_usuario) {
    header('Location: listar-usuarios.php');
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = :id");
$stmt->execute([':id' => $id_usuario]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: listar-usuarios.php');
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-user-edit"></i> Editar Usuario</h1>
        <a href="listar-usuarios.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-usuario.php" method="POST" class="form">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nombre Completo *</label>
                        <input type="text" name="nombre" required value="<?php echo $usuario['nombre']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Correo Electrónico *</label>
                        <input type="email" name="correo" required value="<?php echo $usuario['correo']; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Nueva Contraseña (dejar vacío para mantener actual)</label>
                        <input type="password" name="contrasena" minlength="6" placeholder="Solo si deseas cambiarla">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tag"></i> Rol *</label>
                        <select name="rol" required>
                            <option value="administrador" <?php echo $usuario['rol'] === 'administrador' ? 'selected' : ''; ?>>Administrador</option>
                            <option value="vendedor" <?php echo $usuario['rol'] === 'vendedor' ? 'selected' : ''; ?>>Vendedor</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-toggle-on"></i> Estado *</label>
                    <select name="estado" required>
                        <option value="activo" <?php echo $usuario['estado'] === 'activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="inactivo" <?php echo $usuario['estado'] === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                    <a href="listar-usuarios.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>