<?php
$title = 'Formulario de Derivadas';
$section = 'derivadas';
$color = '#3b82f6'; // azul
include __DIR__ . '/header.php';
?>

<style>
  h2 { color: var(--fg); border-bottom: 2px solid var(--accent); padding-bottom: 10px; margin-top: 30px; }
  h3 { color: var(--accent); }
  .section { background: #ffffff; color: #111827; padding: 25px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .formula { background: #e8f4fc; padding: 15px; border-left: 5px solid var(--accent); margin: 15px 0; border-radius: 0 5px 5px 0; overflow-x: auto; }
  .example { background: #f9f9f9; padding: 15px; border-left: 5px solid #22c55e; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .note { background: #fff4e6; padding: 15px; border-left: 5px solid #f59e0b; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .important { background: #ffe6e6; padding: 15px; border-left: 5px solid #ef4444; margin: 15px 0; border-radius: 0 5px 5px 0; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; color: #111827; }
  th { background: var(--accent); color: #fff; }
  tr:hover { background: #f1f8ff; }
  .toc { background: #ffffff; color: #111827; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .toc h3 { margin-top: 0; color: var(--fg); }
  .toc a { color: var(--accent); text-decoration: none; }
  .toc a:hover { text-decoration: underline; }
  @media (max-width: 768px) { .section { padding: 15px; } }
</style>

<header>
  <h1>Formulario de Derivadas</h1>
  <p>Guía exhaustiva de todas las reglas de derivación organizada por tipos de funciones</p>
</header>

<style>
  /* Floating notation switch */
  .notation-switch {
    position: fixed;
    top: 72px; /* below sticky site header */
    right: 16px;
    z-index: 999;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 999px;
    background: color-mix(in oklab, var(--card, #111827), #000 0%);
    border: 1px solid color-mix(in oklab, var(--fg, #e5e7eb) 12%, transparent);
    box-shadow: 0 6px 20px rgba(0,0,0,.18);
    color: var(--fg, #111827);
  }
  .notation-switch .lbl { font-size: 12px; opacity: .8; }
  .notation-switch .toggle { cursor: pointer; display: inline-flex; align-items: center; }
  .notation-switch input { display:none; }
  .notation-switch .track {
    width: 44px; height: 22px; border-radius: 999px; background: #9ca3af; position: relative; transition: background .2s ease;
    border: 1px solid rgba(0,0,0,.1);
  }
  .notation-switch .thumb {
    position: absolute; top: 1px; left: 1px; width: 18px; height: 18px; border-radius: 50%; background: #fff; transition: left .2s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,.25);
  }
  .notation-switch input:checked + .track { background: var(--accent, #10b981); }
  .notation-switch input:checked + .track .thumb { left: 23px; }
</style>

<div class="notation-switch" role="group" aria-label="Cambiar notación de derivadas">
  <span class="lbl">Lagrange</span>
  <label class="toggle">
    <input type="checkbox" id="notation-toggle" aria-label="Cambiar entre Lagrange y Leibniz" />
    <span class="track"><span class="thumb"></span></span>
  </label>
  <span class="lbl">Leibniz</span>
  <script>
    (function(){
      const KEY = 'notation_pref_derivadas';
      const toggle = document.getElementById('notation-toggle');
      if(!toggle) return;
      function getPref(){ try { return localStorage.getItem(KEY) || 'lagrange'; } catch(e){ return 'lagrange'; } }
      function setPref(v){ try { localStorage.setItem(KEY, v); } catch(e){} }
      function apply(mode){ if(window.applyDerivadasNotation){ window.applyDerivadasNotation(mode); } else { setPref(mode); } }
      // init from storage
      const pref = getPref();
      toggle.checked = (pref === 'leibniz');
      // ensure current mode applied on load
      apply(pref);
      toggle.addEventListener('change', function(){
        const mode = this.checked ? 'leibniz' : 'lagrange';
        setPref(mode);
        apply(mode);
      });
    })();
  </script>
</div>

<div class="section" id="interactive-derivadas">
  <h2>Canvas interactivo: función y recta tangente</h2>
  <p>Mueve el mouse sobre el lienzo para elegir el punto de tangencia. Función de ejemplo: f(x) = x²</p>
  <canvas id="cv-derivadas" width="800" height="320" style="width: 100%; max-width: 100%; border:1px solid #ddd; border-radius: 8px; background:#fff"></canvas>
  <p style="margin-top:8px; color:#374151;" id="info-derivadas"></p>
  <script>
    (function(){
      const canvas = document.getElementById('cv-derivadas');
      if(!canvas) return;
      const ctx = canvas.getContext('2d');
      const W = canvas.width, H = canvas.height;
      // Mundo matemático
      const xMin=-5, xMax=5, yMin=-3, yMax=9; // para f(x)=x^2
      const sx = W/(xMax-xMin), sy = H/(yMax-yMin);
      function X(x){ return (x - xMin)*sx; }
      function Y(y){ return H - (y - yMin)*sy; }
      function drawAxes(){
        // background grid
        ctx.lineWidth = 1; ctx.strokeStyle = '#e5e7eb';
        for(let x=Math.ceil(xMin); x<=xMax; x++){
          const Xp = X(x); ctx.beginPath(); ctx.moveTo(Xp,0); ctx.lineTo(Xp,H); ctx.stroke();
        }
        for(let y=Math.ceil(yMin); y<=yMax; y++){
          const Yp = Y(y); ctx.beginPath(); ctx.moveTo(0,Yp); ctx.lineTo(W,Yp); ctx.stroke();
        }
        // main axes
        ctx.strokeStyle = '#9ca3af'; ctx.lineWidth = 1.5;
        const xAxis = Y(0), yAxis = X(0);
        ctx.beginPath(); ctx.moveTo(0,xAxis); ctx.lineTo(W,xAxis); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(yAxis,0); ctx.lineTo(yAxis,H); ctx.stroke();

        // ticks and labels
        ctx.save();
        ctx.fillStyle = '#6b7280';
        ctx.font = '12px system-ui, Segoe UI, sans-serif';
        ctx.textAlign = 'center'; ctx.textBaseline = 'top';
        for(let x=Math.ceil(xMin); x<=xMax; x++){
          const Xp = X(x);
          ctx.strokeStyle = '#9ca3af'; ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(Xp, xAxis-4); ctx.lineTo(Xp, xAxis+4); ctx.stroke();
          if(x !== 0 && Xp>=0 && Xp<=W){ ctx.fillText(String(x), Xp, xAxis+6); }
        }
        ctx.textAlign = 'right'; ctx.textBaseline = 'middle';
        for(let y=Math.ceil(yMin); y<=yMax; y++){
          const Yp = Y(y);
          ctx.strokeStyle = '#9ca3af'; ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(yAxis-4, Yp); ctx.lineTo(yAxis+4, Yp); ctx.stroke();
          if(y !== 0 && Yp>=0 && Yp<=H){ ctx.fillText(String(y), yAxis-6, Yp); }
        }
        // axis labels
        ctx.textAlign = 'left'; ctx.textBaseline = 'top'; ctx.fillStyle = '#111827';
        ctx.fillText('x', W-12, xAxis+6);
        ctx.textAlign = 'right'; ctx.textBaseline = 'top';
        ctx.fillText('y', yAxis-6, 4);
        ctx.restore();
      }
      function f(x){ return x*x; }
      function df(x){ return 2*x; }
      function drawFunction(){
        ctx.lineWidth = 2; ctx.strokeStyle = '#3b82f6'; ctx.beginPath();
        for(let i=0;i<=W;i++){
          const x = xMin + i/sx;
          const y = f(x);
          const yy = Y(y);
          if(i===0){ ctx.moveTo(i, yy); } else { ctx.lineTo(i, yy); }
        }
        ctx.stroke();
      }
      function drawTangent(x0){
        const y0 = f(x0), m = df(x0);
        // y = m(x - x0) + y0
        const yAtMin = m*(xMin - x0)+y0;
        const yAtMax = m*(xMax - x0)+y0;
        ctx.lineWidth = 2; ctx.strokeStyle = '#ef4444';
        ctx.beginPath(); ctx.moveTo(X(xMin), Y(yAtMin)); ctx.lineTo(X(xMax), Y(yAtMax)); ctx.stroke();
        // punto
        ctx.fillStyle = '#ef4444'; ctx.beginPath(); ctx.arc(X(x0), Y(y0), 4, 0, Math.PI*2); ctx.fill();
      }

      function drawGuides(xp){
        const yp = f(xp);
        const px = X(xp), py = Y(yp);
        ctx.save();
        ctx.setLineDash([6,6]);
        ctx.strokeStyle = '#6366f1'; ctx.lineWidth = 1.2;
        // vertical to x-axis
        ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(px, Y(0)); ctx.stroke();
        // horizontal to y-axis
        ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(X(0), py); ctx.stroke();
        ctx.setLineDash([]);
        // labels near axes
        ctx.fillStyle = '#111827'; ctx.font = '12px system-ui, Segoe UI, sans-serif';
        ctx.textAlign = 'center'; ctx.textBaseline = 'bottom';
        ctx.fillText(`x = ${xp.toFixed(2)}`, px, Y(0)-4);
        ctx.textAlign = 'right'; ctx.textBaseline = 'middle';
        ctx.fillText(`f(x) = ${yp.toFixed(2)}`, X(0)-6, py);
        ctx.restore();
      }
      let x0 = 0.0;
      let locked = false; // click para fijar la marca
      function render(){
        ctx.clearRect(0,0,W,H);
        drawAxes();
        drawFunction();
        drawTangent(x0);
        drawGuides(x0);
        const info = document.getElementById('info-derivadas');
        if(info){ info.textContent = `x0 = ${x0.toFixed(2)}, f(x0) = ${(f(x0)).toFixed(2)}, f'(x0) = ${(df(x0)).toFixed(2)}`; }
      }
      function clamp(v,a,b){ return Math.max(a, Math.min(b, v)); }
      canvas.addEventListener('mousemove', (e)=>{
        if(locked) return;
        const r = canvas.getBoundingClientRect();
        const scaleX = canvas.width / r.width;
        const px = (e.clientX - r.left) * scaleX;
        const x = xMin + px/sx;
        x0 = clamp(x, xMin+0.1, xMax-0.1);
        render();
      });
      canvas.addEventListener('click', ()=>{ locked = !locked; });
      render();
    })();
  </script>
</div>

<div id="doc-derivadas-content">
  <div class="toc">
    <h3>Índice de Contenidos</h3>
    <ul>
      <li><a href="#ejercicios">0. Ejercicios</a></li>
      <li><a href="#basicas">1. Derivadas Básicas</a></li>
      <li><a href="#exponenciales">2. Funciones Exponenciales y Logarítmicas</a></li>
      <li><a href="#trigonometricas">3. Funciones Trigonométricas</a></li>
      <li><a href="#trig-inversas">4. Funciones Trigonométricas Inversas</a></li>
      <li><a href="#hiperbolicas">5. Funciones Hiperbólicas</a></li>
      <li><a href="#hiperb-inversas">6. Funciones Hiperbólicas Inversas</a></li>
      <li><a href="#producto">5. Regla del Producto</a></li>
      <li><a href="#cociente">6. Regla del Cociente</a></li>
      <li><a href="#cadena">7. Regla de la Cadena</a></li>
      <li><a href="#reglas-avanzadas">8. Combinación de Reglas</a></li>
      <li><a href="#orden-superior">8. Derivadas de Orden Superior</a></li>
      <li><a href="#implicitas">9. Derivación Implícita</a></li>
      <li><a href="#logaritmica">10. Derivación Logarítmica</a></li>
      <li><a href="#parametricas">11. Derivadas Paramétricas</a></li>
      <li><a href="#parciales">12. Derivadas Parciales</a></li>
    </ul>
  </div>

  <div class="section" id="ejercicios">
    <h2>Ejercicios de Derivadas</h2>
    <p>Genera ejercicios aleatorios por tema y revisa la solución paso a paso.</p>
    <style>
      .ex-controls { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin: 8px 0 14px; }
      .ex-controls select, .ex-controls button { padding: 8px 10px; border-radius: 10px; border:1px solid #d1d5db; background:#f9fafb; color:#111827; }
      #exd-new { background:#3b82f6; color:#fff; border-color:#3b82f6; }
      #exd-new:hover { filter: brightness(0.95); }
      #exd-reveal { background:#10b981; color:#0b2b22; border-color:#10b981; }
      #exd-reveal[aria-expanded="true"] { background:#6b7280; color:#fff; border-color:#6b7280; }
      .ex-card { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
      .ex-card h3 { margin:0 0 8px 0; color:#111827; }
      .ex-solution { display:none; margin-top:12px; border-top:1px dashed #d1d5db; padding-top:12px; }
      .ex-solution.visible { display:block; }
      .formula-section { background: #e8f4fc; border-left: 4px solid #3b82f6; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
      .steps-section { background: #f9f9f9; border-left: 4px solid #9ca3af; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
      .answer { background: #f0fdf4; border:1px dashed #10b981; border-radius: 8px; padding: 10px 12px; margin: 8px 0; }
      .badge { display:inline-block; padding:3px 8px; border-radius:999px; border:1px solid #d1d5db; font-size:12px; color:#111827; }
    </style>
    <div class="ex-controls">
      <label> Tema:
        <select id="exd-topic">
          <option value="basicas">Derivadas básicas</option>
          <option value="exponenciales">Exponenciales/Logarítmicas</option>
          <option value="trigonometricas">Trigonométricas</option>
          <option value="trig-inversas">Trigonométricas inversas</option>
          <option value="hiperbolicas">Hiperbólicas</option>
          <option value="hiperb-inversas">Hiperbólicas inversas</option>
          <option value="producto">Regla del producto</option>
          <option value="cociente">Regla del cociente</option>
          <option value="cadena">Regla de la cadena</option>
          <option value="reglas-avanzadas">Combinación de reglas</option>
          <option value="implicitas">Derivación implícita</option>
          <option value="logaritmica">Derivación logarítmica</option>
          <option value="parametricas">Paramétricas</option>
          <option value="orden-superior">Orden superior</option>
          <option value="parciales">Derivadas parciales</option>
        </select>
      </label>
      <label> Fórmula:
        <select id="exd-formula">
          <option value="">Aleatorio</option>
        </select>
      </label>
      <button id="exd-new">Nuevo ejercicio</button>
      <button id="exd-reveal" disabled>Mostrar solución</button>
      <a class="badge" id="exd-link" href="#" target="_self" rel="noopener">Ir a la teoría</a>
    </div>
    <div class="ex-card">
      <h3 id="exd-title">Ejercicio</h3>
      <div id="exd-problem">Selecciona un tema y pulsa "Nuevo ejercicio".</div>
      <div id="exd-solution" class="ex-solution"></div>
    </div>
    <script>
      (function(){
        const topic = document.getElementById('exd-topic');
        const btnNew = document.getElementById('exd-new');
        const btnReveal = document.getElementById('exd-reveal');
        const titleEl = document.getElementById('exd-title');
        const probEl = document.getElementById('exd-problem');
        const solEl = document.getElementById('exd-solution');
        const linkEl = document.getElementById('exd-link');
        const formulaSel = document.getElementById('exd-formula');

        function rnd(){ return Math.random(); }
        function rndInt(a,b){ return Math.floor(rnd()*(b-a+1))+a; }
        function choice(arr){ return arr[Math.floor(rnd()*arr.length)]; }

        const SECTION_LINK = {
          'basicas': '#basicas',
          'exponenciales': '#exponenciales',
          'trigonometricas': '#trigonometricas',
          'trig-inversas': '#trig-inversas',
          'hiperbolicas': '#hiperbolicas',
          'hiperb-inversas': '#hiperb-inversas',
          'producto': '#producto',
          'cociente': '#cociente',
          'cadena': '#cadena',
          'reglas-avanzadas': '#reglas-avanzadas',
          'implicitas': '#implicitas',
          'logaritmica': '#logaritmica',
          'parametricas': '#parametricas',
          'orden-superior': '#orden-superior',
          'parciales': '#parciales'
        };

        // Fórmulas disponibles por tema (cubriendo todas las mostradas en el documento)
        const FORMULAS = {
          'basicas': [
            {id:'poly', label:'Polinomio'},
            {id:'const', label:'Constante'},
            {id:'power', label:'Potencia x^n'},
            {id:'const-mult', label:'Múltiplo constante'},
            {id:'sum', label:'Suma / Resta'},
            {id:'sqrt', label:'Raíz (x^{1/2})'},
            {id:'recip', label:'Recíproca (1/x)'},
            {id:'recip-n', label:'Recíproca (1/x^n)'}
          ],
          'exponenciales': [
            {id:'e^x', label:'e^x'},
            {id:'a^x', label:'a^x'},
            {id:'a^u', label:'a^{u(x)}'},
            {id:'e^u', label:'e^{u(x)} (cadena)'},
            {id:'lnx', label:'ln(x)'},
            {id:'logax', label:'log_a(x)'},
            {id:'logau', label:'log_a(u(x))'},
            {id:'lnu', label:'ln(u(x)) (cadena)'}
          ],
          'trigonometricas': [
            {id:'sin', label:"(sin x)"},
            {id:'cos', label:"(cos x)"},
            {id:'tan', label:"(tan x)"},
            {id:'cot', label:"(cot x)"},
            {id:'sec', label:"(sec x)"},
            {id:'csc', label:"(csc x)"}
          ],
          'trig-inversas': [
            {id:'arcsin', label:'arcsin x'},
            {id:'arccos', label:'arccos x'},
            {id:'arctan', label:'arctan x'},
            {id:'arccot', label:'arccot x'},
            {id:'arcsec', label:'arcsec x'},
            {id:'arccsc', label:'arccsc x'}
          ],
          'hiperbolicas': [
            {id:'sinh', label:'sinh x'},
            {id:'cosh', label:'cosh x'},
            {id:'tanh', label:'tanh x'},
            {id:'coth', label:'coth x'},
            {id:'sech', label:'sech x'},
            {id:'csch', label:'csch x'}
          ],
          'hiperb-inversas': [
            {id:'arcsinh', label:'arcsinh x'},
            {id:'arccosh', label:'arccosh x'},
            {id:'arctanh', label:'arctanh x'},
            {id:'arccoth', label:'arccoth x'},
            {id:'arcsech', label:'arcsech x'},
            {id:'arccsch', label:'arccsch x'}
          ],
          'producto': [{id:'producto', label:'(gh)\''}],
          'cociente': [{id:'cociente', label:'(g/h)\''}],
          'cadena': [{id:'cadena', label:'g(h(x))\''}],
          'reglas-avanzadas': [
            {id:'prod-cadena', label:'Producto + Cadena'},
            {id:'coc-cadena', label:'Cociente + Cadena'}
          ],
          'implicitas': [{id:'implicitas', label:'Implícita genérica'}],
          'logaritmica': [{id:'logaritmica', label:'Derivación logarítmica'}],
          'parametricas': [{id:'parametricas', label:'dy/dx = (dy/dt)/(dx/dt)'}],
          'orden-superior': [{id:'orden-superior', label:'Orden superior'}],
          'parciales': [
            {id:'partial-x', label:'∂f/∂x'},
            {id:'partial-y', label:'∂f/∂y'}
          ]
        };

        function populateFormulas(){
          const t = topic.value;
          const arr = FORMULAS[t] || [];
          const prev = formulaSel.value;
          formulaSel.innerHTML = '<option value="">Aleatorio</option>' + arr.map(o=>`<option value="${o.id}">${o.label}</option>`).join('');
          if(prev && arr.find(o=>o.id===prev)) formulaSel.value = prev; else formulaSel.value = '';
        }

        function typeset(){ if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([probEl, solEl]); } }

        function buildExercise(kind, fid){
          // Devuelve: { title, problem, formula, steps[], answer }
          if(kind==='basicas'){
            // Si no viene fórmula, elige una entre todas las mostradas en la sección
            if(!fid){ fid = choice(FORMULAS['basicas']).id; }
            if(fid==='poly'){
              const terms = rndInt(2,4);
              let parts = [], dparts = [], steps=[];
              for(let i=0;i<terms;i++){
                const a = rndInt(-6,6) || 1; // evita 0
                const n = rndInt(1,5);
                const sign = (a>=0 && i>0) ? '+' : '';
                const coef = (Math.abs(a)===1? (n===0?`${a}`:(a===-1?'-':'')) : `${a}`);
                parts.push(`${sign}${coef}${n===0?'':`x${n===1?'':`^{${n}}`}`}`);
                const dcoef = a*n;
                const dsign = (dcoef>=0 && i>0) ? '+' : '';
                dparts.push(`${dsign}${dcoef===0?0:`${dcoef}${n-1===0?'':`x${n-1===1?'':`^{${n-1}}`}`}`}`);
                steps.push(`Termino ${i+1}: \\(${a}x^{${n}}\\) → \\(${a}\\cdot ${n} x^{${n-1}}\\)`);
              }
              const title='Derivada de un polinomio';
              const problem = `\\( f(x) = ${parts.join(' ')} \\)`;
              const formula = `Linealidad + Regla de la potencia`;
              const answer = `\\( f'(x) = ${dparts.join(' ')} \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='const'){
              const c=rndInt(-7,7);
              const title='Derivada de una constante';
              const problem = `\\( f(x) = ${c} \\)`;
              const formula = `\\( (c)' = 0 \\)`;
              const steps = [ `La derivada de toda constante es 0` ];
              const answer = `\\( f'(x) = 0 \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='power'){
              const n=rndInt(2,6);
              const title='Regla de la potencia';
              const problem = `\\( f(x) = x^{${n}} \\)`;
              const formula = `\\( (x^n)' = n x^{n-1} \\)`;
              const steps = [ `Aplica la fórmula con n=${n}` ];
              const answer = `\\( f'(x) = ${n}x^{${n-1}} \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='const-mult'){
              const a=rndInt(2,7), n=rndInt(1,5);
              const title='Múltiplo constante';
              const problem = `\\( f(x) = ${a} x^{${n}} \\)`;
              const formula = `\\( (cf)' = c f' \\)`;
              const steps = [ `Saca ${a}`, `Deriva potencia` ];
              const answer = `\\( f'(x) = ${a*n} x^{${n-1}} \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='sum'){
              const a=rndInt(1,5), b=rndInt(1,5);
              const title='Suma/Resta';
              const problem = `\\( f(x) = ${a}x^2 + ${b}x \\)`;
              const formula = `\\( (u\\pm v)' = u' \\pm v' \\)`;
              const steps = [ `Deriva cada término por separado` ];
              const answer = `\\( f'(x) = ${2*a}x + ${b} \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='sqrt'){
              const title='Potencia fraccionaria';
              const problem = `\\( f(x) = \\sqrt{x} = x^{1/2} \\)`;
              const formula = `\\( (x^{1/2})' = \\tfrac{1}{2} x^{-1/2} \\)`;
              const steps = [ `Convierte a potencia y aplica la regla` ];
              const answer = `\\( f'(x) = \\dfrac{1}{2\\sqrt{x}} \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='recip'){
              const title='Recíproca';
              const problem = `\\( f(x) = \\dfrac{1}{x} = x^{-1} \\)`;
              const formula = `\\( (x^{-1})' = -x^{-2} \\)`;
              const steps = [ `Usa n=-1` ];
              const answer = `\\( f'(x) = -\\dfrac{1}{x^2} \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='recip-n'){
              const n=rndInt(2,5);
              const title='Recíproca general';
              const problem = `\\( f(x) = \\dfrac{1}{x^{${n}}} = x^{-${n}} \\)`;
              const formula = `\\( (x^{-n})' = -n x^{-(n+1)} \\)`;
              const steps = [ `Aplica la regla con -n` ];
              const answer = `\\( f'(x) = -\\dfrac{${n}}{x^{${n+1}}} \\)`;
              return { title, problem, formula, steps, answer };
            }
          }
          if(kind==='producto'){
            const m=rndInt(1,3), k=rndInt(1,4);
            const title='Regla del producto';
            const problem = `\\( f(x) = x^{${m}} \\sin(${k}x) \\)`;
            const formula = `\\( (gh)' = g'h + gh' \\)`;
            const steps = [
              `\\( (x^{${m}})' = ${m}x^{${m-1}} \\)`,
              `\\( (\\sin(${k}x))' = ${k}\\cos(${k}x) \\)`,
              `Suma: \\( f'(x) = ${m}x^{${m-1}}\\sin(${k}x) + ${k}x^{${m}}\\cos(${k}x) \\)`
            ];
            const answer = `\\( f'(x) = ${m}x^{${m-1}}\\sin(${k}x) + ${k}x^{${m}}\\cos(${k}x) \\)`;
            return { title, problem, formula, steps, answer };
          }
          if(kind==='cociente'){
            const title='Regla del cociente';
            const problem = `\\( f(x) = \\dfrac{x}{\\sin x} \\)`;
            const formula = `\\( (g/h)' = \\dfrac{g'h - gh'}{h^2} \\)`;
            const steps = [
              `\\( g=x, g'=1, h=\\sin x, h'= \\cos x \\)`,
              `\\( f'(x) = \\dfrac{\\sin x - x \\cos x}{\\sin^2 x} \\)`
            ];
            const answer = `\\( f'(x) = \\dfrac{\\sin x - x \\cos x}{\\sin^2 x} \\)`;
            return { title, problem, formula, steps, answer };
          }
          if(kind==='cadena'){
            const title='Regla de la cadena';
            const problem = `\\( f(x) = \\sin(x^2) \\)`;
            const formula = `Si \\( f = g(h(x)) \\), entonces \\( f' = g'(h(x)) h'(x) \\)`;
            const steps = [
              `Externa: \\( g(u)=\\sin u, g'(u)=\\cos u \\)`,
              `Interna: \\( h(x)=x^2, h'(x)=2x \\)`,
              `\\( f'(x) = 2x \\cos(x^2) \\)`
            ];
            const answer = `\\( f'(x) = 2x \\cos(x^2) \\)`;
            return { title, problem, formula, steps, answer };
          }
          if(kind==='reglas-avanzadas'){
            if(fid==='prod-cadena' || !fid){
              const a=rndInt(2,4); const k=rndInt(2,5);
              const title='Producto + Cadena';
              const problem = `\\( f(x) = x^${a}\\, \\sin(${k}x) \\)`;
              const formula = `Producto y cadena`;
              const steps = [
                `\\( (gh)' = g'h + gh' \\)`,
                `\\( (x^${a})' = ${a}x^{${a-1}} \\)`,
                `\\( (\\sin(${k}x))' = ${k}\\cos(${k}x) \\)`
              ];
              const answer = `\\( f'(x) = ${a}x^{${a-1}}\\sin(${k}x) + ${k}x^{${a}}\\cos(${k}x) \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='coc-cadena'){
              const k=rndInt(2,5);
              const title='Cociente + Cadena';
              const problem = `\\( f(x) = \\dfrac{\\sin(${k}x)}{x^2+1} \\)`;
              const formula = `Cociente y cadena`;
              const steps = [
                `\\( (g/h)' = (g'h-gh')/h^2 \\)`,
                `\\( g'= ${k}\\cos(${k}x) \\)`,
                `\\( h' = 2x \\)`
              ];
              const answer = `\\( f'(x) = \\dfrac{${k}\\cos(${k}x)(x^2+1) - \\sin(${k}x)\\cdot 2x}{(x^2+1)^2} \\)`;
              return { title, problem, formula, steps, answer };
            }
            fid = choice(FORMULAS['reglas-avanzadas']).id; return buildExercise(kind,fid);
          }
          if(kind==='trigonometricas'){
            if(!fid){ fid = choice(FORMULAS['trigonometricas']).id; }
            const a=rndInt(1,5);
            if(fid==='sin') return { title:'Derivada de seno', problem:`\\( f(x) = \\sin(${a}x) \\)`, formula:`Cadena + seno`, steps:[`u=${a}x, u'=${a}`], answer:`\\( f'(x) = ${a}\\cos(${a}x) \\)` };
            if(fid==='cos') return { title:'Derivada de coseno', problem:`\\( f(x) = \\cos(${a}x) \\)`, formula:`Cadena + coseno`, steps:[`u=${a}x`], answer:`\\( f'(x) = -${a}\\sin(${a}x) \\)` };
            if(fid==='tan') return { title:'Derivada de tangente', problem:`\\( f(x) = \\tan(${a}x) \\)`, formula:`Cadena + tan`, steps:[`u=${a}x`], answer:`\\( f'(x) = ${a}\\sec^2(${a}x) \\)` };
            if(fid==='cot') return { title:'Derivada de cotangente', problem:`\\( f(x) = \\cot(${a}x) \\)`, formula:`Cadena + cot`, steps:[`u=${a}x`], answer:`\\( f'(x) = -${a}\\csc^2(${a}x) \\)` };
            if(fid==='sec') return { title:'Derivada de secante', problem:`\\( f(x) = \\sec(${a}x) \\)`, formula:`Cadena + sec`, steps:[`u=${a}x`], answer:`\\( f'(x) = ${a}\\sec(${a}x)\\tan(${a}x) \\)` };
            if(fid==='csc') return { title:'Derivada de cosecante', problem:`\\( f(x) = \\csc(${a}x) \\)`, formula:`Cadena + csc`, steps:[`u=${a}x`], answer:`\\( f'(x) = -${a}\\csc(${a}x)\\cot(${a}x) \\)` };
          }
          if(kind==='exponenciales'){
            if(!fid){ fid = choice(FORMULAS['exponenciales']).id; }
            if(fid==='e^x') return { title:'Exponencial natural', problem:`\\( f(x)=e^x \\)`, formula:`\\( (e^x)' = e^x \\)`, steps:[`Derivada igual a sí misma`], answer:`\\( f'(x)=e^x \\)` };
            if(fid==='a^x'){ const a=rndInt(2,7); return { title:'Exponencial base a', problem:`\\( f(x)=${a}^x \\)`, formula:`\\( (a^x)'=a^x\\ln a \\)`, steps:[`a>0, a\\ne1`], answer:`\\( f'(x)=${a}^x\\ln ${a} \\)` }; }
            if(fid==='e^u'){ const c=rndInt(2,5); return { title:'Exponencial compuesta', problem:`\\( f(x)=e^{${c}x^2} \\)`, formula:`Cadena: e^{u}u'`, steps:[`u=${c}x^2, u'=${2*c}x`], answer:`\\( f'(x)=e^{${c}x^2}\\cdot ${2*c}x \\)` }; }
            if(fid==='lnx') return { title:'Logaritmo natural', problem:`\\( f(x)=\\ln x \\)`, formula:`\\( (\\ln x)'=1/x \\)`, steps:[`x>0`], answer:`\\( f'(x)=1/x \\)` };
            if(fid==='logax'){ const a=rndInt(2,9); return { title:'Logaritmo base a', problem:`\\( f(x)=\\log_{${a}} x \\)`, formula:`\\( (\\log_a x)'=1/(x\\ln a) \\)`, steps:[`x>0`], answer:`\\( f'(x)=\\dfrac{1}{x\\ln ${a}} \\)` }; }
            if(fid==='lnu'){ const k=rndInt(2,5); return { title:'Logaritmo compuesto', problem:`\\( f(x)=\\ln(x^{${k}}+1) \\)`, formula:`Cadena: (\\ln u)'=u'/u`, steps:[`u=x^{${k}}+1, u'=${k}x^{${k-1}}`], answer:`\\( f'(x)=\\dfrac{${k}x^{${k-1}}}{x^{${k}}+1} \\)` }; }
          }

          if(kind==='trig-inversas'){
            if(!fid){ fid = choice(FORMULAS['trig-inversas']).id; }
            const a=rndInt(1,4);
            if(fid==='arcsin') return { title:'Derivada de arcsin', problem:`\\( f(x)=\\arcsin(${a}x) \\)`, formula:`Cadena + arcsin`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{\\sqrt{1-(${a}x)^2}} \\)` };
            if(fid==='arccos') return { title:'Derivada de arccos', problem:`\\( f(x)=\\arccos(${a}x) \\)`, formula:`Cadena + arccos`, steps:[`u=${a}x`], answer:`\\( f'(x)=-\\dfrac{${a}}{\\sqrt{1-(${a}x)^2}} \\)` };
            if(fid==='arctan') return { title:'Derivada de arctan', problem:`\\( f(x)=\\arctan(${a}x) \\)`, formula:`Cadena + arctan`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{1+(${a}x)^2} \\)` };
            if(fid==='arccot') return { title:'Derivada de arccot', problem:`\\( f(x)=\\text{arccot}(${a}x) \\)`, formula:`Cadena + arccot`, steps:[`u=${a}x`], answer:`\\( f'(x)=-\\dfrac{${a}}{1+(${a}x)^2} \\)` };
            if(fid==='arcsec') return { title:'Derivada de arcsec', problem:`\\( f(x)=\\text{arcsec}(${a}x) \\)`, formula:`Cadena + arcsec`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{|${a}x|\\,\\sqrt{(${a}x)^2-1}} \\)` };
            if(fid==='arccsc') return { title:'Derivada de arccsc', problem:`\\( f(x)=\\text{arccsc}(${a}x) \\)`, formula:`Cadena + arccsc`, steps:[`u=${a}x`], answer:`\\( f'(x)=-\\dfrac{${a}}{|${a}x|\\,\\sqrt{(${a}x)^2-1}} \\)` };
          }

          if(kind==='hiperbolicas'){
            if(!fid){ fid = choice(FORMULAS['hiperbolicas']).id; }
            const a=rndInt(1,4), chain=[`u=${a}x, u'=${a}`];
            if(fid==='sinh') return { title:'Derivada de sinh', problem:`\\( f(x)=\\sinh(${a}x) \\)`, formula:`(sinh)'=cosh`, steps:chain, answer:`\\( f'(x)=${a}\\cosh(${a}x) \\)` };
            if(fid==='cosh') return { title:'Derivada de cosh', problem:`\\( f(x)=\\cosh(${a}x) \\)`, formula:`(cosh)'=sinh`, steps:chain, answer:`\\( f'(x)=${a}\\sinh(${a}x) \\)` };
            if(fid==='tanh') return { title:'Derivada de tanh', problem:`\\( f(x)=\\tanh(${a}x) \\)`, formula:`(tanh)'=sech^2`, steps:chain, answer:`\\( f'(x)=${a}\\,\\text{sech}^2(${a}x) \\)` };
            if(fid==='coth') return { title:'Derivada de coth', problem:`\\( f(x)=\\coth(${a}x) \\)`, formula:`(coth)'=-csch^2`, steps:chain, answer:`\\( f'(x)=-${a}\\,\\text{csch}^2(${a}x) \\)` };
            if(fid==='sech') return { title:'Derivada de sech', problem:`\\( f(x)=\\text{sech}(${a}x) \\)`, formula:`(sech)'=-sech tanh`, steps:chain, answer:`\\( f'(x)=-${a}\\,\\text{sech}(${a}x)\\tanh(${a}x) \\)` };
            if(fid==='csch') return { title:'Derivada de csch', problem:`\\( f(x)=\\text{csch}(${a}x) \\)`, formula:`(csch)'=-csch coth`, steps:chain, answer:`\\( f'(x)=-${a}\\,\\text{csch}(${a}x)\\coth(${a}x) \\)` };
          }

          if(kind==='hiperb-inversas'){
            if(!fid){ fid = choice(FORMULAS['hiperb-inversas']).id; }
            const a=rndInt(1,4);
            if(fid==='arcsinh') return { title:'Derivada de arcsinh', problem:`\\( f(x)=\\text{arcsinh}(${a}x) \\)`, formula:`(arcsinh)'=1/\\sqrt{1+x^2}`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{\\sqrt{1+(${a}x)^2}} \\)` };
            if(fid==='arccosh') return { title:'Derivada de arccosh', problem:`\\( f(x)=\\text{arccosh}(${a}x) \\)`, formula:`(arccosh)'=1/\\sqrt{x^2-1}`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{\\sqrt{(${a}x)^2-1}} \\)` };
            if(fid==='arctanh') return { title:'Derivada de arctanh', problem:`\\( f(x)=\\text{arctanh}(${a}x) \\)`, formula:`(arctanh)'=1/(1-x^2)`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{1-(${a}x)^2} \\)` };
            if(fid==='arccoth') return { title:'Derivada de arccoth', problem:`\\( f(x)=\\text{arccoth}(${a}x) \\)`, formula:`(arccoth)'=1/(1-x^2)`, steps:[`u=${a}x`], answer:`\\( f'(x)=\\dfrac{${a}}{1-(${a}x)^2} \\)` };
            if(fid==='arcsech') return { title:'Derivada de arcsech', problem:`\\( f(x)=\\text{arcsech}(${a}x) \\)`, formula:`(arcsech)'=-1/(x\\sqrt{1-x^2})`, steps:[`u=${a}x`], answer:`\\( f'(x)=-\\dfrac{${a}}{(${a}x)\\sqrt{1-(${a}x)^2}} \\)` };
            if(fid==='arccsch') return { title:'Derivada de arccsch', problem:`\\( f(x)=\\text{arccsch}(${a}x) \\)`, formula:`(arccsch)'=-1/(|x|\\sqrt{1+x^2})`, steps:[`u=${a}x`], answer:`\\( f'(x)=-\\dfrac{${a}}{|${a}x|\\sqrt{1+(${a}x)^2}} \\)` };
          }
          if(kind==='implicitas'){
            const R=rndInt(2,6);
            const title='Derivación implícita';
            const problem = `\\( x^2 + y^2 = ${R*R} \\)`;
            const formula = `Deriva ambos lados y despeja \\( dy/dx \\)`;
            const steps = [
              `\\( 2x + 2y \\frac{dy}{dx} = 0 \\)`,
              `\\( \\frac{dy}{dx} = - \\dfrac{x}{y} \\)`
            ];
            const answer = `\\( \\dfrac{dy}{dx} = - \\dfrac{x}{y} \\)`;
            return { title, problem, formula, steps, answer };
          }
          if(kind==='logaritmica'){
            const title='Derivación logarítmica';
            const problem = `\\( y = x^x \\)`;
            const formula = `Toma logaritmos y deriva: \\( \\ln y = x \\ln x \\)`;
            const steps = [
              `\\( \\frac{1}{y}y' = \\ln x + 1 \\)`,
              `Sustituye \\( y \\)`
            ];
            const answer = `\\( y' = x^x( \\ln x + 1) \\)`;
            return { title, problem, formula, steps, answer };
          }
          if(kind==='parametricas'){
            const title='Derivadas paramétricas';
            const problem = `\\( x=\\cos t,\\; y=\\sin t \\)`;
            const formula = `\\( \\frac{dy}{dx} = \\frac{dy/dt}{dx/dt} \\)`;
            const steps = [ `\\( dy/dt = \\cos t,\\; dx/dt = -\\sin t \\)` ];
            const answer = `\\( \\frac{dy}{dx} = - \\cot t \\)`;
            return { title, problem, formula, steps, answer };
          }
          if(kind==='parciales'){
            const a=rndInt(1,4), b=rndInt(1,4);
            if(fid==='partial-x' || !fid){
              const title='Derivada parcial ∂/∂x';
              const problem = `\\( f(x,y) = ${a}x^2y + ${b}xy^2 \\)`;
              const formula = `\\( \\frac{\\partial}{\\partial x}(x^ny^m) = n x^{n-1}y^m \\)`;
              const steps = [ `Trata y como constante` ];
              const answer = `\\( f_x = ${2*a}xy + ${b}y^2 \\)`;
              return { title, problem, formula, steps, answer };
            }
            if(fid==='partial-y'){
              const title='Derivada parcial ∂/∂y';
              const problem = `\\( f(x,y) = ${a}x^2y + ${b}xy^2 \\)`;
              const formula = `\\( \\frac{\\partial}{\\partial y}(x^ny^m) = m x^{n}y^{m-1} \\)`;
              const steps = [ `Trata x como constante` ];
              const answer = `\\( f_y = ${a}x^2 + ${2*b}xy \\)`;
              return { title, problem, formula, steps, answer };
            }
            fid = choice(FORMULAS['parciales']).id; return buildExercise(kind,fid);
          }
          // orden superior
          const title='Derivadas de orden superior';
          const problem = `\\( f(x) = x^4 \\)`;
          const formula = `Aplica derivación repetida`;
          const steps = [ `\\( f'(x)=4x^3 \\)`, `\\( f''(x)=12x^2 \\)`, `\\( f'''(x)=24x \\)`, `\\( f^{(4)}(x)=24 \\)` ];
          const answer = `\\( f^{(4)}(x)=24 \\)`;
          return { title, problem, formula, steps, answer };
        }

        function updateLink(kind){
          const href = SECTION_LINK[kind] || '#basicas';
          linkEl.href = href;
        }

        function renderExercise(kind){
          const fid = formulaSel.value || '';
          const ex = buildExercise(kind, fid);
          titleEl.textContent = ex.title;
          probEl.innerHTML = ex.problem;
          solEl.classList.remove('visible');
          // Reset reveal button state on new exercise
          btnReveal.textContent = 'Mostrar solución';
          btnReveal.setAttribute('aria-expanded', 'false');
          solEl.innerHTML = [
            `<div class="formula-section"><h5>Fórmula aplicada</h5><div>${ex.formula}</div></div>`,
            `<div class="steps-section"><h5>Desarrollo</h5>${ex.steps.map(s=>`<p>${s}</p>`).join('')}</div>`,
            `<div class="answer"><strong>Respuesta final:</strong> ${ex.answer}</div>`
          ].join('');
          btnReveal.disabled = false;
          updateLink(kind);
          typeset();
        }

        btnNew.addEventListener('click', ()=>{
          const k = topic.value;
          renderExercise(k);
        });
        topic.addEventListener('change', ()=>{ populateFormulas(); updateLink(topic.value); });
        populateFormulas();
        btnReveal.addEventListener('click', ()=>{
          const vis = solEl.classList.toggle('visible');
          btnReveal.textContent = vis ? 'Ocultar solución' : 'Mostrar solución';
          btnReveal.setAttribute('aria-expanded', vis ? 'true' : 'false');
          typeset();
        });
        // init
        updateLink(topic.value);
      })();
    </script>
  </div>

  <div class="section" id="basicas">
    <h2>1. Derivadas Básicas</h2>
    <h3>Reglas Fundamentales</h3>
    <div class="formula"><strong>Derivada de una constante:</strong> Si \( f(x) = c \), entonces \( f'(x) = 0 \)</div>
    <div class="formula"><strong>Regla de la potencia:</strong> Si \( f(x) = x^n \), entonces \( f'(x) = n \cdot x^{n-1} \)</div>
    <div class="formula"><strong>Regla del múltiplo constante:</strong> Si \( f(x) = c \cdot g(x) \), entonces \( f'(x) = c \cdot g'(x) \)</div>
    <div class="formula"><strong>Regla de la suma/resta:</strong> Si \( f(x) = g(x) \pm h(x) \), entonces \( f'(x) = g'(x) \pm h'(x) \)</div>
    <div class="formula"><strong>Derivada de un polinomio:</strong> Si \( f(x) = \sum_{k=0}^{m} a_k x^{n_k} \), entonces \( f'(x) = \sum_{k=0}^{m} a_k n_k x^{n_k-1} \)</div>
    
    <h3>Casos especiales de la regla de la potencia:</h3>
    <table>
      <tr><th>Función</th><th>Derivada</th><th>Observación</th></tr>
      <tr><td>\( f(x) = x \)</td><td>\( f'(x) = 1 \)</td><td>Caso n=1</td></tr>
      <tr><td>\( f(x) = \sqrt{x} = x^{1/2} \)</td><td>\( f'(x) = \frac{1}{2\sqrt{x}} \)</td><td>Exponente fraccionario</td></tr>
      <tr><td>\( f(x) = \frac{1}{x} = x^{-1} \)</td><td>\( f'(x) = -\frac{1}{x^2} \)</td><td>Exponente negativo</td></tr>
      <tr><td>\( f(x) = \frac{1}{x^n} = x^{-n} \)</td><td>\( f'(x) = -\frac{n}{x^{n+1}} \)</td><td>Potencia negativa general</td></tr>
    </table>
    
    <div class="example"><strong>Ejemplos detallados:</strong><br>
      • \( f(x) = 3x^4 + 2x^2 - 5 \) → \( f'(x) = 12x^3 + 4x \)<br>
      • \( f(x) = \frac{2}{x^3} + \sqrt{x} \) → \( f'(x) = -\frac{6}{x^4} + \frac{1}{2\sqrt{x}} \)<br>
      • \( f(x) = 4x^{3/2} - \frac{3}{x} \) → \( f'(x) = 6\sqrt{x} + \frac{3}{x^2} \)
    </div>
  </div>

  <div class="section" id="exponenciales">
    <h2>2. Derivadas de Funciones Exponenciales y Logarítmicas</h2>
    <table>
      <tr><th>Función</th><th>Derivada</th><th>Observación</th></tr>
      <tr><td>\( f(x) = e^x \)</td><td>\( f'(x) = e^x \)</td><td>La exponencial natural es su propia derivada</td></tr>
      <tr><td>\( f(x) = a^x \)</td><td>\( f'(x) = a^x \cdot \ln(a) \)</td><td>Para cualquier base a > 0, a ≠ 1</td></tr>
      <tr><td>\( f(x) = a^{u(x)} \)</td><td>\( f'(x) = a^{u(x)} \ln(a)\, u'(x) \)</td><td>Regla de la cadena</td></tr>
      <tr><td>\( f(x) = e^{u(x)} \)</td><td>\( f'(x) = e^{u(x)} \cdot u'(x) \)</td><td>Usar regla de la cadena</td></tr>
      <tr><td>\( f(x) = \ln(x) \)</td><td>\( f'(x) = \frac{1}{x} \)</td><td>Logaritmo natural, x > 0</td></tr>
      <tr><td>\( f(x) = \log_a(x) \)</td><td>\( f'(x) = \frac{1}{x \cdot \ln(a)} \)</td><td>Logaritmo en base a</td></tr>
      <tr><td>\( f(x) = \log_a(u(x)) \)</td><td>\( f'(x) = \dfrac{u'(x)}{u(x)\,\ln(a)} \)</td><td>Regla de la cadena</td></tr>
      <tr><td>\( f(x) = \ln(u(x)) \)</td><td>\( f'(x) = \frac{u'(x)}{u(x)} \)</td><td>Usar regla de la cadena</td></tr>
    </table>
    
    <div class="example"><strong>Ejemplos con regla de la cadena:</strong><br>
      • \( f(x) = e^{3x^2} \) → \( f'(x) = e^{3x^2} \cdot 6x \)<br>
      • \( f(x) = \ln(x^2 + 1) \) → \( f'(x) = \frac{2x}{x^2 + 1} \)<br>
      • \( f(x) = 2^{\sin x} \) → \( f'(x) = 2^{\sin x} \cdot \ln(2) \cdot \cos x \)
    </div>
  </div>

  <div class="section" id="trigonometricas">
    <h2>3. Derivadas de Funciones Trigonométricas</h2>
    <table>
      <tr><th>Función</th><th>Derivada</th></tr>
      <tr><td>\( f(x) = \sin(x) \)</td><td>\( f'(x) = \cos(x) \)</td></tr>
      <tr><td>\( f(x) = \cos(x) \)</td><td>\( f'(x) = -\sin(x) \)</td></tr>
      <tr><td>\( f(x) = \tan(x) \)</td><td>\( f'(x) = \sec^2(x) \)</td></tr>
      <tr><td>\( f(x) = \cot(x) \)</td><td>\( f'(x) = -\csc^2(x) \)</td></tr>
      <tr><td>\( f(x) = \sec(x) \)</td><td>\( f'(x) = \sec(x)\tan(x) \)</td></tr>
      <tr><td>\( f(x) = \csc(x) \)</td><td>\( f'(x) = -\csc(x)\cot(x) \)</td></tr>
    </table>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = \sin(3x) \), entonces \( f'(x) = 3\cos(3x) \) (aplicando regla de la cadena)</div>
  </div>

  <div class="section" id="trig-inversas">
    <h2>4. Derivadas de Funciones Trigonométricas Inversas</h2>
    <table>
      <tr><th>Función</th><th>Derivada</th></tr>
      <tr><td>\( f(x) = \arcsin(x) \)</td><td>\( f'(x) = \frac{1}{\sqrt{1-x^2}} \)</td></tr>
      <tr><td>\( f(x) = \arccos(x) \)</td><td>\( f'(x) = -\frac{1}{\sqrt{1-x^2}} \)</td></tr>
      <tr><td>\( f(x) = \arctan(x) \)</td><td>\( f'(x) = \frac{1}{1+x^2} \)</td></tr>
      <tr><td>\( f(x) = \text{arccot}(x) \)</td><td>\( f'(x) = -\frac{1}{1+x^2} \)</td></tr>
      <tr><td>\( f(x) = \text{arcsec}(x) \)</td><td>\( f'(x) = \frac{1}{|x|\sqrt{x^2-1}} \)</td></tr>
      <tr><td>\( f(x) = \text{arccsc}(x) \)</td><td>\( f'(x) = -\frac{1}{|x|\sqrt{x^2-1}} \)</td></tr>
    </table>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = \arctan(2x) \), entonces \( f'(x) = \frac{2}{1+4x^2} \)</div>
  </div>

  <div class="section" id="hiperbolicas">
    <h2>5. Derivadas de Funciones Hiperbólicas</h2>
    <table>
      <tr><th>Función</th><th>Derivada</th></tr>
      <tr><td>\( f(x) = \sinh(x) \)</td><td>\( f'(x) = \cosh(x) \)</td></tr>
      <tr><td>\( f(x) = \cosh(x) \)</td><td>\( f'(x) = \sinh(x) \)</td></tr>
      <tr><td>\( f(x) = \tanh(x) \)</td><td>\( f'(x) = \text{sech}^2(x) \)</td></tr>
      <tr><td>\( f(x) = \coth(x) \)</td><td>\( f'(x) = -\text{csch}^2(x) \)</td></tr>
      <tr><td>\( f(x) = \text{sech}(x) \)</td><td>\( f'(x) = -\text{sech}(x)\tanh(x) \)</td></tr>
      <tr><td>\( f(x) = \text{csch}(x) \)</td><td>\( f'(x) = -\text{csch}(x)\coth(x) \)</td></tr>
    </table>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = \cosh(3x) \), entonces \( f'(x) = 3\sinh(3x) \)</div>
  </div>

  <div class="section" id="hiperb-inversas">
    <h2>6. Derivadas de Funciones Hiperbólicas Inversas</h2>
    <table>
      <tr><th>Función</th><th>Derivada</th></tr>
      <tr><td>\( f(x) = \text{arcsinh}(x) \)</td><td>\( f'(x) = \frac{1}{\sqrt{1+x^2}} \)</td></tr>
      <tr><td>\( f(x) = \text{arccosh}(x) \)</td><td>\( f'(x) = \frac{1}{\sqrt{x^2-1}} \)</td></tr>
      <tr><td>\( f(x) = \text{arctanh}(x) \)</td><td>\( f'(x) = \frac{1}{1-x^2} \)</td></tr>
      <tr><td>\( f(x) = \text{arccoth}(x) \)</td><td>\( f'(x) = \frac{1}{1-x^2} \)</td></tr>
      <tr><td>\( f(x) = \text{arcsech}(x) \)</td><td>\( f'(x) = -\frac{1}{x\sqrt{1-x^2}} \)</td></tr>
      <tr><td>\( f(x) = \text{arccsch}(x) \)</td><td>\( f'(x) = -\frac{1}{|x|\sqrt{1+x^2}} \)</td></tr>
    </table>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = \text{arctanh}(x^2) \), entonces \( f'(x) = \frac{2x}{1-x^4} \)</div>
  </div>

  <div class="section" id="producto">
    <h2>5. Regla del Producto</h2>
    <div class="formula">Si \( f(x) = g(x) \cdot h(x) \), entonces \( f'(x) = g'(x) \cdot h(x) + g(x) \cdot h'(x) \)</div>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = x^2 \cdot \sin(x) \), entonces \( f'(x) = 2x \cdot \sin(x) + x^2 \cdot \cos(x) \)</div>
    <div class="note"><strong>Mnemónica:</strong> "Primera por segunda + primera derivada por segunda derivada"</div>
  </div>

  <div class="section" id="cociente">
    <h2>6. Regla del Cociente</h2>
    <div class="formula">Si \( f(x) = \frac{g(x)}{h(x)} \), entonces \( f'(x) = \frac{g'(x) \cdot h(x) - g(x) \cdot h'(x)}{[h(x)]^2} \)</div>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = \frac{x}{\sin(x)} \), entonces \( f'(x) = \frac{\sin(x) - x\cos(x)}{\sin^2(x)} \)</div>
    <div class="note"><strong>Mnemónica:</strong> "Denominador por derivada del numerador menos numerador por derivada del denominador, todo sobre denominador al cuadrado"</div>
  </div>

  <div class="section" id="cadena">
    <h2>7. Regla de la Cadena</h2>
    <div class="formula"><strong>Forma básica:</strong> Si \( f(x) = g(h(x)) \), entonces \( f'(x) = g'(h(x)) \cdot h'(x) \)</div>
    <div class="formula"><strong>Notación de Leibniz:</strong> \( \frac{dy}{dx} = \frac{dy}{du} \cdot \frac{du}{dx} \) donde \( u = h(x) \) y \( y = g(u) \)</div>
    
    <h3>Ejemplos paso a paso:</h3>
    <div class="example">
      <strong>Ejemplo 1:</strong> \( f(x) = \sin(x^2) \)<br>
      • Función externa: \( g(u) = \sin(u) \) → \( g'(u) = \cos(u) \)<br>
      • Función interna: \( h(x) = x^2 \) → \( h'(x) = 2x \)<br>
      • Resultado: \( f'(x) = \cos(x^2) \cdot 2x = 2x\cos(x^2) \)
    </div>
    
    <div class="example">
      <strong>Ejemplo 2:</strong> \( f(x) = e^{3x+1} \)<br>
      • Función externa: \( g(u) = e^u \) → \( g'(u) = e^u \)<br>
      • Función interna: \( h(x) = 3x+1 \) → \( h'(x) = 3 \)<br>
      • Resultado: \( f'(x) = e^{3x+1} \cdot 3 = 3e^{3x+1} \)
    </div>
    
    <div class="example">
      <strong>Ejemplo 3:</strong> \( f(x) = \sqrt{x^2+1} = (x^2+1)^{1/2} \)<br>
      • Función externa: \( g(u) = u^{1/2} \) → \( g'(u) = \frac{1}{2}u^{-1/2} \)<br>
      • Función interna: \( h(x) = x^2+1 \) → \( h'(x) = 2x \)<br>
      • Resultado: \( f'(x) = \frac{1}{2}(x^2+1)^{-1/2} \cdot 2x = \frac{x}{\sqrt{x^2+1}} \)
    </div>
    
    <div class="note"><strong>Estrategia:</strong> Identifica la función "de afuera hacia adentro" y deriva cada capa multiplicando por la derivada de la siguiente.</div>
    <div class="important"><strong>Regla de oro:</strong> Siempre multiplica por la derivada de lo que está "adentro".</div>
  </div>

  <div class="section" id="reglas-avanzadas">
    <h2>8. Combinación de Reglas</h2>
    <div class="example">
      <strong>Producto + Cadena:</strong> \( f(x) = x^2 \sin(3x) \)<br>
      \( f'(x) = 2x \sin(3x) + x^2 \cos(3x) \cdot 3 = 2x\sin(3x) + 3x^2\cos(3x) \)
    </div>
    
    <div class="example">
      <strong>Cociente + Cadena:</strong> \( f(x) = \frac{\sin(2x)}{x^2+1} \)<br>
      \( f'(x) = \frac{\cos(2x) \cdot 2 \cdot (x^2+1) - \sin(2x) \cdot 2x}{(x^2+1)^2} \)
    </div>
  </div>

  <div class="section" id="orden-superior">
    <h2>8. Derivadas de Orden Superior</h2>
    <div class="formula"><strong>Segunda derivada:</strong> \( f''(x) = \frac{d}{dx}[f'(x)] \)</div>
    <div class="formula"><strong>Tercera derivada:</strong> \( f'''(x) = \frac{d}{dx}[f''(x)] \)</div>
    <div class="formula"><strong>Enésima derivada:</strong> \( f^{(n)}(x) = \frac{d^n}{dx^n}[f(x)] \)</div>
    <div class="example"><strong>Ejemplo:</strong> Si \( f(x) = x^4 \), entonces: \( f'(x) = 4x^3 \), \( f''(x) = 12x^2 \), \( f'''(x) = 24x \), \( f^{(4)}(x) = 24 \), \( f^{(5)}(x) = 0 \)</div>
  </div>

  <div class="section" id="implicitas">
    <h2>9. Derivación Implícita</h2>
    <div class="formula">Técnica para derivar funciones definidas implícitamente mediante una ecuación.</div>
    <div class="example"><strong>Ejemplo:</strong> Para la ecuación \( x^2 + y^2 = 25 \), derivamos implícitamente: \( 2x + 2y \cdot \frac{dy}{dx} = 0 \) ⇒ \( \frac{dy}{dx} = -\frac{x}{y} \)</div>
    <div class="note"><strong>Nota:</strong> En derivación implícita, tratamos y como función de x y aplicamos la regla de la cadena al derivar términos con y.</div>
  </div>

  <div class="section" id="logaritmica">
    <h2>10. Derivación Logarítmica</h2>
    <div class="formula">Técnica útil para funciones complejas, especialmente del tipo \( f(x) = [g(x)]^{h(x)} \)</div>
    <div class="example"><strong>Ejemplo:</strong> Para \( y = x^x \): \( \ln y = x \ln x \) → \( \frac{1}{y}y' = \ln x + 1 \) → \( y' = x^x(\ln x + 1) \)</div>
    <div class="note"><strong>Nota:</strong> Útil cuando la variable aparece en base y exponente.</div>
  </div>

  <div class="section" id="parametricas">
    <h2>11. Derivadas de Funciones Paramétricas</h2>
    <div class="formula">Si \( x = f(t) \) y \( y = g(t) \), entonces \( \frac{dy}{dx} = \frac{g'(t)}{f'(t)} \)</div>
    <div class="example"><strong>Ejemplo:</strong> Para \( x = \cos t \), \( y = \sin t \): \( \frac{dy}{dx} = -\cot t \)</div>
    <div class="note"><strong>Nota:</strong> \( \frac{d^2y}{dx^2} = \frac{d}{dt}(\frac{dy}{dx}) \cdot \frac{dt}{dx} \)</div>
  </div>

  <div class="section" id="parciales">
    <h2>12. Derivadas Parciales</h2>
    <div class="formula">Para funciones de varias variables, la derivada parcial con respecto a x se denota como \( \frac{\partial f}{\partial x} \)</div>
    <div class="example"><strong>Ejemplo:</strong> Para \( f(x,y) = x^2y + \sin(xy) \): \( \frac{\partial f}{\partial x} = 2xy + y\cos(xy) \), \( \frac{\partial f}{\partial y} = x^2 + x\cos(xy) \)</div>
    <div class="note"><strong>Nota:</strong> Derivadas mixtas como \( \frac{\partial^2 f}{\partial x \partial y} \)</div>
  </div>

  <div class="important">
    <h3>Consideraciones Finales</h3>
    <ul>
      <li>El dominio de la función derivada puede ser diferente al de la función original</li>
      <li>Algunas funciones no son derivables en ciertos puntos</li>
      <li>La notación de Leibniz \( \frac{dy}{dx} \) es útil para entender la derivada</li>
    </ul>
  </div>

</div> <!-- /doc-derivadas-content -->
<?php include __DIR__ . '/footer.php'; ?>
