<?php
// skill_gap.php (UI ONLY) — SOLO DISEÑO
$usuario = "Usuario";
$email   = "correo@ejemplo.com";
$inicial = strtoupper(substr($usuario, 0, 1));
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkillMapAI · Skill Gap</title>

  <!-- SOLO ESTE CSS PARA SKILL GAP -->
  <link rel="stylesheet" href="css/style5.css?v=999">
</head>

<body class="app--dark page--skillgap">
  <div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar" aria-label="Navegación">
      <div class="brand">
        <div class="brand__icon" aria-hidden="true">⚡</div>
        <div class="brand__text">
          <div class="brand__name">SkillMapAI</div>
          <div class="brand__tag">Potencia tu carrera</div>
        </div>
      </div>

      <nav class="nav">
        <a class="nav__item" href="dashboard.php">
          <span class="nav__ico" aria-hidden="true">▦</span>
          <span class="nav__label">Dashboard</span>
        </a>

        <a class="nav__item" href="perfil.php">
          <span class="nav__ico" aria-hidden="true">◉</span>
          <span class="nav__label">Mi Perfil</span>
        </a>

        <a class="nav__item nav__item--active" href="skill_gap.php" aria-current="page">
          <span class="nav__ico" aria-hidden="true">◎</span>
          <span class="nav__label">Skill Gap</span>
        </a>

        <a class="nav__item" href="ruta_ia.php">
          <span class="nav__ico" aria-hidden="true">✦</span>
          <span class="nav__label">Ruta IA</span>
        </a>

        <a class="nav__item" href="tendencias.php">
          <span class="nav__ico" aria-hidden="true">↗</span>
          <span class="nav__label">Tendencias</span>
        </a>
      </nav>

      <div class="sidebar__footer">
        <div class="userchip">
          <div class="userchip__avatar" aria-hidden="true"><?= $inicial ?></div>
          <div class="userchip__info">
            <div class="userchip__name"><?= htmlspecialchars($usuario) ?></div>
            <div class="userchip__mail"><?= htmlspecialchars($email) ?></div>
          </div>
        </div>

        <a class="logout" href="logout.php">
          <span class="logout__ico" aria-hidden="true">⟵</span>
          <span class="logout__text">Cerrar sesión</span>
        </a>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="main" role="main">
      <div class="container">

        <!-- HEADER -->
        <header class="pagehead">
          <div class="pagehead__left">
            <h1 class="pagehead__title">Análisis de Brecha de Habilidades</h1>
            <p class="pagehead__subtitle">Compara tus habilidades con tu perfil profesional objetivo</p>
          </div>
        </header>

        <!-- CARD: META OBJETIVO -->
        <section class="card card--wide">
          <div class="card__head">
            <div class="card__titlewrap">
              <div class="badgeico" aria-hidden="true">◎</div>
              <h2 class="card__title">Meta Profesional Objetivo</h2>
            </div>
          </div>

          <div class="card__body">
            <div class="formrow">
              <label class="label">Selecciona tu meta profesional</label>

              <div class="select">
                <select class="select__control" disabled>
                  <option>Selecciona tu meta profesional</option>
                </select>
                <span class="select__chev" aria-hidden="true">▾</span>
              </div>

              <div class="hint">
                * Cuando lo conectemos, aquí irá el listado de metas (Frontend, Data, Cloud, etc.).
              </div>
            </div>
          </div>
        </section>

        <!-- EMPTY STATE -->
        <section class="card card--wide card--empty">
          <div class="empty">
            <div class="empty__icon" aria-hidden="true">◎</div>
            <div class="empty__title">Selecciona una Meta Profesional</div>
            <div class="empty__text">
              Para realizar el análisis de brecha de habilidades, primero selecciona tu perfil profesional objetivo.
            </div>

            <button class="btn btn--primary" type="button" disabled>
              Ir al análisis de brecha
            </button>
          </div>
        </section>

      </div>
    </main>
  </div>
</body>
</html>