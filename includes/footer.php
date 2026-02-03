    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> AraAgrícola - Sistema de Agendamiento v<?php echo VERSION; ?></p>
        <p>Ing. Manuel Gomez</p>
    </footer>
    <style>
        .footer {
        text-align: center;
        padding: 15px 0;
        background-color: rgba(0, 0, 0, 0.6); /* fondo semitransparente */
        color: #fff;
        font-size: 14px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        position: relative;
        bottom: 0;
        width: 100%;
    }

    .footer p {
        margin: 5px 0;
    }
    </style>    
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
