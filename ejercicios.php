<?php
$title = 'Ejercicios Aleatorios con Solución';
$section = 'ejercicios';
$color = '#06b6d4'; // cian
include __DIR__ . '/header.php';
?>

<style>
  .controls { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin: 10px 0 18px; }
  .controls select, .controls button { padding: 10px 12px; border-radius: 10px; border: 1px solid color-mix(in oklab, var(--fg) 12%, transparent); background: var(--bg-soft); color: var(--fg); }
  /* Distinct buttons */
  #btn-new { background: #06b6d4; border-color: #06b6d4; color: #ffffff; }
  #btn-new:hover { filter: brightness(0.95); }
  #btn-reveal { background: #10b981; border-color: #10b981; color: #0b2b22; }
  #btn-reveal[aria-expanded="true"] { background: #6b7280; border-color: #6b7280; color: #ffffff; }
  .exercise-card { background: var(--card); border: 1px solid color-mix(in oklab, var(--fg) 12%, transparent); border-radius: 12px; padding: 16px; }
  .exercise-card h3 { margin-top: 0; color: var(--fg); }
  .statement { font-size: 18px; }
  .actions { display: flex; gap: 10px; margin-top: 12px; }
  .reveal { cursor: pointer; padding: 8px 12px; border-radius: 10px; border: 1px solid color-mix(in oklab, var(--fg) 12%, transparent); background: var(--bg-soft); color: var(--fg); }
  .solution { margin-top: 12px; border-top: 1px dashed color-mix(in oklab, var(--fg) 18%, transparent); padding-top: 12px; display: none; }
  .solution.visible { display: block; }
  .hint { color: var(--muted); font-size: 13px; }
  .badge { display:inline-block; padding:4px 8px; border-radius:999px; border:1px solid color-mix(in oklab, var(--fg) 12%, transparent); font-size:12px; color:var(--fg); }
  .answer { background: color-mix(in oklab, var(--bg-soft) 92%, transparent); border:1px dashed color-mix(in oklab, var(--fg) 18%, transparent); border-radius:10px; padding:10px 12px; margin:8px 0 12px; }
  .formula-section { background: color-mix(in oklab, #3b82f6 10%, transparent); border-left: 3px solid #3b82f6; padding: 12px; margin: 12px 0; border-radius: 6px; }
  .steps-section { margin: 12px 0; }
  .formula-section h5, .steps-section h5 { margin: 0 0 8px 0; color: var(--fg); font-size: 14px; }
  #ex-origin a { color: #3b82f6; text-decoration: none; }
  #ex-origin a:hover { text-decoration: underline; }
  .scratch { margin-top:12px; display:flex; flex-direction:column; gap:6px; }
  .scratch textarea { width:100%; min-height:80px; padding:10px 12px; border-radius:10px; border:1px solid color-mix(in oklab, var(--fg) 12%, transparent); background: var(--bg-soft); color: var(--fg); resize: vertical; }
</style>

<header>
  <h1>Ejercicios</h1>
  <p>Genera ejercicios aleatorios por tema y muestra la solución paso a paso cuando lo necesites.</p>
</header>

<div class="controls">
  <label> Tema:
    <select id="topic">
      <option value="derivadas">Derivadas</option>
      <option value="integrales">Integrales</option>
      <option value="logaritmos">Logaritmos</option>
      <option value="potencias">Potencias</option>
      <option value="trigonometria">Trigonometría</option>
    </select>
  </label>
  <label> Tipo:
    <select id="subtype">
      <option value="">Aleatorio</option>
    </select>
  </label>
  <label> Dificultad:
    <select id="difficulty">
      <option value="basico">Básico</option>
      <option value="intermedio">Intermedio</option>
      <option value="avanzado">Avanzado</option>
    </select>
  </label>
  <button id="btn-new">Nuevo ejercicio</button>
</div>

<div class="exercise-card">
  <h3 id="ex-title">Ejercicio</h3>
  <div id="ex-origin" class="hint" style="margin-bottom: 12px;"></div>
  <div class="statement" id="ex-problem">Selecciona un tema y pulsa "Nuevo ejercicio".</div>
  <div class="actions">
    <button id="btn-reveal" class="reveal" disabled>Mostrar resultado paso a paso</button>
    <span class="hint">El resultado se mantiene oculto hasta que decidas verlo.</span>
  </div>
  <div id="ex-solution" class="solution"></div>
</div>

<script>
  (function(){
    const topic = document.getElementById('topic');
    const subtype = document.getElementById('subtype');
    const btnNew = document.getElementById('btn-new');
    const btnReveal = document.getElementById('btn-reveal');
    const problemEl = document.getElementById('ex-problem');
    const solutionEl = document.getElementById('ex-solution');
    const titleEl = document.getElementById('ex-title');
    const originEl = document.getElementById('ex-origin');
    const difficulty = document.getElementById('difficulty');

    // RNG
    function rnd(){ return Math.random(); }
    function rndInt(a,b){ return Math.floor(rnd()*(b-a+1))+a; }
    function choice(arr){ return arr[Math.floor(rnd()*arr.length)]; }

    function typeset(){
      // simple loading indicator while MathJax renders
      if(solutionEl.classList.contains('visible')){
        solutionEl.dataset.prev = solutionEl.innerHTML;
        solutionEl.innerHTML = (solutionEl.dataset.prev||'') + '<p class="hint">Renderizando fórmulas...</p>';
      }
      if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([problemEl, solutionEl]).finally(()=>{
        if(solutionEl.dataset.prev){ delete solutionEl.dataset.prev; const h=solutionEl.innerHTML.replace(/<p class=\"hint\">Renderizando fórmulas...<\/p>/,''); solutionEl.innerHTML=h; }
      }); }
    }

    // Subtype dictionary per topic: id -> label
    const SUBTYPES = {
      derivadas: {
        polinomio: 'Polinomio', producto: 'Producto', cociente: 'Cociente', cadena: 'Cadena',
        trig: 'Trigonométricas', expo: 'Exponenciales', implicita: 'Implícita',
        logaritmica: 'Logarítmica', parametrica: 'Paramétricas', orden: 'Orden superior'
      },
      integrales: {
        basica: 'Básicas (potencias)', sustitucion: 'Sustitución', partes: 'Por partes', trig: 'Trigonométricas',
        'exp-trig': 'e^{ax}·sen/cos', fracciones: 'Fracciones parciales', definida: 'Definidas', impropia: 'Impropias'
      },
      logaritmos: { prop: 'Propiedades', cambio: 'Cambio de base', ecuacion: 'Ecuaciones' },
      potencias: { prod: 'Producto', div: 'Cociente', 'pot-de-pot': 'Potencia de potencia', neg: 'Exponente negativo', frac: 'Exponente fraccionario', 'mismo-exp': 'Mismo exponente', cientifica: 'Notación científica' },
      trigonometria: { eval: 'Evaluación', identidad: 'Identidades', doble: 'Ángulo doble', senos: 'Ley de senos', ecuacion: 'Ecuaciones' }
    };

    function populateSubtypes(){
      const t = topic.value;
      const map = SUBTYPES[t] || {};
      // preserve current selection if exists
      const prev = subtype.value;
      subtype.innerHTML = '<option value="">Aleatorio</option>' +
        Object.entries(map).map(([k,v])=>`<option value="${k}">${v}</option>`).join('');
      if(prev && map[prev]) subtype.value = prev; else subtype.value = '';
    }


    function genDerivadas(req){
      const cases = ['polinomio','producto','cociente','cadena','trig','expo','implicita','logaritmica','parametrica','orden'];
      const pick = req && cases.includes(req) ? req : choice(cases);
      if(pick==='polinomio'){
        const a=rndInt(1,5), n=rndInt(2,5), b=rndInt(1,6), c=rndInt(-5,5);
        const title='Deriva la función (polinomio)';
        const prob = `\\( f(x) = ${a}x^{${n}} ${b>=0?'+':''}${b}x ${c>=0?'+':''}${c} \\)`;
        const df = `${a*n}x^{${n-1}} ${b>=0?'+':''}${b}`;
        const steps = [
          `Regla de la potencia: \\( (x^{n})' = n x^{n-1} \\)`,
          `Linealidad: \\( (af+bg)' = af' + bg' \\)`,
          `Resultado: \\(
            f'(x) = ${a}\\cdot ${n} x^{${n-1}} + ${b} = ${df}
          \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = `\\( f'(x) = ${df} \\)`;
        return { title, prob, steps, answer };
      }
      if(pick==='producto'){
        const m=rndInt(1,3), k=rndInt(1,4);
        const title='Regla del producto';
        const prob = `\\( f(x) = x^{${m}}\\, \sin(${k}x) \\)`;
        const steps = [
          `\\( (gh)' = g'h + gh' \\)`,
          `\\( (x^{${m}})' = ${m}x^{${m-1}} \\), \\( (\sin(${k}x))' = ${k}\cos(${k}x) \\)`,
          `\\( f'(x) = ${m}x^{${m-1}}\sin(${k}x) + x^{${m}}\cdot ${k}\cos(${k}x) \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='cociente'){
        const title='Regla del cociente';
        const prob = `\\( f(x) = \\dfrac{x}{\\sin x} \\)`;
        const steps = [
          `\\( (g/h)' = \\dfrac{g'h - gh'}{h^2} \\)`,
          `\\( g=x,\\; g'=1,\\; h=\\sin x,\\; h'=\\cos x \\)`,
          `\\( f'(x) = \\dfrac{\\sin x - x\\cos x}{\\sin^2 x} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='cadena'){
        const title='Regla de la cadena';
        const prob = `\\( f(x) = \\sin(x^2) \\)`;
        const steps = [
          `Si \\( f(x) = g(h(x)) \\), entonces \\( f'(x) = g'(h(x))h'(x) \\)`,
          `\\( g(u)=\\sin u,\\; g'(u)=\\cos u,\\; h(x)=x^2,\\; h'(x)=2x \\)`,
          `\\( f'(x) = 2x\\cos(x^2) \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='trig'){
        const title='Derivada trigonométrica';
        const prob = `\\( f(x) = \\tan x \\)`;
        const steps = [
          `\\( (\\tan x)' = \\sec^2 x \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='expo'){
        const a = rndInt(2,6);
        const title='Exponencial con base a';
        const prob = `\\( f(x) = ${a}^x \\)`;
        const steps = [
          `\\( (a^x)' = a^x \\ln a \\)`,
          `\\( f'(x) = ${a}^x \\ln(${a}) \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='implicita'){
        const R=rndInt(2,6);
        const title='Derivación implícita';
        const prob = `\\( x^2 + y^2 = ${R*R} \\)`;
        const steps = [
          `Derivamos ambos lados: \\( 2x + 2y \\frac{dy}{dx} = 0 \\)`,
          `Despejamos: \\( \\frac{dy}{dx} = -\\dfrac{x}{y} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='logaritmica'){
        const title='Derivación logarítmica';
        const prob = `\\( y = x^x \\)`;
        const steps = [
          `Tomamos logaritmo: \\( \\ln y = x \\ln x \\)`,
          `Derivamos: \\( \\frac{1}{y}y' = \\ln x + 1 \\)`,
          `\\( y' = x^x(\\ln x + 1) \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='parametrica'){
        const title='Derivadas paramétricas';
        const prob = `\\( x=\\cos t,\\; y=\\sin t \\)`;
        const steps = [
          `\\( \\frac{dy}{dx} = \\frac{dy/dt}{dx/dt} = \\frac{\\cos t}{-\\sin t} = -\\cot t \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      // orden superior
      const title='Derivadas de orden superior';
      const prob = `\\( f(x)=x^4 \\)`;
      const steps = [
        `\\( f'(x)=4x^3,\\; f''(x)=12x^2,\\; f'''(x)=24x,\\; f^{(4)}(x)=24 \\)`
      ].map(s=>`<p>${s}</p>`).join('');
      return { title, prob, steps };
    }

    function genIntegrales(req){
      const cases = ['basica','sustitucion','partes','trig','exp-trig','fracciones','definida','impropia'];
      const pick = req && cases.includes(req) ? req : choice(cases);
      if(pick==='basica'){
        const a=rndInt(1,5), n=rndInt(1,5), b=rndInt(0,6);
        const title='Integral básica (potencias)';
        const prob = `\\( \\int (${a}x^{${n}} ${b>0?'+':''}${b})\\,dx \\)`;
        const A = `\\dfrac{${a}}{${n+1}}x^{${n+1}}`;
        const steps = [
          `\\( \\int x^{m} dx = \\dfrac{x^{m+1}}{m+1} + C \\)`,
          `Linealidad de la integral` ,
          `Resultado: ${A} ${b>0?'+':''} ${b}x + C`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='sustitucion'){
        const title='Sustitución';
        const prob = `\\( \\int 2x\\cos(x^2)\\,dx \\)`;
        const steps = [
          `Sea \\( u=x^2,\\; du=2x\\,dx \\)`,
          `\\( \\int 2x\\cos(x^2) dx = \\int \\cos(u) du = \\sin u + C = \\sin(x^2)+C \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='partes'){
        const title='Integración por partes';
        const prob = `\\( \\int x e^x \\, dx \\)`;
        const steps = [
          `\\( \\int u dv = uv - \\int v du \\)`,
          `Sea \\( u=x,\\; dv=e^x dx \\Rightarrow du=dx,\\; v=e^x \\)`,
          `Resultado: \\( x e^x - \\int e^x dx = x e^x - e^x + C \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='trig'){
        const title='Integral trigonométrica';
        const prob = `\\( \\int \\sin^2 x \\, dx \\)`;
        const steps = [
          `Usamos \\( \\sin^2 x = \\tfrac{1-\\cos 2x}{2} \\)`,
          `\\( \\int \\sin^2 x dx = \\tfrac{x}{2} - \\tfrac{\\sin 2x}{4} + C \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='exp-trig'){
        const a=rndInt(1,3), b=rndInt(1,4);
        const title='Exponencial con seno/coseno';
        const prob = `\\( \\int e^{${a}x} \\sin(${b}x) \\, dx \\)`;
        const steps = [
          `Fórmula conocida: \\( \\int e^{ax} \\sin bx \\, dx = \\dfrac{e^{ax}(a\\sin bx - b\\cos bx)}{a^2+b^2} + C \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='fracciones'){
        const title='Fracciones parciales';
        const prob = `\\( \\int \\frac{x+5}{x^2+x-6} \\, dx \\)`;
        const steps = [
          `Factoriza: \\( x^2+x-6=(x+3)(x-2) \\)`,
          `Descomposición: \\( \\dfrac{x+5}{(x+3)(x-2)} = \\dfrac{A}{x+3}+\\dfrac{B}{x-2} \\)`,
          `Integra término a término: \\( A\\ln|x+3| + B\\ln|x-2| + C \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='definida'){
        const title='Integral definida';
        const prob = `\\( \\int_0^{\\pi} \\sin x \\, dx \\)`;
        const steps = [
          `Antiderivada: \\( -\\cos x \\)`,
          `Evalúa: \\( [-\\cos x]_0^{\\pi} = (-(-1)) - (-(1)) = 2 \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      // impropia
      const title='Integral impropia';
      const prob = `\\( \\int_1^{\\infty} \\dfrac{1}{x^2} \\, dx \\)`;
      const steps = [
        `Límite: \\( \\lim_{b\\to\\infty} \\int_1^b x^{-2} dx \\)`,
        `\\( = \\lim_{b\\to\\infty} [-x^{-1}]_1^b = \\lim_{b\\to\\infty} (1 - 1/b) = 1 \\)`
      ].map(s=>`<p>${s}</p>`).join('');
      return { title, prob, steps };
    }

    function genLogaritmos(req){
      const cases=['prop','cambio','ecuacion'];
      const pick=req && cases.includes(req) ? req : choice(cases);
      if(pick==='prop'){
        const x=rndInt(2,9), k=rndInt(2,4);
        const base = choice(['ln','log']);
        const title='Propiedad de potencias';
        const prob = base==='ln' ? `\\( \\ln(${x}^{${k}}) \\)` : `\\( \\log(${x}^{${k}}) \\)`;
        const steps = [
          base==='ln' ? `\\( \\ln(a^k) = k\\ln a \\)` : `\\( \\log(a^k) = k\\log a \\)`,
          base==='ln' ? `\\( \\ln(${x}^{${k}}) = ${k}\\ln(${x}) \\)` : `\\( \\log(${x}^{${k}}) = ${k}\\log(${x}) \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='cambio'){
        const a=rndInt(2,9), b=rndInt(2,9);
        const title='Cambio de base';
        const prob = `\\( \\log_${a}(${b}) \\)`;
        const steps = [
          `\\( \\log_a b = \\dfrac{\\log b}{\\log a} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      const title='Ecuación logarítmica';
      const prob = `\\( \\log_3(x+1)+\\log_3(x-1)=1 \\)`;
      const steps = [
        `Unimos: \\( \\log_3((x+1)(x-1))=1 \\)`,
        `Equivalente: \\( (x+1)(x-1) = 3 \\Rightarrow x^2-1=3 \\Rightarrow x^2=4 \\Rightarrow x=2 \\)`
      ].map(s=>`<p>${s}</p>`).join('');
      return { title, prob, steps };
    }

    function genPotencias(req){
      const cases=['prod','div','pot-de-pot','neg','frac','mismo-exp','cientifica'];
      const pick=(req && cases.includes(req) ? req : choice(cases)); const a=rndInt(2,5), m=rndInt(1,4), n=rndInt(1,4);
      if(pick==='prod'){
        const title='Producto de potencias misma base';
        const prob = `\\( ${a}^{${m}} \\cdot ${a}^{${n}} \\)`;
        const steps = [
          `Propiedad: \\( a^m a^n = a^{m+n} \\)`,
          `Resultado: \\( ${a}^{${m+n}} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = `\\( ${a}^{${m+n}} \\)`;
        return { title, prob, steps, answer };
      }
      if(pick==='div'){
        const title='Cociente de potencias misma base';
        const prob = `\\( \\dfrac{${a}^{${m}}}{${a}^{${n}}} \\)`;
        const exp = m - n;
        const extra = exp===0
          ? `Como ${m}-${n}=0, \\(${a}^0 = 1\\)`
          : (exp>0
              ? `\\( ${a}^{${m}}/${a}^{${n}} = ${a}^{${exp}} \\)`
              : `\\( ${a}^{${m}}/${a}^{${n}} = ${a}^{${exp}} = \\dfrac{1}{${a}^{${-exp}}} \\)`);
        const steps = [
          `\\( \\frac{a^m}{a^n} = a^{m-n} \\)`,
          `${extra}`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = exp===0 ? `\\( 1 \\)` : (exp>0 ? `\\( ${a}^{${exp}} \\)` : `\\( \\dfrac{1}{${a}^{${-exp}}} \\)`);
        return { title, prob, steps, answer };
      }
      if(pick==='pot-de-pot'){
        const title='Potencia de una potencia';
        const prob = `\\( ( ${a}^{${m}} )^{${n}} \\)`;
        const steps = [
          `\\( (a^m)^n = a^{mn} \\)`,
          `Resultado: \\( ${a}^{${m*n}} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = `\\( ${a}^{${m*n}} \\)`;
        return { title, prob, steps, answer };
      }
      if(pick==='neg'){
        const title='Exponente negativo';
        const prob = `\\( ${a}^{-${m}} \\)`;
        const steps = [
          `\\( a^{-n} = \\frac{1}{a^n} \\)`,
          `\\( ${a}^{-${m}} = \\dfrac{1}{${a}^{${m}}} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = `\\( \\dfrac{1}{${a}^{${m}}} \\)`;
        return { title, prob, steps, answer };
      }
      if(pick==='frac'){
        const title='Exponente fraccionario';
        const p=rndInt(1,3), q=rndInt(2,4);
        const prob = `\\( ${a}^{${p}/${q}} \\)`;
        const steps = [
          `\\( a^{m/n} = \\sqrt[n]{a^m} \\)`,
          `\\( ${a}^{${p}/${q}} = \\sqrt[${q}]{${a}^{${p}}} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = `\\( \\sqrt[${q}]{${a}^{${p}}} \\)`;
        return { title, prob, steps, answer };
      }
      if(pick==='mismo-exp'){
        const b=rndInt(2,7);
        const title='Mismo exponente';
        const prob = `\\( ${a}^{${m}} \\cdot ${b}^{${m}} \\)`;
        const steps = [
          `\\( a^n b^n = (ab)^n \\)`,
          `Resultado: \\( (${a}${b<0?'':'\\cdot'}${b})^{${m}} = ${(a*b)}^{${m}} \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        const answer = `\\( ${(a*b)}^{${m}} \\)`;
        return { title, prob, steps, answer };
      }
      // cientifica
      const title='Notación científica';
      const k=rndInt(2,8), p=rndInt(3,7);
      const prob = `Convierte \\(${k}\\times 10^{${p}}\\) a forma decimal`;
      const steps = [
        `Mueve el punto ${p} lugares a la derecha: \\( ${k}\\times 10^{${p}} = ${k}${'0'.repeat(p)} \\)`
      ].map(s=>`<p>${s}</p>`).join('');
      const answer = `\\( ${k}${'0'.repeat(p)} \\)`;
      return { title, prob, steps, answer };
    }

    function genTrig(req){
      const cases=['eval','identidad','doble','senos','ecuacion'];
      const pick=req && cases.includes(req) ? req : choice(cases);
      if(pick==='eval'){
        const opt = choice([
          {ang:'\\pi/6', fn:'\\sin', val:'1/2'},
          {ang:'\\pi/6', fn:'\\cos', val:'\\sqrt{3}/2'},
          {ang:'\\pi/4', fn:'\\sin', val:'\\sqrt{2}/2'},
          {ang:'\\pi/4', fn:'\\cos', val:'\\sqrt{2}/2'},
          {ang:'\\pi/3', fn:'\\sin', val:'\\sqrt{3}/2'},
          {ang:'\\pi/3', fn:'\\cos', val:'1/2'}
        ]);
        const title='Evalúa razón trigonométrica';
        const prob = `\\( ${opt.fn}(${opt.ang}) \\)`;
        const steps = [
          `Usa ángulos notables`,
          `Resultado: \\(${opt.val}\\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='identidad'){
        const title='Identidad pitagórica';
        const prob = `Demuestra que \\( \\sin^2 x + \\cos^2 x = 1 \\)`;
        const steps = [
          `Deriva del círculo unitario: \\( x=\\cos t, y=\\sin t, x^2+y^2=1 \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='doble'){
        const title='Ángulo doble';
        const prob = `\\( \\sin 2x = 2\\sin x \\cos x \\)`;
        const steps = [
          `Usa fórmulas de suma: \\( \\sin(a+b) = \\sin a \\cos b + \\cos a \\sin b \\)`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      if(pick==='senos'){
        const title='Ley de senos';
        const prob = `En un triángulo, \\( \\dfrac{a}{\\sin A} = \\dfrac{b}{\\sin B} = \\dfrac{c}{\\sin C} \\)`;
        const steps = [
          `Aplicación: permite hallar lados/ángulos con datos mínimos`
        ].map(s=>`<p>${s}</p>`).join('');
        return { title, prob, steps };
      }
      const title='Ecuación trigonométrica';
      const prob = `Resuelve \\( 2\\sin x - 1 = 0 \\) en \\[0,2\\pi)`;
      const steps = [
        `\\( \\sin x = 1/2 \\Rightarrow x = \\pi/6, 5\\pi/6 \\)`
      ].map(s=>`<p>${s}</p>`).join('');
      return { title, prob, steps };
    }

    // Build exercise by topic and optional subtype
    let lastTopic = null, lastSubtype = '';
    function labelOf(t, st){ const map = SUBTYPES[t]||{}; return st && map[st] ? map[st] : 'Aleatorio'; }
    // Stats removidos

    // Mapeo de subtipo a sección y enlace
    const SECTION_MAP = {
      derivadas: {
        polinomio: { num: '1', name: 'Derivadas Básicas', anchor: 'basicas' },
        producto: { num: '2', name: 'Regla del Producto', anchor: 'producto' },
        cociente: { num: '3', name: 'Regla del Cociente', anchor: 'cociente' },
        cadena: { num: '4', name: 'Regla de la Cadena', anchor: 'cadena' },
        trig: { num: '5', name: 'Derivadas Trigonométricas', anchor: 'trigonometricas' },
        expo: { num: '6', name: 'Derivadas Exponenciales', anchor: 'exponenciales' },
        implicita: { num: '7', name: 'Derivación Implícita', anchor: 'implicita' },
        logaritmica: { num: '8', name: 'Derivación Logarítmica', anchor: 'logaritmica' },
        parametrica: { num: '9', name: 'Derivadas Paramétricas', anchor: 'parametricas' },
        orden: { num: '10', name: 'Derivadas de Orden Superior', anchor: 'orden-superior' }
      },
      integrales: {
        basica: { num: '1', name: 'Integrales Básicas', anchor: 'basicas' },
        sustitucion: { num: '2', name: 'Método de Sustitución', anchor: 'sustitucion' },
        partes: { num: '3', name: 'Integración por Partes', anchor: 'partes' },
        trig: { num: '4', name: 'Integrales Trigonométricas', anchor: 'trigonometricas' },
        'exp-trig': { num: '5', name: 'Exponenciales con Trigonométricas', anchor: 'exp-trig' },
        fracciones: { num: '6', name: 'Fracciones Parciales', anchor: 'fracciones' },
        definida: { num: '7', name: 'Integrales Definidas', anchor: 'definidas' },
        impropia: { num: '8', name: 'Integrales Impropias', anchor: 'impropias' }
      },
      logaritmos: {
        prop: { num: '1', name: 'Propiedades de Logaritmos', anchor: 'propiedades' },
        cambio: { num: '2', name: 'Cambio de Base', anchor: 'cambio-base' },
        ecuacion: { num: '3', name: 'Ecuaciones Logarítmicas', anchor: 'ecuaciones' }
      },
      potencias: {
        prod: { num: '1', name: 'Producto de Potencias', anchor: 'producto' },
        div: { num: '2', name: 'Cociente de Potencias', anchor: 'cociente' },
        'pot-de-pot': { num: '3', name: 'Potencia de Potencia', anchor: 'potencia-potencia' },
        neg: { num: '4', name: 'Exponentes Negativos', anchor: 'negativos' },
        frac: { num: '5', name: 'Exponentes Fraccionarios', anchor: 'fraccionarios' },
        'mismo-exp': { num: '6', name: 'Mismo Exponente', anchor: 'mismo-exponente' },
        cientifica: { num: '7', name: 'Notación Científica', anchor: 'cientifica' }
      },
      trigonometria: {
        eval: { num: '1', name: 'Evaluación de Funciones', anchor: 'evaluacion' },
        identidad: { num: '2', name: 'Identidades Trigonométricas', anchor: 'identidades' },
        doble: { num: '3', name: 'Ángulo Doble', anchor: 'angulo-doble' },
        senos: { num: '4', name: 'Ley de Senos', anchor: 'ley-senos' },
        ecuacion: { num: '5', name: 'Ecuaciones Trigonométricas', anchor: 'ecuaciones' }
      }
    };

    function inferSubtype(topic, title) {
      const t = (title || '').toLowerCase();
      if (topic === 'derivadas') {
        if (t.includes('polinomio')) return 'polinomio';
        if (t.includes('producto')) return 'producto';
        if (t.includes('cociente')) return 'cociente';
        if (t.includes('cadena')) return 'cadena';
        if (t.includes('trigonométrica')) return 'trig';
        if (t.includes('exponencial')) return 'expo';
        if (t.includes('implícita')) return 'implicita';
        if (t.includes('logarítmica')) return 'logaritmica';
        if (t.includes('paramétric')) return 'parametrica';
        if (t.includes('orden superior')) return 'orden';
      } else if (topic === 'integrales') {
        if (t.includes('básica')) return 'basica';
        if (t.includes('sustitución')) return 'sustitucion';
        if (t.includes('por partes')) return 'partes';
        if (t.includes('trigonométric')) return 'trig';
        if (t.includes('exponencial')) return 'exp-trig';
        if (t.includes('fracciones')) return 'fracciones';
        if (t.includes('definida')) return 'definida';
        if (t.includes('impropia')) return 'impropia';
      } else if (topic === 'logaritmos') {
        if (t.includes('propiedad')) return 'prop';
        if (t.includes('cambio de base')) return 'cambio';
        if (t.includes('ecuación')) return 'ecuacion';
      } else if (topic === 'potencias') {
        if (t.includes('producto')) return 'prod';
        if (t.includes('cociente')) return 'div';
        if (t.includes('potencia de una potencia')) return 'pot-de-pot';
        if (t.includes('exponente negativo')) return 'neg';
        if (t.includes('exponente fraccionario')) return 'frac';
        if (t.includes('mismo exponente')) return 'mismo-exp';
        if (t.includes('notación científica')) return 'cientifica';
      } else if (topic === 'trigonometria') {
        if (t.includes('evalúa') || t.includes('evaluación')) return 'eval';
        if (t.includes('identidad')) return 'identidad';
        if (t.includes('ángulo doble')) return 'doble';
        if (t.includes('ley de senos')) return 'senos';
        if (t.includes('ecuación')) return 'ecuacion';
      }
      return '';
    }

    function getFormula(topic, subtype) {
      const formulas = {
        derivadas: {
          polinomio: '\\( (x^n)\\prime = nx^{n-1} \\)',
          producto: '\\( (uv)\\prime = u\\prime v + uv\\prime \\)',
          cociente: '\\( \\left(\\frac{u}{v}\\right)\\prime = \\frac{u\\prime v - uv\\prime}{v^2} \\)',
          cadena: '\\( (f(g(x)))\\prime = f\\prime(g(x)) \\cdot g\\prime(x) \\)',
          trig: '\\( (\\sin x)\\prime = \\cos x, \\quad (\\cos x)\\prime = -\\sin x \\)',
          expo: '\\( (a^x)\\prime = a^x \\ln a \\)',
          implicita: 'Derivar implícitamente ambos lados de la ecuación',
          logaritmica: 'Tomar logaritmo natural y derivar',
          parametrica: '\\( \\frac{dy}{dx} = \\frac{dy/dt}{dx/dt} \\)',
          orden: 'Aplicar derivación sucesiva'
        },
        integrales: {
          basica: '\\( \\int x^n dx = \\frac{x^{n+1}}{n+1} + C \\)',
          sustitucion: 'Sea \\( u = g(x) \\), entonces \\( du = g\\prime(x)dx \\)',
          partes: '\\( \\int u dv = uv - \\int v du \\)',
          trig: 'Usar identidades trigonométricas',
          'exp-trig': '\\( \\int e^{ax}\\sin(bx)dx = \\frac{e^{ax}(a\\sin(bx) - b\\cos(bx))}{a^2+b^2} + C \\)',
          fracciones: 'Descomponer en fracciones parciales',
          definida: 'Teorema Fundamental del Cálculo: \\( \\int_a^b f(x)dx = F(b) - F(a) \\)',
          impropia: 'Evaluar como límite: \\( \\int_a^\\infty f(x)dx = \\lim_{b \\to \\infty} \\int_a^b f(x)dx \\)'
        },
        logaritmos: {
          prop: '\\( \\log_a(x^n) = n\\log_a(x) \\)',
          cambio: '\\( \\log_a(b) = \\frac{\\log(b)}{\\log(a)} \\)',
          ecuacion: 'Convertir a forma exponencial'
        },
        potencias: {
          prod: '\\( a^m \\cdot a^n = a^{m+n} \\)',
          div: '\\( \\frac{a^m}{a^n} = a^{m-n} \\)',
          'pot-de-pot': '\\( (a^m)^n = a^{mn} \\)',
          neg: '\\( a^{-n} = \\frac{1}{a^n} \\)',
          frac: '\\( a^{m/n} = \\sqrt[n]{a^m} \\)',
          'mismo-exp': '\\( a^n \\cdot b^n = (ab)^n \\)',
          cientifica: 'Mover punto decimal según el exponente'
        },
        trigonometria: {
          eval: 'Usar círculo unitario y ángulos notables',
          identidad: '\\( \\sin^2 x + \\cos^2 x = 1 \\)',
          doble: '\\( \\sin(2x) = 2\\sin x \\cos x \\)',
          senos: '\\( \\frac{a}{\\sin A} = \\frac{b}{\\sin B} = \\frac{c}{\\sin C} \\)',
          ecuacion: 'Resolver para la función trigonométrica'
        }
      };
      return formulas[topic] && formulas[topic][subtype] || '';
    }

    function build(reqTopic, reqSubtype){
      const t = reqTopic || topic.value;
      let st = reqSubtype !== undefined ? reqSubtype : (subtype.value || '');
      // apply difficulty (futuras ampliaciones)
      const diff = difficulty.value;
      let data;
      if(t==='derivadas') data = genDerivadas(st);
      else if(t==='integrales') data = genIntegrales(st);
      else if(t==='logaritmos') data = genLogaritmos(st);
      else if(t==='potencias') data = genPotencias(st);
      else data = genTrig(st);

      // Inferir subtipo si no se especificó
      if (!st) {
        st = inferSubtype(t, data.title);
      }

      titleEl.innerHTML = `${data.title} <span class="badge">${t}</span> <span class="badge">${labelOf(t, st)}</span>`;
      
      // Mostrar enlace al formulario
      const sectionInfo = SECTION_MAP[t] && SECTION_MAP[t][st];
      if (sectionInfo) {
        const formName = t === 'derivadas' ? 'Derivadas' :
                        t === 'integrales' ? 'Integrales' :
                        t === 'logaritmos' ? 'Logaritmos' :
                        t === 'potencias' ? 'Potencias' : 'Trigonometría';
        originEl.innerHTML = `📖 <a href="${t}.php#${sectionInfo.anchor}" target="_blank">Formulario de ${formName} - ${sectionInfo.num}. ${sectionInfo.name}</a>`;
      } else {
        originEl.textContent = '';
      }
      
      problemEl.innerHTML = data.prob;
      // show concise final answer when available; fallback: last TeX in steps
      let answerText = data.answer || '';
      if(!answerText){
        try {
          const matches = (data.steps||'').match(/\\\([\s\S]*?\\\)/g);
          if(matches && matches.length){ answerText = matches[matches.length-1]; }
        } catch(e) { /* ignore */ }
      }
      const final = answerText ? `<div class="answer"><strong>Respuesta final:</strong> ${answerText}</div>` : '';
      // Mejorar presentación de la solución
      const formula = getFormula(t, st);
      const formulaSection = formula ? `<div class="formula-section"><h5>📐 Fórmula aplicada:</h5><p>${formula}</p></div>` : '';
      
      solutionEl.innerHTML = `
        <h4>🔍 Solución paso a paso</h4>
        ${formulaSection}
        <div class="steps-section">
          <h5>📝 Desarrollo:</h5>
          ${data.steps}
        </div>
        ${final}
      `;
      btnReveal.disabled = false;
      btnReveal.textContent = 'Mostrar resultado paso a paso';
      btnReveal.setAttribute('aria-expanded','false');
      solutionEl.classList.remove('visible');
      // quick answer removed by requerimiento
      // store context for checking
      build.current = { t, st, diff, answer: data.answer || '' };
      typeset();
      lastTopic = t; lastSubtype = st;
      // remember selections
      try { localStorage.setItem('ex_topic', t); localStorage.setItem('ex_subtype', st); localStorage.setItem('ex_diff', diff); } catch(e){}
    }

    // Events
    topic.addEventListener('change', ()=>{ populateSubtypes(); try{ localStorage.setItem('ex_topic', topic.value); }catch(e){} });
    btnNew.addEventListener('click', ()=> {
      build(topic.value, subtype.value || '');
    });
    btnReveal.addEventListener('click', ()=>{
      const vis = solutionEl.classList.toggle('visible');
      btnReveal.textContent = vis ? 'Ocultar solución' : 'Mostrar resultado paso a paso';
      btnReveal.setAttribute('aria-expanded', vis ? 'true' : 'false');
      typeset();
    });
    // copiar/imprimir y comprobación removidos por requerimiento

    // init with remembered selection
    try {
      const t = localStorage.getItem('ex_topic'); if(t){ topic.value = t; }
      populateSubtypes();
      const st = localStorage.getItem('ex_subtype'); if(st){ subtype.value = st; }
      const df = localStorage.getItem('ex_diff'); if(df){ difficulty.value = df; }
    } catch(e){ populateSubtypes(); }
    // keyboard shortcuts: N=new, R=reveal
    window.addEventListener('keydown', (e)=>{
      if(e.target && (e.target.tagName==='INPUT' || e.target.tagName==='TEXTAREA')) return;
      if(e.key==='n' || e.key==='N'){ e.preventDefault(); btnNew.click(); }
      if(e.key==='r' || e.key==='R'){ e.preventDefault(); if(!btnReveal.disabled) btnReveal.click(); }
    });
  })();
</script>

<?php include __DIR__ . '/footer.php'; ?>
