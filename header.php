<?php
// Variables esperadas: $title, $section, $color
if (!isset($title)) { $title = 'Matemáticas • Formularios'; }
if (!isset($section)) { $section = 'inicio'; }
if (!isset($color)) { $color = '#22d3ee'; }
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($title) ?></title>
    <meta name="description" content="Formularios de matemáticas: Derivadas, Integrales, Logaritmos y Trigonometría" />
    <style>
      :root {
        --accent: <?= $color ?>;
        --bg: #0f172a;
        --bg-soft: #111827;
        --fg: #e5e7eb;
        --muted: #9ca3af;
        --card: #111827cc;
        --card-hover: #1f2937;
        --ring: <?= $color ?>33;
      }
      @media (prefers-color-scheme: light) {
        :root {
          --bg: #f8fafc;
          --bg-soft: #ffffff;
          --fg: #111827;
          --muted: #6b7280;
          --card: #ffffff;
          --card-hover: #f3f4f6;
        }
      }
      * { box-sizing: border-box; }
      body { margin: 0; background: var(--bg); color: var(--fg); font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial; }
      .wrap { max-width: 1100px; margin: 0 auto; padding: 14px 20px; }
      /* Fluid media */
      img, svg, canvas, video { max-width: 100%; height: auto; }
      header.site {
        position: sticky; top: 0; z-index: 20;
        backdrop-filter: blur(6px);
        background:
          radial-gradient(800px 500px at 0% 0%, var(--accent)11%, transparent 40%),
          color-mix(in oklab, var(--bg-soft) 80%, transparent);
        border-bottom: 1px solid color-mix(in oklab, var(--fg) 12%, transparent);
      }
      .brand { display: flex; align-items: center; gap: 12px; }
      .logo { width: 34px; height: 34px; border-radius: 10px; background: linear-gradient(135deg, var(--accent), color-mix(in oklab, var(--accent) 70%, #000)); box-shadow: 0 8px 24px var(--ring); }
      .brand h1 { margin: 0; font-size: clamp(18px, 3vw, 24px); letter-spacing: .2px; }

      nav.menu { margin-top: 10px; display: flex; gap: 10px; flex-wrap: wrap; }
      nav.menu a { text-decoration: none; color: var(--fg); padding: 8px 12px; border-radius: 10px; border: 1px solid color-mix(in oklab, var(--fg) 12%, transparent); background: var(--bg-soft); font-size: 14px; }
      nav.menu a:hover { border-color: var(--accent); background: var(--card-hover); }
      nav.menu a.active { border-color: var(--accent); outline: 2px solid var(--accent)44; }

      main.page { min-height: 70svh; }
      footer.site { color: var(--muted); border-top: 1px solid color-mix(in oklab, var(--fg) 12%, transparent); }
      footer .row { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
      .pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; border-radius: 999px; border: 1px solid color-mix(in oklab, var(--fg) 12%, transparent); }

      /* Responsive enhancements */
      @media (max-width: 900px) {
        .wrap { padding: 12px 14px; }
        nav.menu { gap: 8px; }
        nav.menu a { flex: 1 1 auto; text-align: center; }
      }
      @media (max-width: 640px) {
        .wrap { padding: 10px 12px; }
        .section { padding: 16px !important; }
        table { display: block; width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; border-spacing: 0; }
        thead, tbody { width: max-content; }
        th, td { white-space: nowrap; }
      }

      /* Respect reduced motion */
      @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
      }
    </style>
  </head>
  <body>
    <header class="site">
      <div class="wrap">
        <div class="brand">
          <div class="logo" aria-hidden="true"></div>
          <h1><?= htmlspecialchars($title) ?></h1>
        </div>
        <nav class="menu" aria-label="Menú principal">
          <a href="index.php" class="<?= $section === 'inicio' ? 'active' : '' ?>">Inicio</a>
          <a href="derivadas.php" class="<?= $section === 'derivadas' ? 'active' : '' ?>">Derivadas</a>
          <a href="integrales.php" class="<?= $section === 'integrales' ? 'active' : '' ?>">Integrales</a>
          <a href="logaritmos.php" class="<?= $section === 'logaritmos' ? 'active' : '' ?>">Logaritmos</a>
          <a href="potencias.php" class="<?= $section === 'potencias' ? 'active' : '' ?>">Potencias</a>
          <a href="trigonometria.php" class="<?= $section === 'trigonometria' ? 'active' : '' ?>">Trigonometría</a>
          <a href="ejercicios.php" class="<?= $section === 'ejercicios' ? 'active' : '' ?>">Ejercicios</a>
        </nav>
      </div>
    </header>
    <main class="page">
      <div class="wrap">
