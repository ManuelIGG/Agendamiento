
<!-- ============================================ -->
<!-- ARCHIVO: includes/footer.php -->
<!-- ============================================ -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> AraAgrícola - Sistema de Agendamiento v<?php echo VERSION; ?></p>
    </footer>
    
    <script src="<?php echo JS_URL; ?>validaciones.js"></script>
</body>
</html>
<script>
  const toggle = document.getElementById('navbarToggle');
  const collapse = document.getElementById('navbarMenu');

  if (toggle && collapse) {
    toggle.addEventListener('click', () => {
      const isOpen = collapse.classList.toggle('show');
      toggle.classList.toggle('open', isOpen);
    });
  }
</script>
