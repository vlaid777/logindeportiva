<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login - Sistema Académico</title>

  <!-- CSS externo -->
<link rel="stylesheet" href="css/styles.css">
<script src="js/script.js"></script>
<img src="img/foto1.jpg">


    <!-- PANEL LOGIN -->
    <div class="login">
      <div class="login-box">
        <!-- NAV DE PESTAÑAS -->
    <div class="tabs">
      <button class="tab-button active" data-tab="login">Login</button>
      <button class="tab-button" data-tab="recuperar">Recuperar contraseña</button>
      <button class="tab-button" data-tab="crear">Crear cuenta</button>
    </div>

    <!-- CONTENIDO DE LAS PESTAÑAS -->
    <div class="tab-content active" id="login">
      <h2>Bienvenido</h2>
      <p>Ingresa con tus credenciales institucionales</p>
      <input type="text" placeholder="Usuario" />
      <input type="password" placeholder="Contraseña" />
      <button>Iniciar sesión</button>
    </div>

    <div class="tab-content" id="recuperar">
      <h2>Recuperar contraseña</h2>
      <p>Ingresa tu correo para recibir el enlace de recuperación</p>
      <input type="email" placeholder="Correo electrónico" />
      <button>Enviar enlace</button>
    </div>

          <div class="tab-content" id="crear">
  <h2>Crear cuenta</h2>
  <p>Completa los datos para registrar una nueva cuenta</p>
  <form id="crearCuentaForm">
    <input type="text" name="nombre" placeholder="Nombre" required />
    <input type="text" name="apellido" placeholder="Apellido" required />
    <input type="text" name="cedula" placeholder="Cédula" required />
    <input type="email" name="correo" placeholder="Correo electrónico" required />
    <input type="password" name="password" placeholder="Contraseña" required />
    <input type="password" name="confirmar" placeholder="Confirmar contraseña" required />
    <select name="cargo" required>
      <option value="">Selecciona cargo</option>
      <option value="Director">Director</option>
      <option value="Administrativo">Administrativo</option>
      <option value="Docente">Docente</option>
    </select>
    <button type="submit">Registrarse</button>
    <div id="mensajeCrear" style="margin-top:10px; color:red;"></div>
  </form>
</div>
      </div>

      <!-- OLAS SUAVES -->
      <div class="wave-container">
        <div class="wave">
          <svg viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 30 C 30 50, 70 10, 100 30 L100 100 L0 100 Z"></path>
          </svg>
        </div>
        <div class="wave">
          <svg viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 40 C 25 60, 75 20, 100 40 L100 100 L0 100 Z"></path>
          </svg>
        </div>
        <div class="wave">
          <svg viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 35 C 20 55, 80 15, 100 35 L100 100 L0 100 Z"></path>
          </svg>
        </div>
        <div class="wave">
          <svg viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 25 C 30 45, 70 5, 100 25 L100 100 L0 100 Z"></path>
          </svg>
        </div>
      </div>
    </div>

    <!-- PANEL INFO -->
    <div class="info">
      <div class="info-content">
        <h1>Complejo Educativo del Talento Deportivo Lunardy Pulvett</h1>
        <p>
          Sistema diseñado para el control de notas, estudiantes, docentes y
          asignaturas, optimizando los procesos académicos dentro de la
          institución.
        </p>
      </div>
    </div>

  </div>

  <!-- DIVISOR ESTÉTICO -->
  <div class="divider" aria-hidden="true">
    <svg viewBox="0 0 40 240" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="dividerGrad" x1="0" x2="1">
          <stop offset="0" stop-color="#F2C100" />
          <stop offset="0.55" stop-color="#0F6B4A" />
          <stop offset="1" stop-color="#1E66B8" />
        </linearGradient>
      </defs>

      <rect x="12" y="0" width="16" height="240" rx="10" fill="url(#dividerGrad)" />
      <path d="M12 40 C 22 60, 22 120, 12 140" stroke="#fff" stroke-opacity="0.12" stroke-width="2" fill="none"/>
      <path d="M28 40 C 18 60, 18 120, 28 140" stroke="#fff" stroke-opacity="0.06" stroke-width="2" fill="none"/>
    </svg>
  </div>
  <script src="js/script.js"></script>
  <script src="js/script.js"></script>
  <script src="js/registro.js"></script>


</body>
</html>
