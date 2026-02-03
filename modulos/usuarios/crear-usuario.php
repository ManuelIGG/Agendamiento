<?php
// PRIMERO: Iniciar sesión y validar
session_start();
require_once '../../config/conexion.php';
require_once '../../includes/funciones.php';

// Validar que sea admin ANTES de cargar el header
if (!esAdmin()) {
    header('Location: ../reportes/dashboard.php');
    exit;
}

// DESPUÉS: Cargar header y navbar
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-user-plus"></i> Nuevo Usuario</h1>
        <a href="listar-usuarios.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="procesar-usuario.php" method="POST" class="form">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nombre Completo *</label>
                        <input type="text" name="nombre" required placeholder="Juan Pérez">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Correo Electrónico *</label>
                        <input type="email" name="correo" required placeholder="usuario@araagricola.com">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Contraseña *</label>
                        <input type="password" name="contrasena" required minlength="6" placeholder="Mínimo 6 caracteres">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tag"></i> Rol *</label>
                        <select name="rol" required>
                            <option value="">Selecciona un rol</option>
                            <option value="administrador">Administrador</option>
                            <option value="vendedor">Vendedor</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-toggle-on"></i> Estado *</label>
                    <select name="estado" required>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Crear Usuario
                    </button>
                    <a href="listar-usuarios.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>