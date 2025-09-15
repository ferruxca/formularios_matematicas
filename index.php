<?php
$title = 'Formularios de Matemáticas';
$section = 'inicio';
$color = '#22d3ee';
include __DIR__ . '/header.php';
?>

<p class="intro" style="color: var(--muted); max-width: 800px; margin: 12px 0 22px;">Selecciona un tema para abrir su formulario. Cada tarjeta indica el color de la sección correspondiente.</p>



<style>
  .grid { display: grid; grid-template-columns: repeat(1, minmax(0, 1fr)); gap: 16px; }
  @media (min-width: 640px) { .grid { grid-template-columns: repeat(2, 1fr); } }
  @media (min-width: 960px) { .grid { grid-template-columns: repeat(4, 1fr); } }
  .card { display: block; position: relative; padding: 18px; border-radius: 14px; text-decoration: none; color: inherit; background: var(--card); border: 1px solid color-mix(in oklab, var(--fg) 10%, transparent); transition: transform .2s ease, background .2s ease, border-color .2s ease, box-shadow .2s ease; }
  .card:hover { transform: translateY(-3px); background: var(--card-hover); box-shadow: 0 8px 30px var(--ring); }
  .card h2 { margin: 0 0 6px; font-size: 18px; }
  .card p { margin: 0; color: var(--muted); font-size: 14px; }
  .chip { display: inline-block; margin-top: 10px; padding: 4px 8px; border-radius: 999px; font-size: 12px; }
</style>

<nav class="grid" aria-label="Navegación principal">
  <a class="card" href="derivadas.php" style="border-color:#3b82f6; box-shadow: 0 0 0 0 rgba(59,130,246,.2);">
    <h2 style="color:#3b82f6">Derivadas</h2>
    <p>Reglas básicas, producto, cociente y cadena.</p>
    <span class="chip" style="color:#3b82f6; border:1px solid rgba(59,130,246,.5); background: rgba(59,130,246,.12);">Azul</span>
  </a>
  <a class="card" href="integrales.php" style="border-color:#a855f7; box-shadow: 0 0 0 0 rgba(168,85,247,.2);">
    <h2 style="color:#a855f7">Integrales</h2>
    <p>Indefinidas, definidas, sustitución y por partes.</p>
    <span class="chip" style="color:#a855f7; border:1px solid rgba(168,85,247,.5); background: rgba(168,85,247,.12);">Morado</span>
  </a>
  <a class="card" href="logaritmos.php" style="border-color:#10b981; box-shadow: 0 0 0 0 rgba(16,185,129,.2);">
    <h2 style="color:#10b981">Logaritmos</h2>
    <p>Propiedades, cambio de base y ecuaciones logarítmicas.</p>
    <span class="chip" style="color:#10b981; border:1px solid rgba(16,185,129,.5); background: rgba(16,185,129,.12);">Verde</span>
  </a>
  <a class="card" href="potencias.php" style="border-color:#f1c40f; box-shadow: 0 0 0 0 rgba(241,196,15,.2);">
    <h2 style="color:#f1c40f">Potencias</h2>
    <p>Propiedades, exponentes especiales y notación científica.</p>
    <span class="chip" style="color:#f1c40f; border:1px solid rgba(241,196,15,.5); background: rgba(241,196,15,.12);">Dorado</span>
  </a>
  <a class="card" href="trigonometria.php" style="border-color:#f59e0b; box-shadow: 0 0 0 0 rgba(245,158,11,.2);">
    <h2 style="color:#f59e0b">Trigonometría</h2>
    <p>Razones trigonométricas e identidades notables.</p>
    <span class="chip" style="color:#f59e0b; border:1px solid rgba(245,158,11,.5); background: rgba(245,158,11,.12);">Naranja</span>
  </a>
  <a class="card" href="ejercicios.php" style="border-color:#06b6d4; box-shadow: 0 0 0 0 rgba(6,182,212,.2);">
    <h2 style="color:#06b6d4">Ejercicios</h2>
    <p>Genera ejercicios aleatorios y revela la solución paso a paso.</p>
    <span class="chip" style="color:#06b6d4; border:1px solid rgba(6,182,212,.5); background: rgba(6,182,212,.12);">Cian</span>
  </a>
</nav>

<?php include __DIR__ . '/footer.php'; ?>
