<?php
// dashboard.php (UI ONLY)
// Sin funcionalidad: solo maquetado/diseño.
// NO usar nombre/correo real:
$usuario = "Usuario";
$email = "correo@ejemplo.com";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillMapAI · Dashboard</title>

  <link rel="stylesheet" href="css/style3.css?v=999">
</head>

<body class="page--dashboard app--dark">
  <div class="layout">

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
      <div class="sidebar__brand">
        <!-- Icono tipo style7 -->
        <div class="brand__icon" aria-hidden="true">⚡</div>

        <div class="brand__text">
          <div class="brand__name">SkillMapAI</div>
          <div class="brand__tag">Potencia tu carrera</div>
        </div>
      </div>

      <!-- ✅ Iconos en texto (NO SVG) -->
      <nav class="sidebar__nav">
        <a class="nav__item is-active" href="dashboard.php">
          <span class="nav__icon" aria-hidden="true">▦</span>
          <span class="nav__label">Dashboard</span>
        </a>

        <a class="nav__item" href="perfil.php">
          <span class="nav__icon" aria-hidden="true">◉</span>
          <span class="nav__label">Mi Perfil</span>
        </a>

        <a class="nav__item" href="skill_gap.php">
          <span class="nav__icon" aria-hidden="true">◎</span>
          <span class="nav__label">Skill Gap</span>
        </a>

        <a class="nav__item" href="ruta_ia.php">
          <span class="nav__icon" aria-hidden="true">✦</span>
          <span class="nav__label">Ruta IA</span>
        </a>

        <a class="nav__item" href="tendencias.php">
          <span class="nav__icon" aria-hidden="true">↗︎</span>
          <span class="nav__label">Tendencias</span>
        </a>
      </nav>

      <div class="sidebar__footer">
        <div class="userchip">
          <div class="userchip__avatar"><?= strtoupper(substr($usuario, 0, 1)) ?></div>
          <div class="userchip__meta">
            <div class="userchip__name"><?= htmlspecialchars($usuario) ?></div>
            <div class="userchip__mail"><?= htmlspecialchars($email) ?></div>
          </div>
        </div>

        <a class="logout" href="logout.php">
          <span class="logout__icon" aria-hidden="true">⟵</span>
          <span>Cerrar sesión</span>
        </a>
      </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <main class="main">

      <header class="pageheader">
        <div class="pageheader__left">
          <h1 class="pageheader__title">Hola, <?= htmlspecialchars($usuario) ?></h1>
          <p class="pageheader__subtitle">Define tu meta profesional para comenzar</p>
        </div>

        <div class="pageheader__right">
          <a href="perfil.php" class="btn btn--primary">
            <span class="btn__icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4 11.5-11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              </svg>
            </span>
            Actualizar Perfil
          </a>
        </div>
      </header>

      <!-- TODO TU CONTENIDO MAIN SE QUEDA IGUAL -->
      <!-- TOP STATS -->
      <section class="grid grid--4">
        <article class="card stat">
          <div class="stat__head">
            <div class="stat__label">EMPLEABILIDAD</div>
            <div class="stat__iconbox" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M4 14l4-4 4 4 8-8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
          </div>
          <div class="stat__value">0%</div>
          <div class="stat__meta">Nivel general</div>
          <div class="stat__hint">↑ +5% este mes</div>
        </article>

        <article class="card stat">
          <div class="stat__head">
            <div class="stat__label">COMPATIBILIDAD</div>
            <div class="stat__iconbox" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M12 22c5.5 0 10-4.5 10-10S17.5 2 12 2 2 6.5 2 12s4.5 10 10 10Z" stroke="currentColor" stroke-width="1.7"/>
                <path d="M12 12 18 12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                <path d="M12 12 12 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
          <div class="stat__value">0%</div>
          <div class="stat__meta">Sin meta</div>
        </article>

        <article class="card stat">
          <div class="stat__head">
            <div class="stat__label">CERTIFICACIONES</div>
            <div class="stat__iconbox" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M12 2l3 5 6 1-4 4 1 6-6-3-6 3 1-6-4-4 6-1 3-5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              </svg>
            </div>
          </div>
          <div class="stat__value">0</div>
          <div class="stat__meta">Obtenidas</div>
        </article>

        <article class="card stat">
          <div class="stat__head">
            <div class="stat__label">PROYECTOS</div>
            <div class="stat__iconbox" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M4 4h16v16H4V4Z" stroke="currentColor" stroke-width="1.7"/>
                <path d="M8 20V8h12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
          <div class="stat__value">0</div>
          <div class="stat__meta">Completados</div>
        </article>
      </section>

      <!-- (resto igual...) -->
      <div class="spacer-xxl"></div>
    </main>

  </div>
</body>
</html>