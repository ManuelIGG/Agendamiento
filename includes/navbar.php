<nav class="navbar">
  <div class="navbar-container">
    <div class="navbar-brand">
      <a href="<?php echo BASE_URL; ?>modulos/reportes/dashboard.php" class="navbar-logo">
        <i class="fas fa-calendar-check" style="margin-right: 8px; color: white;"></i>
        <img src="https://araragricola.com/wp-content/uploads/2025/03/logo-arar-ultimo-web1.png" alt="Arar Agrícola" class="logo-img">
      </a>
    </div>

    <!-- Botón hamburguesa (visible en pantallas pequeñas) -->
    <button id="navbarToggle" class="navbar-toggle" aria-expanded="false" aria-controls="navbarMenu" aria-label="Abrir menú">
      <span class="hamburger"><span></span><span></span><span></span></span>
    </button>

    <!-- Menú principal -->
    <div id="navbarMenu" class="navbar-collapse">
      <ul class="navbar-menu">
        <li><a href="<?php echo BASE_URL; ?>modulos/reportes/dashboard.php"><i class="fas fa-home"></i> Inicio</a></li>
        <li><a href="<?php echo BASE_URL; ?>modulos/citas/calendario.php"><i class="fas fa-calendar-alt"></i> Calendario</a></li>
        <li><a href="<?php echo BASE_URL; ?>modulos/citas/listar-citas.php"><i class="fas fa-list"></i> Citas</a></li>
        <li><a href="<?php echo BASE_URL; ?>modulos/clientes/listar-clientes.php"><i class="fas fa-users"></i> Clientes</a></li>

        <?php if (esAdmin()): ?>
        <li><a href="<?php echo BASE_URL; ?>modulos/usuarios/listar-usuarios.php"><i class="fas fa-user-cog"></i> Usuarios</a></li>
        <li><a href="<?php echo BASE_URL; ?>modulos/zonas/listar-zonas.php"><i class="fas fa-map-marked-alt"></i> Zonas</a></li>
        <?php endif; ?>
      </ul>

      <div class="navbar-user">
        <span class="navbar-user-name"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['nombre']; ?></span>
        <a href="<?php echo BASE_URL; ?>modulos/auth/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
      </div>
    </div>
  </div>
</nav>
