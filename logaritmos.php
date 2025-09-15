<?php
$title = 'Formulario de Propiedades Logarítmicas';
$section = 'logaritmos';
$color = '#10b981'; // verde
include __DIR__ . '/header.php';
?>

<style>
  h2 { color: var(--fg); border-bottom: 2px solid var(--accent); padding-bottom: 10px; margin-top: 30px; }
  h3 { color: var(--accent); }
  .section { background: #ffffff; color: #111827; padding: 25px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .formula { background: #e0f6f2; padding: 15px; border-left: 5px solid var(--accent); margin: 15px 0; border-radius: 0 5px 5px 0; overflow-x: auto; }
  .example { background: #f9f9f9; padding: 15px; border-left: 5px solid #22c55e; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .note { background: #fff4e6; padding: 15px; border-left: 5px solid #f59e0b; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .important { background: #ffe6e6; padding: 15px; border-left: 5px solid #ef4444; margin: 15px 0; border-radius: 0 5px 5px 0; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; color: #111827; }
  th { background: var(--accent); color: #fff; }
  tr:hover { background: #eafaf8; }
  .toc { background: #ffffff; color: #111827; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .toc h3 { margin-top: 0; color: var(--fg); }
  .toc a { color: var(--accent); text-decoration: none; }
  .toc a:hover { text-decoration: underline; }
  @media (max-width: 768px) { .section { padding: 15px; } }
</style>

<header>
  <h1>Formulario de Propiedades Logarítmicas</h1>
  <p>Guía exhaustiva de propiedades, identidades y aplicaciones de los logaritmos</p>
</header>

<div class="section" id="interactive-logaritmos">
  <h2>Canvas interactivo: curva logarítmica</h2>
  <p>Haz clic en el lienzo para cambiar la base entre {e, 10, 2}. Se grafica y = log_b(x)</p>
  <canvas id="cv-log" width="800" height="320" style="width:100%; max-width:100%; border:1px solid #ddd; border-radius:8px; background:#fff"></canvas>
  <p style="margin-top:8px; color:#374151;" id="info-log"></p>
  <script>
    (function(){
      const canvas = document.getElementById('cv-log'); if(!canvas) return; const ctx=canvas.getContext('2d');
      const W=canvas.width, H=canvas.height; const bases=[Math.E,10,2]; let bi=0; let b=bases[bi];
      const xMin=0.05, xMax=10, yMin=-3, yMax=3; const sx=W/(xMax-xMin), sy=H/(yMax-yMin);
      const X=(x)=> (x-xMin)*sx, Y=(y)=> H-(y-yMin)*sy;
      function ln(x){ return Math.log(x); }
      function logb(x,base){ return ln(x)/ln(base); }
      function drawAxes(){
        ctx.lineWidth=1; ctx.strokeStyle='#e5e7eb';
        for(let x=1;x<=Math.floor(xMax);x++){ const Xp=X(x); ctx.beginPath(); ctx.moveTo(Xp,0); ctx.lineTo(Xp,H); ctx.stroke(); }
        for(let y=Math.ceil(yMin);y<=yMax;y++){ const Yp=Y(y); ctx.beginPath(); ctx.moveTo(0,Yp); ctx.lineTo(W,Yp); ctx.stroke(); }
        ctx.strokeStyle='#9ca3af'; ctx.lineWidth=1.5; const x0=X(1), y0=Y(0);
        ctx.beginPath(); ctx.moveTo(0,y0); ctx.lineTo(W,y0); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(x0,0); ctx.lineTo(x0,H); ctx.stroke();
      }
      function drawCurve(){
        ctx.lineWidth=2; ctx.strokeStyle='#10b981'; ctx.beginPath();
        let first=true; for(let i=0;i<=W;i++){
          const x = xMin + i/sx; const y = logb(x,b); const yy=Y(y);
          if(first){ ctx.moveTo(i,yy); first=false; } else { ctx.lineTo(i,yy); }
        } ctx.stroke();
      }
      function render(){ ctx.clearRect(0,0,W,H); drawAxes(); drawCurve(); const p=document.getElementById('info-log'); if(p) p.textContent = `Base b = ${b.toFixed(4)}, pasa por (1,0)`; }
      canvas.addEventListener('click', ()=>{ bi=(bi+1)%bases.length; b=bases[bi]; render(); });
      render();
    })();
  </script>
</div>

<div class="section" id="ejercicios">
  <h2>Ejercicios de Logaritmos</h2>
  <p>Genera ejercicios aleatorios por tema y revisa la solución paso a paso. Puedes elegir una fórmula específica o dejar "Aleatorio".</p>
  <style>
    .lx-controls { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin: 8px 0 14px; }
    .lx-controls select, .lx-controls button { padding: 8px 10px; border-radius: 10px; border:1px solid #d1d5db; background:#f9fafb; color:#111827; }
    #lx-new { background:#10b981; color:#fff; border-color:#10b981; }
    #lx-new:hover { filter: brightness(0.95); }
    #lx-reveal { background:#a7f3d0; color:#065f46; border-color:#34d399; }
    #lx-reveal[aria-expanded="true"] { background:#6b7280; color:#fff; border-color:#6b7280; }
    .lx-card { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
    .lx-card h3 { margin:0 0 8px 0; color:#111827; }
    .lx-solution { display:none; margin-top:12px; border-top:1px dashed #d1d5db; padding-top:12px; }
    .lx-solution.visible { display:block; }
    .formula-section { background: #e0f6f2; border-left: 4px solid #10b981; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
    .steps-section { background: #f9f9f9; border-left: 4px solid #9ca3af; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
    .answer { background: #f0fdf4; border:1px dashed #10b981; border-radius: 8px; padding: 10px 12px; margin: 8px 0; }
    .badge { display:inline-block; padding:3px 8px; border-radius:999px; border:1px solid #d1d5db; font-size:12px; color:#111827; }
  </style>
  <div class="lx-controls">
    <label> Tema:
      <select id="lx-topic">
        <option value="propiedades">Propiedades</option>
        <option value="cambio-base">Cambio de base</option>
        <option value="identidades">Identidades</option>
        <option value="ecuaciones">Ecuaciones</option>
        <option value="aplicaciones">Aplicaciones</option>
      </select>
    </label>
    <label> Fórmula:
      <select id="lx-formula">
        <option value="">Aleatorio</option>
      </select>
    </label>
    <button id="lx-new">Nuevo ejercicio</button>
    <button id="lx-reveal" disabled>Mostrar solución</button>
    <a class="badge" id="lx-link" href="#" target="_self" rel="noopener">Ir a la teoría</a>
  </div>
  <div class="lx-card">
    <h3 id="lx-title">Ejercicio</h3>
    <div id="lx-prob">Selecciona un tema y pulsa "Nuevo ejercicio".</div>
    <div id="lx-sol" class="lx-solution"></div>
  </div>
  <script>
    (function(){
      const topic = document.getElementById('lx-topic');
      const formulaSel = document.getElementById('lx-formula');
      const btnNew = document.getElementById('lx-new');
      const btnReveal = document.getElementById('lx-reveal');
      const titleEl = document.getElementById('lx-title');
      const probEl = document.getElementById('lx-prob');
      const solEl = document.getElementById('lx-sol');
      const linkEl = document.getElementById('lx-link');

      function rnd(){ return Math.random(); }
      function rndInt(a,b){ return Math.floor(rnd()*(b-a+1))+a; }
      function choice(arr){ return arr[Math.floor(rnd()*arr.length)]; }

      const SECTION_LINK = {
        'propiedades': '#propiedades', 'cambio-base': '#cambio-base',
        'identidades': '#identidades', 'ecuaciones': '#ecuaciones',
        'aplicaciones': '#aplicaciones'
      };

      const FORMULAS = {
        'propiedades': [
          {id:'prod', label:'Producto: log_b(xy)'},
          {id:'coc', label:'Cociente: log_b(x/y)'},
          {id:'pot', label:'Potencia: log_b(x^n)'},
          {id:'raiz', label:'Raíz: log_b(√[n]{x})'},
          {id:'logb_bx', label:'log_b(b^x)=x'},
          {id:'b_logbx', label:'b^{log_b x}=x'}
        ],
        'cambio-base': [ {id:'cb', label:'Cambio de base'} ],
        'identidades': [ {id:'simpl', label:'Simplificar expresión'} ],
        'ecuaciones': [ {id:'eq1', label:'log_b(x)=k'}, {id:'eq2', label:'log_b(ax)=k'}, {id:'eq3', label:'log_b(x)+log_b(x-c)=k'} ],
        'aplicaciones': [ {id:'ph', label:'pH'}, {id:'db', label:'Decibelios'} ]
      };

      function populateFormulas(){
        const t = topic.value; const arr = FORMULAS[t]||[]; const prev=formulaSel.value;
        formulaSel.innerHTML = '<option value="">Aleatorio</option>' + arr.map(o=>`<option value="${o.id}">${o.label}</option>`).join('');
        if(prev && arr.find(o=>o.id===prev)) formulaSel.value=prev; else formulaSel.value='';
      }

      function typeset(){ if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([probEl, solEl]); } }

      function buildExercise(kind, fid){
        if(kind==='propiedades'){
          if(!fid){ fid = choice(FORMULAS['propiedades']).id; }
          const b = choice([2,3,5,10]);
          if(fid==='prod'){
            const x=rndInt(2,9), y=rndInt(2,9);
            return { title:'Propiedad del producto', problem:`\\( \\log_${b}(${x}\\cdot ${y}) \\)`, formula:`\\( \\log_b(xy)=\\log_b x + \\log_b y \\)`, steps:[`= \\log_${b} ${x} + \\log_${b} ${y}`], answer:`\\( \\log_${b} ${x} + \\log_${b} ${y} \\)` };
          }
          if(fid==='coc'){
            const num=rndInt(4,18), den=rndInt(2,9);
            return { title:'Propiedad del cociente', problem:`\\( \\log_${b}(${num}/${den}) \\)`, formula:`\\( \\log_b(x/y)=\\log_b x - \\log_b y \\)`, steps:[`= \\log_${b} ${num} - \\log_${b} ${den}`], answer:`\\( \\log_${b} ${num} - \\log_${b} ${den} \\)` };
          }
          if(fid==='pot'){
            const x=rndInt(2,9), n=rndInt(2,5);
            return { title:'Potencia dentro del logaritmo', problem:`\\( \\log_${b} (${x}^{${n}}) \\)`, formula:`\\( \\log_b(x^n)= n\\,\\log_b x \\)`, steps:[`saca el exponente ${n}`], answer:`\\( ${n}\\,\\log_${b} ${x} \\)` };
          }
          if(fid==='raiz'){
            const x=rndInt(2,20), n=rndInt(2,5);
            return { title:'Raíz dentro del logaritmo', problem:`\\( \\log_${b} (\\sqrt[${n}]{${x}}) \\)`, formula:`\\( \\log_b(\\sqrt[n]{x})= \\tfrac{1}{n} \\log_b x \\)`, steps:[`= (1/${n})\\log_${b} ${x}`], answer:`\\( \\tfrac{1}{${n}}\\log_${b} ${x} \\)` };
          }
          if(fid==='logb_bx'){
            const x=rndInt(2,9);
            return { title:'log_b(b^x)=x', problem:`\\( \\log_${b} (${b}^{${x}}) \\)`, formula:`\\( \\log_b(b^x)=x \\)`, steps:[], answer:`\\( ${x} \\)` };
          }
          if(fid==='b_logbx'){
            const x=rndInt(2,9);
            return { title:'b^{log_b x}=x', problem:`\\( ${b}^{\\log_${b} ${x}} \\)`, formula:`\\( b^{\\log_b x}=x \\)`, steps:[], answer:`\\( ${x} \\)` };
          }
        }

        if(kind==='cambio-base'){
          const a=rndInt(2,20), base=choice([2,3,5,10]);
          return { title:'Cambio de base', problem:`\\( \\log_${base} ${a} \\)`, formula:`\\( \\log_b a = \\dfrac{\\ln a}{\\ln b} \\)`, steps:[`= ln(${a})/ln(${base})`], answer:`Usa calculadora: \\( \\dfrac{\\ln ${a}}{\\ln ${base}} \\)` };
        }

        if(kind==='identidades'){
          const a=rndInt(2,9), b=choice([2,3,5,10]);
          return { title:'Simplificar', problem:`\\( \\log_${b} ( ${b}^{${a}} ) + \\log_${b} ${b} - \\log_${b} 1 \\)`, formula:`Usa identidades fundamentales`, steps:[`= ${a} + 1 - 0`], answer:`\\( ${a+1} \\)` };
        }

        if(kind==='ecuaciones'){
          if(!fid){ fid = choice(FORMULAS['ecuaciones']).id; }
          const b=choice([2,3,5,10]);
          if(fid==='eq1'){
            const k=rndInt(0,3);
            return { title:'Resolver log_b(x)=k', problem:`\\( \\log_${b} x = ${k} \\)`, formula:`Forma exponencial`, steps:[`x = ${b}^{${k}}`], answer:`\\( x = ${Math.pow(b,k)} \\)` };
          }
          if(fid==='eq2'){
            const a=rndInt(2,5), k=rndInt(0,3);
            return { title:'Resolver log_b(ax)=k', problem:`\\( \\log_${b} (${a}x) = ${k} \\)`, formula:`Exponencial`, steps:[`${a}x = ${b}^{${k}}`], answer:`\\( x = ${Math.pow(b,k)}/${a} \\)` };
          }
          if(fid==='eq3'){
            const c=rndInt(1,5), k=rndInt(0,2);
            return { title:'Resolver suma de logs', problem:`\\( \\log_${b}(x) + \\log_${b}(x-${c}) = ${k} \\)`, formula:`Producto + exponencial`, steps:[`\\log_${b}(x(x-${c}))=${k}`, `x(x-${c})=${b}^{${k}}`], answer:`Resolver cuadrática y verificar dominio` };
          }
        }

        if(kind==='aplicaciones'){
          if(!fid){ fid = choice(FORMULAS['aplicaciones']).id; }
          if(fid==='ph'){
            const H = rndInt(1,9)*Math.pow(10,-rndInt(1,6));
            return { title:'pH', problem:`Concentración \([H^+] = ${H} \, M\). Calcula pH.`, formula:`pH = -\\log_{10}[H^+]`, steps:[`pH = -\\log_{10}(${H})`], answer:`\\( \text{pH} = ${(-Math.log10(H)).toFixed(2)} \\)` };
          }
          if(fid==='db'){
            const I0=1, I=rndInt(2,100);
            return { title:'Decibelios', problem:`Intensidad relativa I/I0 = ${I}. Calcula dB.`, formula:`\\( \mathrm{dB} = 10\\log_{10}(I/I_0) \\)`, steps:[`= 10\\log_{10}(${I})`], answer:`\\( ${ (10*Math.log10(I)).toFixed(2) } \, \mathrm{dB} \\)` };
          }
        }
        return { title:'No definido', problem:'-', formula:'-', steps:[], answer:'-' };
      }

      function updateLink(kind){ linkEl.href = SECTION_LINK[kind] || '#propiedades'; }

      function renderExercise(){
        const k = topic.value; const fid = formulaSel.value || '';
        const ex = buildExercise(k, fid);
        titleEl.textContent = ex.title;
        probEl.innerHTML = ex.problem;
        solEl.classList.remove('visible');
        btnReveal.textContent = 'Mostrar solución';
        btnReveal.setAttribute('aria-expanded','false');
        solEl.innerHTML = [
          `<div class=\"formula-section\"><h5>Fórmula aplicada</h5><div>${ex.formula}</div></div>`,
          `<div class=\"steps-section\"><h5>Desarrollo</h5>${(ex.steps||[]).map(s=>`<p>${s}</p>`).join('')}</div>`,
          `<div class=\"answer\"><strong>Respuesta final:</strong> ${ex.answer}</div>`
        ].join('');
        btnReveal.disabled = false; updateLink(k); typeset();
      }

      btnNew.addEventListener('click', renderExercise);
      topic.addEventListener('change', ()=>{ populateFormulas(); updateLink(topic.value); });
      populateFormulas(); updateLink(topic.value);
      btnReveal.addEventListener('click', ()=>{
        const vis = solEl.classList.toggle('visible');
        btnReveal.textContent = vis ? 'Ocultar solución' : 'Mostrar solución';
        btnReveal.setAttribute('aria-expanded', vis ? 'true' : 'false');
        typeset();
      });
    })();
  </script>
</div>

<div class="toc">
  <h3>Índice de Contenidos</h3>
  <ul>
    <li><a href="#definicion">1. Definición de Logaritmo</a></li>
    <li><a href="#propiedades">2. Propiedades Fundamentales</a></li>
    <li><a href="#cambio-base">3. Cambio de Base</a></li>
    <li><a href="#identidades">4. Identidades Logarítmicas</a></li>
    <li><a href="#especiales">5. Logaritmos Especiales</a></li>
    <li><a href="#ecuaciones">6. Ecuaciones Logarítmicas</a></li>
    <li><a href="#aplicaciones">7. Aplicaciones</a></li>
  </ul>
</div>

<div class="section" id="definicion">
  <h2>1. Definición de Logaritmo</h2>
  <div class="formula"><strong>Definición:</strong> \( \log_b x = y \iff b^y = x \) con \( b>0, b\neq 1, x>0 \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \log_2 8 = 3 \) porque \( 2^3 = 8 \)</div>
  <div class="note"><strong>Condiciones:</strong> La base debe ser positiva y distinta de 1; el argumento debe ser positivo.</div>
</div>

<div class="section" id="propiedades">
  <h2>2. Propiedades Fundamentales</h2>
  <table>
    <tr><th>Propiedad</th><th>Fórmula</th><th>Ejemplo</th></tr>
    <tr><td>Logaritmo de 1</td><td>\( \log_b 1 = 0 \)</td><td>\( \log_5 1 = 0 \)</td></tr>
    <tr><td>Logaritmo de la base</td><td>\( \log_b b = 1 \)</td><td>\( \log_7 7 = 1 \)</td></tr>
    <tr><td>Producto</td><td>\( \log_b (xy) = \log_b x + \log_b y \)</td><td>\( \log_2 (8 \cdot 4) = \log_2 8 + \log_2 4 = 3 + 2 = 5 \)</td></tr>
    <tr><td>Cociente</td><td>\( \log_b (x/y) = \log_b x - \log_b y \)</td><td>\( \log_3 (9/3) = \log_3 9 - \log_3 3 = 2 - 1 = 1 \)</td></tr>
    <tr><td>Potencia</td><td>\( \log_b (x^n) = n\,\log_b x \)</td><td>\( \log_2 (5^3) = 3\log_2 5 \)</td></tr>
    <tr><td>Raíz</td><td>\( \log_b (\sqrt[n]{x}) = \tfrac{1}{n}\,\log_b x \)</td><td>\( \log_4 \sqrt{16} = \tfrac{1}{2}\log_4 16 = \tfrac{1}{2} \cdot 2 = 1 \)</td></tr>
    <tr><td>Logaritmo de potencia de la base</td><td>\( \log_b (b^x) = x \)</td><td>\( \log_3 (3^5) = 5 \)</td></tr>
    <tr><td>Base elevada a logaritmo</td><td>\( b^{\log_b x} = x \)</td><td>\( 2^{\log_2 7} = 7 \)</td></tr>
  </table>
  
  <h3>Ejercicios de aplicación:</h3>
  <div class="example">
    <strong>Simplificar:</strong> \( \log_2 8 + \log_2 4 - \log_2 2 \)<br>
    \( = \log_2 (8 \cdot 4 / 2) = \log_2 16 = \log_2 2^4 = 4 \)
  </div>
  
  <div class="example">
    <strong>Expandir:</strong> \( \log_3 \left(\frac{x^2\sqrt{y}}{z^3}\right) \)<br>
    \( = \log_3 x^2 + \log_3 \sqrt{y} - \log_3 z^3 \)<br>
    \( = 2\log_3 x + \frac{1}{2}\log_3 y - 3\log_3 z \)
  </div>
</div>

<div class="section" id="cambio-base">
  <h2>3. Cambio de Base</h2>
  <div class="formula">\( \log_b a = \frac{\log_c a}{\log_c b} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \log_2 5 = \frac{\log 5}{\log 2} \approx 2.32193 \)</div>
</div>

<div class="section" id="identidades">
  <h2>4. Identidades Logarítmicas</h2>
  <div class="formula"><strong>Fundamentales:</strong> \( b^{\log_b x} = x \), \( \log_b (b^x) = x \)</div>
  <div class="important"><strong>¡Cuidado!</strong> No existen identidades como \( \log_b (x+y) = \log_b x + \log_b y \).</div>
</div>

<div class="section" id="especiales">
  <h2>5. Logaritmos Especiales</h2>
  <table>
    <tr><th>Base</th><th>Notación</th><th>Uso</th></tr>
    <tr><td>e</td><td>ln</td><td>Cálculo y ciencias</td></tr>
    <tr><td>10</td><td>log</td><td>Ingeniería, escalas (pH, dB)</td></tr>
    <tr><td>2</td><td>lb</td><td>Informática</td></tr>
  </table>
</div>

<div class="section" id="ecuaciones">
  <h2>6. Ecuaciones Logarítmicas</h2>
  
  <h3>Métodos de resolución:</h3>
  <div class="method">
    <strong>1. Usar propiedades de logaritmos</strong><br>
    <strong>2. Convertir a forma exponencial</strong><br>
    <strong>3. Verificar soluciones (dominio)</strong>
  </div>
  
  <h3>Ejemplos paso a paso:</h3>
  <div class="example">
    <strong>Ejemplo 1:</strong> \( \log_3 (x + 1) + \log_3 (x - 1) = 1 \)<br>
    • Usar propiedad del producto: \( \log_3[(x+1)(x-1)] = 1 \)<br>
    • Convertir a exponencial: \( (x+1)(x-1) = 3^1 = 3 \)<br>
    • Simplificar: \( x^2 - 1 = 3 \) → \( x^2 = 4 \) → \( x = \pm 2 \)<br>
    • Verificar dominio: \( x > 1 \) (para que \( x-1 > 0 \))<br>
    • Solución: \( x = 2 \)
  </div>
  
  <div class="example">
    <strong>Ejemplo 2:</strong> \( \log_2 x - \log_2 (x-3) = 2 \)<br>
    • Usar propiedad del cociente: \( \log_2 \frac{x}{x-3} = 2 \)<br>
    • Convertir: \( \frac{x}{x-3} = 2^2 = 4 \)<br>
    • Resolver: \( x = 4(x-3) = 4x - 12 \) → \( -3x = -12 \) → \( x = 4 \)<br>
    • Verificar: \( x > 3 \) ✓
  </div>
  
  <div class="example">
    <strong>Ejemplo 3:</strong> \( \log x + \log(x+21) = 2 \) (base 10)<br>
    • \( \log[x(x+21)] = 2 \)<br>
    • \( x(x+21) = 10^2 = 100 \)<br>
    • \( x^2 + 21x - 100 = 0 \)<br>
    • \( (x+25)(x-4) = 0 \) → \( x = -25 \) o \( x = 4 \)<br>
    • Como \( x > 0 \), la solución es \( x = 4 \)
  </div>
  
  <div class="important">
    <strong>¡Importante!</strong> Siempre verificar que las soluciones estén en el dominio de la función logarítmica.
  </div>
</div>

<div class="section" id="aplicaciones">
  <h2>7. Aplicaciones</h2>
  <div class="formula"><strong>pH:</strong> \( \text{pH} = -\log_{10} [\mathrm{H}^+] \)</div>
  <div class="formula"><strong>Decibelios:</strong> \( \mathrm{dB} = 10\log_{10}(I/I_0) \)</div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
