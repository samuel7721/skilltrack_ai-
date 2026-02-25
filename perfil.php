<?php
// perfil.php (UI ONLY - solo diseño/maquetado)
$usuario = "Usuario";
$email   = "correo@ejemplo.com";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillMapAI · Gestión de Perfil</title>

  <!-- SOLO ESTE CSS PARA PERFIL -->
  <link rel="stylesheet" href="css/style4.css?v=999">
</head>

<body class="page--perfil app--dark">
  <div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar__brand">
        <div class="brand__icon" aria-hidden="true">⚡</div>

        <div class="brand__text">
          <div class="brand__name">SkillMapAI</div>
          <div class="brand__tag">Potencia tu carrera</div>
        </div>
      </div>

      <nav class="sidebar__nav">
        <a href="dashboard.php" class="nav__item">
          <span class="nav__icon" aria-hidden="true">▦</span>
          <span class="nav__label">Dashboard</span>
        </a>

        <a href="perfil.php" class="nav__item is-active" aria-current="page">
          <span class="nav__icon" aria-hidden="true">◉</span>
          <span class="nav__label">Mi Perfil</span>
        </a>

        <a href="skill_gap.php" class="nav__item">
          <span class="nav__icon" aria-hidden="true">◎</span>
          <span class="nav__label">Skill Gap</span>
        </a>

        <a href="ruta_ia.php" class="nav__item">
          <span class="nav__icon" aria-hidden="true">✦</span>
          <span class="nav__label">Ruta IA</span>
        </a>

        <!-- ✅ FIX: era nav__ico, debe ser nav__icon -->
        <a href="tendencias.php" class="nav__item">
          <span class="nav__icon" aria-hidden="true">↗︎</span>
          <span class="nav__label">Tendencias</span>
        </a>
      </nav>

      <div class="sidebar__footer">
        <div class="userchip">
          <div class="userchip__avatar" aria-hidden="true"><?= strtoupper(substr($usuario, 0, 1)) ?></div>
          <div class="userchip__info">
            <div class="userchip__name"><?= htmlspecialchars($usuario) ?></div>
            <div class="userchip__mail"><?= htmlspecialchars($email) ?></div>
          </div>
        </div>

        <!-- ✅ Logout igual a style7: icono + texto -->
        <a href="logout.php" class="logout">
          <span class="logout__ico" aria-hidden="true">⟵</span>
          <span class="logout__text">Cerrar sesión</span>
        </a>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="main">

      <!-- HEADER -->
      <div class="pageheader">
        <div>
          <h1 class="pageheader__title">Gestión de Perfil</h1>
          <p class="pageheader__subtitle">
            Administra tu información profesional, habilidades y portafolio
          </p>
        </div>
      </div>

      <!-- TABS -->
      <div class="profile-tabs">
        <button class="tab is-active" type="button">Perfil</button>
        <button class="tab" type="button">Lenguajes</button>
        <button class="tab" type="button">Base de datos</button>
        <button class="tab" type="button">Habilidades</button>
        <button class="tab" type="button">Certificaciones</button>
        <button class="tab" type="button">Proyectos</button>
      </div>

      <!-- CARD PRINCIPAL -->
      <div class="card card--lg mt-lg">

        <div class="card__head">
          <h3 class="card__title">Información Personal</h3>
          <button class="btn btn--primary" type="button">Editar</button>
        </div>

        <div class="profile-card-body">

          <div class="profile-top">
            <div class="profile-avatar"><?= strtoupper(substr($usuario, 0, 1)) ?></div>
            <div>
              <div class="profile-name"><?= htmlspecialchars($usuario) ?></div>
              <div class="profile-sub">Sin título definido</div>
            </div>
          </div>

          <div class="profile-grid">
            <div class="profile-item">
              <span>Universidad</span>
              <strong>-</strong>
            </div>

            <div class="profile-item">
              <span>Carrera</span>
              <strong>-</strong>
            </div>

            <div class="profile-item">
              <span>Semestre</span>
              <strong>-</strong>
            </div>

            <div class="profile-item">
              <span>Meta</span>
              <strong>-</strong>
            </div>
          </div>

        </div>
      </div>

      <div class="spacer-xxl"></div>
    </main>
  </div>
</body>
</html>