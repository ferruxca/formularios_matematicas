<?php
$title = 'Formulario de Trigonometría';
$section = 'trigonometria';
$color = '#f59e0b'; // naranja
include __DIR__ . '/header.php';
?>

<style>
  h2 { color: var(--fg); border-bottom: 2px solid var(--accent); padding-bottom: 10px; margin-top: 30px; }
  h3 { color: var(--accent); }
  .section { background: #ffffff; color: #111827; padding: 25px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .formula { background: #ffe9cc; padding: 15px; border-left: 5px solid var(--accent); margin: 15px 0; border-radius: 0 5px 5px 0; overflow-x: auto; }
  .example { background: #f9f9f9; padding: 15px; border-left: 5px solid #22c55e; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .note { background: #fff4e6; padding: 15px; border-left: 5px solid #f59e0b; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .important { background: #ffe6e6; padding: 15px; border-left: 5px solid #ef4444; margin: 15px 0; border-radius: 0 5px 5px 0; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; color: #111827; }
  th { background: var(--accent); color: #fff; }
  tr:hover { background: #fff0e0; }
  .toc { background: #ffffff; color: #111827; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .toc h3 { margin-top: 0; color: var(--fg); }
  .toc a { color: var(--accent); text-decoration: none; }
  .toc a:hover { text-decoration: underline; }
  @media (max-width: 768px) { .section { padding: 15px; } }
</style>

<header>
  <h1>Formulario de Trigonometría</h1>
  <p>Guía exhaustiva de conceptos trigonométricos, identidades y aplicaciones</p>
</header>

<div class="section" id="interactive-trig">
  <h2>Canvas interactivo: círculo unitario</h2>
  <p>Mueve el mouse sobre el círculo para fijar un ángulo θ. Se muestran las proyecciones sin θ y cos θ.</p>
  <canvas id="cv-trig" width="500" height="360" style="width:100%; max-width:520px; border:1px solid #ddd; border-radius:8px; background:#fff"></canvas>
  <p style="margin-top:8px; color:#374151;" id="info-trig"></p>
  <script>
    (function(){
      const canvas=document.getElementById('cv-trig'); if(!canvas) return; const ctx=canvas.getContext('2d');
      const W=canvas.width, H=canvas.height; const cx=W/2, cy=H/2+10; const R=Math.min(W,H)/2-30;
      let theta= Math.PI/6;
      function draw(){
        ctx.clearRect(0,0,W,H);
        // grid axes
        ctx.lineWidth=1; ctx.strokeStyle='#e5e7eb';
        for(let i=-2;i<=2;i++){
          const y=cy+i*R/2; ctx.beginPath(); ctx.moveTo(20,y); ctx.lineTo(W-20,y); ctx.stroke();
          const x=cx+i*R/2; ctx.beginPath(); ctx.moveTo(x,20); ctx.lineTo(x,H-20); ctx.stroke();
        }
        // circle
        ctx.lineWidth=2; ctx.strokeStyle='#9ca3af'; ctx.beginPath(); ctx.arc(cx,cy,R,0,Math.PI*2); ctx.stroke();
        // angle line
        const px=cx+R*Math.cos(theta), py=cy-R*Math.sin(theta);
        ctx.strokeStyle='#f59e0b'; ctx.lineWidth=3; ctx.beginPath(); ctx.moveTo(cx,cy); ctx.lineTo(px,py); ctx.stroke();
        // projections
        const cosv=Math.cos(theta), sinv=Math.sin(theta);
        ctx.strokeStyle='#10b981'; ctx.lineWidth=2; // horizontal (cos)
        ctx.beginPath(); ctx.moveTo(cx,cy); ctx.lineTo(cx+R*cosv, cy); ctx.stroke();
        ctx.strokeStyle='#3b82f6'; // vertical (sin)
        ctx.beginPath(); ctx.moveTo(cx+R*cosv, cy); ctx.lineTo(cx+R*cosv, cy-R*sinv); ctx.stroke();
        // point
        ctx.fillStyle='#ef4444'; ctx.beginPath(); ctx.arc(px,py,5,0,Math.PI*2); ctx.fill();
        // labels
        ctx.fillStyle='#111827'; ctx.font='14px system-ui';
        ctx.fillText('cos θ', cx+R*cosv/2-14, cy-6);
        ctx.fillText('sin θ', cx+R*cosv+6, cy - R*sinv/2);
        const info=document.getElementById('info-trig');
        if(info){ info.textContent=`θ = ${(theta).toFixed(2)} rad (${(theta*180/Math.PI).toFixed(1)}°), cos θ = ${cosv.toFixed(3)}, sin θ = ${sinv.toFixed(3)}`; }
      }
      function setAngleFromMouse(e){ const r=canvas.getBoundingClientRect(); const mx=e.clientX-r.left, my=e.clientY-r.top; theta = Math.atan2(cy-my, mx-cx); draw(); }
      canvas.addEventListener('mousemove', setAngleFromMouse);
      draw();
    })();
  </script>
</div>

<div class="section" id="ejercicios">
  <h2>Ejercicios de Trigonometría</h2>
  <p>Genera ejercicios aleatorios por tema y por fórmula. Revisa la solución paso a paso.</p>
  <style>
    .tx-controls { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin: 8px 0 14px; }
    .tx-controls select, .tx-controls button { padding: 8px 10px; border-radius: 10px; border:1px solid #d1d5db; background:#f9fafb; color:#111827; }
    #tx-new { background:#f59e0b; color:#111827; border-color:#f59e0b; }
    #tx-new:hover { filter: brightness(0.95); }
    #tx-reveal { background:#10b981; color:#0b2b22; border-color:#10b981; }
    #tx-reveal[aria-expanded="true"] { background:#6b7280; color:#fff; border-color:#6b7280; }
    .tx-card { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
    .tx-card h3 { margin:0 0 8px 0; color:#111827; }
    .tx-solution { display:none; margin-top:12px; border-top:1px dashed #d1d5db; padding-top:12px; }
    .tx-solution.visible { display:block; }
    .formula-section { background:#ffe9cc; border-left:4px solid #f59e0b; border-radius:0 6px 6px 0; padding:10px 12px; margin:8px 0; }
    .steps-section { background:#f9f9f9; border-left:4px solid #9ca3af; border-radius:0 6px 6px 0; padding:10px 12px; margin:8px 0; }
    .answer { background:#f0fdf4; border:1px dashed #10b981; border-radius:8px; padding:10px 12px; margin:8px 0; }
    .badge { display:inline-block; padding:3px 8px; border-radius:999px; border:1px solid #d1d5db; font-size:12px; color:#111827; }
  </style>
  <div class="tx-controls">
    <label> Tema:
      <select id="tx-topic">
        <option value="basicas">Razones básicas</option>
        <option value="pitagoricas">Identidades pitagóricas</option>
        <option value="suma">Suma/Diferencia</option>
        <option value="doble-medio">Ángulo doble/medio</option>
        <option value="angulos">Ángulos notables</option>
        <option value="leyes">Leyes de senos/cosenos</option>
        <option value="ecuaciones">Ecuaciones básicas</option>
        <option value="inversas">Funciones inversas</option>
      </select>
    </label>
    <label> Fórmula:
      <select id="tx-formula">
        <option value="">Aleatorio</option>
      </select>
    </label>
    <button id="tx-new">Nuevo ejercicio</button>
    <button id="tx-reveal" disabled>Mostrar solución</button>
    <a class="badge" id="tx-link" href="#" target="_self" rel="noopener">Ir a la teoría</a>
  </div>
  <div class="tx-card">
    <h3 id="tx-title">Ejercicio</h3>
    <div id="tx-prob">Selecciona un tema y pulsa "Nuevo ejercicio".</div>
    <div id="tx-sol" class="tx-solution"></div>
  </div>
  <script>
    (function(){
      const topic=document.getElementById('tx-topic');
      const formulaSel=document.getElementById('tx-formula');
      const btnNew=document.getElementById('tx-new');
      const btnReveal=document.getElementById('tx-reveal');
      const titleEl=document.getElementById('tx-title');
      const probEl=document.getElementById('tx-prob');
      const solEl=document.getElementById('tx-sol');
      const linkEl=document.getElementById('tx-link');

      function rnd(){ return Math.random(); }
      function rndInt(a,b){ return Math.floor(rnd()*(b-a+1))+a; }
      function choice(arr){ return arr[Math.floor(rnd()*arr.length)]; }

      const SECTION_LINK={
        'basicas':'#basicas','pitagoricas':'#identidades','suma':'#identidades','doble-medio':'#identidades',
        'angulos':'#angulos','leyes':'#leyes','ecuaciones':'#ecuaciones','inversas':'#inversas'
      };

      const FORMULAS={
        'basicas':[ {id:'tri', label:'sen, cos, tan en triángulo'}, {id:'reciprocas', label:'Relaciones recíprocas'} ],
        'pitagoricas':[ {id:'sincos', label:'sin^2+cos^2=1'}, {id:'tansec', label:'1+tan^2=sec^2'}, {id:'cotcsc', label:'1+cot^2=csc^2'} ],
        'suma':[ {id:'sin(A+B)', label:'sin(A±B)'}, {id:'cos(A+B)', label:'cos(A±B)'}, {id:'tan(A+B)', label:'tan(A±B)'} ],
        'doble-medio':[ {id:'sin2x', label:'sin 2x'}, {id:'cos2x', label:'cos 2x'}, {id:'tan2x', label:'tan 2x'}, {id:'half', label:'fórmulas de medio ángulo'} ],
        'angulos':[ {id:'notables', label:'Usar 30°,45°,60°'}, {id:'signos', label:'Signos por cuadrante'} ],
        'leyes':[ {id:'senos', label:'Ley de Senos'}, {id:'cosenos', label:'Ley de Cosenos'} ],
        'ecuaciones':[ {id:'sinx=a', label:'sin x = a'}, {id:'cosx=a', label:'cos x = a'}, {id:'tanx=a', label:'tan x = a'} ],
        'inversas':[ {id:'arcsin', label:'arcsen'}, {id:'arccos', label:'arccos'}, {id:'arctan', label:'arctan'} ]
      };

      function populateFormulas(){ const t=topic.value; const arr=FORMULAS[t]||[]; const prev=formulaSel.value;
        formulaSel.innerHTML='<option value="">Aleatorio</option>' + arr.map(o=>`<option value="${o.id}">${o.label}</option>`).join('');
        if(prev && arr.find(o=>o.id===prev)) formulaSel.value=prev; else formulaSel.value=''; }

      function typeset(){ if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([probEl, solEl]); } }

      function buildExercise(kind, fid){
        if(kind==='basicas'){
          if(!fid){ fid = choice(FORMULAS['basicas']).id; }
          if(fid==='tri'){
            const a=3,b=4,c=5; return { title:'Razones en triángulo 3-4-5', problem:`\\( \\sin \\theta = 3/5,\\; \\cos \\theta = 4/5,\\; \\tan \\theta = 3/4 \\)`, formula:`Definiciones en triángulo rectángulo`, steps:[], answer:`Valores numéricos indicados` };
          }
          if(fid==='reciprocas'){
            return { title:'Relaciones recíprocas', problem:`Dado \\( \\sin \\theta = 1/2 \\), halla \\( \\csc \\theta \\)`, formula:`\\( \\sin\\theta\\,\\csc\\theta=1 \\)`, steps:[`csc \\theta = 1/(1/2)`], answer:`\\( \\csc \\theta = 2 \\)` };
          }
        }
        if(kind==='pitagoricas'){
          if(!fid){ fid = choice(FORMULAS['pitagoricas']).id; }
          if(fid==='sincos'){ return { title:'Identidad pitagórica', problem:`Si \\( \cos \theta = 3/5 \\), calcula \\( \sin \theta \\)`, formula:`\\( \sin^2+\cos^2=1 \\)`, steps:[`sin^2=1-(3/5)^2=1-9/25=16/25`], answer:`\\( \sin \theta = 4/5 \\)` }; }
          if(fid==='tansec'){ return { title:'Tan-Sec', problem:`Si \\( \tan \theta = 3/4 \\), halla \\( \sec \theta \\)`, formula:`\\( 1+\tan^2=\sec^2 \\)`, steps:[`sec^2=1+9/16=25/16`], answer:`\\( \sec \theta = 5/4 \\)` }; }
          if(fid==='cotcsc'){ return { title:'Cot-Csc', problem:`Si \\( \cot \theta = 2 \\), halla \\( \csc \theta \\)`, formula:`\\( 1+\cot^2=\csc^2 \\)`, steps:[`csc^2=1+4=5`], answer:`\\( \csc \theta = \sqrt{5} \\)` }; }
        }
        if(kind==='suma'){
          if(!fid){ fid = choice(FORMULAS['suma']).id; }
          const A=30*Math.PI/180, B=45*Math.PI/180;
          if(fid==='sin(A+B)') return { title:'Suma de senos', problem:`\\( \\sin(75°) = ? \\)`, formula:`\\( \\sin(A+B)=\\sin A\\cos B+\\cos A\\sin B \\)`, steps:[`A=45°, B=30°`], answer:`\\( (\\sqrt{6}+\\sqrt{2})/4 \\)` };
          if(fid==='cos(A+B)') return { title:'Suma de cosenos', problem:`\\( \\cos(75°) = ? \\)`, formula:`\\( \\cos(A+B)=\\cos A\\cos B-\\sin A\\sin B \\)`, steps:[], answer:`\\( (\\sqrt{6}-\\sqrt{2})/4 \\)` };
          if(fid==='tan(A+B)') return { title:'Suma de tangentes', problem:`\\( \\tan(15°) = ? \\)`, formula:`\\( \\tan(A-B)=\\frac{\\tan A-\\tan B}{1+\\tan A\\tan B} \\)`, steps:[`A=45°, B=30°`], answer:`\\( 2-\\sqrt{3} \\)` };
        }
        if(kind==='doble-medio'){
          if(!fid){ fid = choice(FORMULAS['doble-medio']).id; }
          if(fid==='sin2x'){ return { title:'Ángulo doble', problem:`Si \\( \sin x=1/3 \\) y \\( \cos x=\sqrt{8}/3 \\), halla \\( \sin 2x \\)`, formula:`\\( \sin 2x = 2\sin x\cos x \\)`, steps:[], answer:`\\( 2\cdot 1/3 \cdot \sqrt{8}/3 = \frac{2\sqrt{8}}{9} \\)` } }
          if(fid==='cos2x'){ return { title:'Ángulo doble', problem:`Si \\( \cos x=3/5 \\), halla \\( \cos 2x \\)`, formula:`\\( \cos 2x = 2\cos^2 x - 1 \\)`, steps:[`=2(9/25)-1`], answer:`\\( -7/25 \\)` } }
          if(fid==='tan2x'){ return { title:'Ángulo doble', problem:`Si \\( \tan x = 1/2 \\), halla \\( \tan 2x \\)`, formula:`\\( \tan 2x = \frac{2\tan x}{1-\tan^2 x} \\)`, steps:[], answer:`\\( \frac{1}{\,3/4\,} = \frac{4}{3} \\)` } }
          if(fid==='half'){ return { title:'Medio ángulo', problem:`Calcula \\( \sin(\theta/2) \\) si \\( \cos\theta = 1/3 \\) y \\( \theta \in [0,\pi] \\)`, formula:`\\( \sin(\theta/2)=\sqrt{(1-\cos\theta)/2} \\)`, steps:[], answer:`\\( \sqrt{(1-1/3)/2} = \sqrt{1/3} / \sqrt{2} = \sqrt{1/6} \\)` } }
        }
        if(kind==='angulos'){
          if(!fid){ fid = choice(FORMULAS['angulos']).id; }
          if(fid==='notables'){ return { title:'Ángulos notables', problem:`Evalúa \\( \\sin 60° \\) y \\( \\cos 30° \\)`, formula:`Tabla de 30°-45°-60°`, steps:[], answer:`\\( \\sin60°=\\sqrt{3}/2,\\; \\cos30°=\\sqrt{3}/2 \\)` } }
          if(fid==='signos'){ return { title:'Signos por cuadrante', problem:`Indica el signo de \\( \\sin,\\cos,\\tan \\) en el II cuadrante`, formula:`Mnemónica "Todo Estudiante Sabe Calcular"`, steps:[], answer:`\\( \\sin +,\\; \\cos -,\\; \\tan - \\)` } }
        }
        if(kind==='leyes'){
          if(!fid){ fid = choice(FORMULAS['leyes']).id; }
          if(fid==='senos'){
            const a=7, A=30, B=45; return { title:'Ley de Senos', problem:`En un triángulo, a=${a}, A=${A}°, B=${B}°. Halla b.`, formula:`a/sinA=b/sinB`, steps:[`b = a·sinB/sinA`], answer:`\\( b = ${ (a*Math.sin(B*Math.PI/180)/Math.sin(A*Math.PI/180)).toFixed(2) } \\)` };
          }
          if(fid==='cosenos'){
            const b=5, c=6, A=60; return { title:'Ley de Cosenos', problem:`b=${b}, c=${c}, A=${A}°. Halla a.`, formula:`a^2=b^2+c^2-2bc\cos A`, steps:[`Sustituye y extrae raíz`], answer:`\\( a = ${ Math.sqrt(b*b + c*c - 2*b*c*Math.cos(A*Math.PI/180)).toFixed(2) } \\)` };
          }
        }
        if(kind==='ecuaciones'){
          if(!fid){ fid = choice(FORMULAS['ecuaciones']).id; }
          if(fid==='sinx=a'){ return { title:'Ecuación básica', problem:`Resolver \\( \\sin x = 1/2 \\) en [0,2\\pi)`, formula:`Usa ángulos de referencia`, steps:[`x=\\pi/6, 5\\pi/6`], answer:`\\( x=\\pi/6,\\;5\\pi/6 \\)` } }
          if(fid==='cosx=a'){ return { title:'Ecuación básica', problem:`Resolver \\( \\cos x = -\\sqrt{2}/2 \\)`, formula:`Tabla de 45°`, steps:[`Cuadrantes II y III`], answer:`\\( x=3\\pi/4,\\;5\\pi/4 \\)` } }
          if(fid==='tanx=a'){ return { title:'Ecuación básica', problem:`Resolver \\( \\tan x = \\sqrt{3} \\)`, formula:`Periodo de tan x`, steps:[`x=\\pi/3 + k\\pi`], answer:`\\( x=\\pi/3 + k\\pi \\)` } }
        }
        if(kind==='inversas'){
          if(!fid){ fid = choice(FORMULAS['inversas']).id; }
          if(fid==='arcsin'){ return { title:'Arcseno', problem:`Evalúa \\( \arcsin(1/2) \\)`, formula:`Rango [-\pi/2,\pi/2]`, steps:[], answer:`\\( \pi/6 \\)` } }
          if(fid==='arccos'){ return { title:'Arccoseno', problem:`Evalúa \\( \arccos(1/2) \\)`, formula:`Rango [0,\pi]`, steps:[], answer:`\\( \pi/3 \\)` } }
          if(fid==='arctan'){ return { title:'Arctangente', problem:`Evalúa \\( \arctan(1) \\)`, formula:`Rango (-\pi/2,\pi/2)`, steps:[], answer:`\\( \pi/4 \\)` } }
        }
        return { title:'No definido', problem:'-', formula:'-', steps:[], answer:'-' };
      }

      function updateLink(kind){ linkEl.href = SECTION_LINK[kind] || '#basicas'; }

      function renderExercise(){
        const k=topic.value; const fid=formulaSel.value || '';
        const ex=buildExercise(k, fid);
        titleEl.textContent=ex.title;
        probEl.innerHTML=ex.problem;
        solEl.classList.remove('visible');
        btnReveal.textContent='Mostrar solución';
        btnReveal.setAttribute('aria-expanded','false');
        solEl.innerHTML=[
          `<div class=\"formula-section\"><h5>Fórmula aplicada</h5><div>${ex.formula}</div></div>`,
          `<div class=\"steps-section\"><h5>Desarrollo</h5>${(ex.steps||[]).map(s=>`<p>${s}</p>`).join('')}</div>`,
          `<div class=\"answer\"><strong>Respuesta final:</strong> ${ex.answer}</div>`
        ].join('');
        btnReveal.disabled=false; updateLink(k); typeset();
      }

      btnNew.addEventListener('click', renderExercise);
      topic.addEventListener('change', ()=>{ populateFormulas(); updateLink(topic.value); });
      populateFormulas(); updateLink(topic.value);
      btnReveal.addEventListener('click', ()=>{
        const vis=solEl.classList.toggle('visible');
        btnReveal.textContent=vis?'Ocultar solución':'Mostrar solución';
        btnReveal.setAttribute('aria-expanded', vis ? 'true' : 'false');
        typeset();
      });
    })();
  </script>
</div>
<div class="toc">
  <h3>Índice de Contenidos</h3>
  <ul>
    <li><a href="#ejercicios">0. Ejercicios</a></li>
    <li><a href="#razones">1. Razones Trigonométricas Básicas</a></li>
    <li><a href="#circulo">2. El Círculo Unitario</a></li>
    <li><a href="#identidades">3. Identidades Trigonométricas</a></li>
    <li><a href="#angulos">4. Ángulos Notables y Tabla</a></li>
    <li><a href="#leyes">5. Leyes de Senos y Cosenos</a></li>
    <li><a href="#funciones">6. Funciones Trigonométricas</a></li>
    <li><a href="#ecuaciones">7. Ecuaciones Trigonométricas</a></li>
    <li><a href="#inversas">8. Funciones Inversas</a></li>
  </ul>
</div>

<div class="section" id="basicas">
  <h2>1. Razones Trigonométricas Básicas</h2>
  <table>
    <tr><th>Función</th><th>Definición</th><th>Abreviación</th><th>Rango</th></tr>
    <tr><td>Seno</td><td>\( \sin \theta = \frac{\text{cateto opuesto}}{\text{hipotenusa}} \)</td><td>sin</td><td>[-1, 1]</td></tr>
    <tr><td>Coseno</td><td>\( \cos \theta = \frac{\text{cateto adyacente}}{\text{hipotenusa}} \)</td><td>cos</td><td>[-1, 1]</td></tr>
    <tr><td>Tangente</td><td>\( \tan \theta = \frac{\text{cateto opuesto}}{\text{cateto adyacente}} = \frac{\sin \theta}{\cos \theta} \)</td><td>tan</td><td>(-∞, ∞)</td></tr>
    <tr><td>Cotangente</td><td>\( \cot \theta = \frac{\text{cateto adyacente}}{\text{cateto opuesto}} = \frac{\cos \theta}{\sin \theta} \)</td><td>cot</td><td>(-∞, ∞)</td></tr>
    <tr><td>Secante</td><td>\( \sec \theta = \frac{\text{hipotenusa}}{\text{cateto adyacente}} = \frac{1}{\cos \theta} \)</td><td>sec</td><td>(-∞, -1] ∪ [1, ∞)</td></tr>
    <tr><td>Cosecante</td><td>\( \csc \theta = \frac{\text{hipotenusa}}{\text{cateto opuesto}} = \frac{1}{\sin \theta} \)</td><td>csc</td><td>(-∞, -1] ∪ [1, ∞)</td></tr>
  </table>
  
  <h3>Relaciones recíprocas:</h3>
  <div class="formula">
    \( \sin \theta \cdot \csc \theta = 1 \) &nbsp;&nbsp;&nbsp; \( \cos \theta \cdot \sec \theta = 1 \) &nbsp;&nbsp;&nbsp; \( \tan \theta \cdot \cot \theta = 1 \)
  </div>
  
  <div class="example">
    <strong>Ejemplo:</strong> En un triángulo rectángulo con catetos 3 y 4, e hipotenusa 5:<br>
    \( \sin \theta = \frac{3}{5} = 0.6 \), \( \cos \theta = \frac{4}{5} = 0.8 \), \( \tan \theta = \frac{3}{4} = 0.75 \)
  </div>
</div>

<div class="section" id="circulo">
  <h2>2. El Círculo Unitario</h2>
  <div class="formula">
    <ul>
      <li>\( x = \cos \theta \), \( y = \sin \theta \)</li>
      <li>\( x^2 + y^2 = 1 \)</li>
    </ul>
  </div>
</div>

<div class="section" id="identidades">
  <h2>3. Identidades Trigonométricas</h2>
  
  <h3>Identidades Pitagóricas</h3>
  <table>
    <tr><th>Identidad</th><th>Forma alternativa</th></tr>
    <tr><td>\( \sin^2 \theta + \cos^2 \theta = 1 \)</td><td>\( \sin^2 \theta = 1 - \cos^2 \theta \)</td></tr>
    <tr><td>\( 1 + \tan^2 \theta = \sec^2 \theta \)</td><td>\( \tan^2 \theta = \sec^2 \theta - 1 \)</td></tr>
    <tr><td>\( 1 + \cot^2 \theta = \csc^2 \theta \)</td><td>\( \cot^2 \theta = \csc^2 \theta - 1 \)</td></tr>
  </table>
  
  <h3>Identidades de Suma y Diferencia</h3>
  <table>
    <tr><th>Función</th><th>Suma</th><th>Diferencia</th></tr>
    <tr><td>Seno</td><td>\( \sin(A + B) = \sin A \cos B + \cos A \sin B \)</td><td>\( \sin(A - B) = \sin A \cos B - \cos A \sin B \)</td></tr>
    <tr><td>Coseno</td><td>\( \cos(A + B) = \cos A \cos B - \sin A \sin B \)</td><td>\( \cos(A - B) = \cos A \cos B + \sin A \sin B \)</td></tr>
    <tr><td>Tangente</td><td>\( \tan(A + B) = \frac{\tan A + \tan B}{1 - \tan A \tan B} \)</td><td>\( \tan(A - B) = \frac{\tan A - \tan B}{1 + \tan A \tan B} \)</td></tr>
  </table>
  
  <h3>Identidades de Ángulo Doble</h3>
  <table>
    <tr><th>Función</th><th>Fórmula principal</th><th>Formas alternativas</th></tr>
    <tr><td>\( \sin 2\theta \)</td><td>\( 2\sin \theta \cos \theta \)</td><td>-</td></tr>
    <tr><td>\( \cos 2\theta \)</td><td>\( \cos^2 \theta - \sin^2 \theta \)</td><td>\( 2\cos^2 \theta - 1 = 1 - 2\sin^2 \theta \)</td></tr>
    <tr><td>\( \tan 2\theta \)</td><td>\( \frac{2\tan \theta}{1 - \tan^2 \theta} \)</td><td>-</td></tr>
  </table>
  
  <h3>Identidades de Ángulo Medio</h3>
  <div class="formula">\( \sin \frac{\theta}{2} = \pm \sqrt{\frac{1 - \cos \theta}{2}} \)</div>
  <div class="formula">\( \cos \frac{\theta}{2} = \pm \sqrt{\frac{1 + \cos \theta}{2}} \)</div>
  <div class="formula">\( \tan \frac{\theta}{2} = \frac{\sin \theta}{1 + \cos \theta} = \frac{1 - \cos \theta}{\sin \theta} \)</div>
  
  <div class="example">
    <strong>Ejemplo de aplicación:</strong> Simplificar \( \sin 75°\)<br>
    \( \sin 75° = \sin(45° + 30°) = \sin 45° \cos 30° + \cos 45° \sin 30° \)<br>
    \( = \frac{\sqrt{2}}{2} \cdot \frac{\sqrt{3}}{2} + \frac{\sqrt{2}}{2} \cdot \frac{1}{2} = \frac{\sqrt{6} + \sqrt{2}}{4} \)
  </div>
</div>

<div class="section" id="angulos">
  <h2>4. Ángulos Notables y Tabla</h2>
  <table>
    <tr><th>Ángulo</th><th>Radianes</th><th>sen</th><th>cos</th><th>tan</th><th>cot</th><th>sec</th><th>csc</th></tr>
    <tr><td>0°</td><td>0</td><td>0</td><td>1</td><td>0</td><td>∞</td><td>1</td><td>∞</td></tr>
    <tr><td>30°</td><td>\( \pi/6 \)</td><td>\( \frac{1}{2} \)</td><td>\( \frac{\sqrt{3}}{2} \)</td><td>\( \frac{\sqrt{3}}{3} \)</td><td>\( \sqrt{3} \)</td><td>\( \frac{2\sqrt{3}}{3} \)</td><td>2</td></tr>
    <tr><td>45°</td><td>\( \pi/4 \)</td><td>\( \frac{\sqrt{2}}{2} \)</td><td>\( \frac{\sqrt{2}}{2} \)</td><td>1</td><td>1</td><td>\( \sqrt{2} \)</td><td>\( \sqrt{2} \)</td></tr>
    <tr><td>60°</td><td>\( \pi/3 \)</td><td>\( \frac{\sqrt{3}}{2} \)</td><td>\( \frac{1}{2} \)</td><td>\( \sqrt{3} \)</td><td>\( \frac{\sqrt{3}}{3} \)</td><td>2</td><td>\( \frac{2\sqrt{3}}{3} \)</td></tr>
    <tr><td>90°</td><td>\( \pi/2 \)</td><td>1</td><td>0</td><td>∞</td><td>0</td><td>∞</td><td>1</td></tr>
  </table>
  
  <h3>Círculo Unitario - Cuadrantes</h3>
  <table>
    <tr><th>Cuadrante</th><th>Ángulos</th><th>sen</th><th>cos</th><th>tan</th></tr>
    <tr><td>I</td><td>0° a 90°</td><td>+</td><td>+</td><td>+</td></tr>
    <tr><td>II</td><td>90° a 180°</td><td>+</td><td>-</td><td>-</td></tr>
    <tr><td>III</td><td>180° a 270°</td><td>-</td><td>-</td><td>+</td></tr>
    <tr><td>IV</td><td>270° a 360°</td><td>-</td><td>+</td><td>-</td></tr>
  </table>
  
  <div class="example">
    <strong>Mnemónica:</strong> "Todo Estudiante Sabe Calcular" (Todas positivas, Solo Seno, Solo Tangente, Solo Coseno)
  </div>
</div>

<div class="section" id="leyes">
  <h2>5. Leyes de Senos y Cosenos</h2>
  <div class="formula"><strong>Ley de Senos:</strong> \( \tfrac{a}{\sin A} = \tfrac{b}{\sin B} = \tfrac{c}{\sin C} \)</div>
  <div class="formula"><strong>Ley de Cosenos:</strong> \( a^2 = b^2 + c^2 - 2bc\cos A \)</div>
</div>

<div class="section" id="funciones">
  <h2>6. Funciones Trigonométricas</h2>
  <table>
    <tr><th>Función</th><th>Periodo</th><th>Rango</th></tr>
    <tr><td>sen x</td><td>2π</td><td>[-1,1]</td></tr>
    <tr><td>cos x</td><td>2π</td><td>[-1,1]</td></tr>
    <tr><td>tan x</td><td>π</td><td>ℝ</td></tr>
  </table>
</div>

<div class="section" id="ecuaciones">
  <h2>7. Ecuaciones Trigonométricas</h2>
  
  <h3>Métodos de resolución:</h3>
  <div class="method">
    <strong>1. Ecuaciones básicas:</strong> \( \sin x = a \), \( \cos x = a \), \( \tan x = a \)<br>
    <strong>2. Usar identidades trigonométricas</strong><br>
    <strong>3. Factorización</strong><br>
    <strong>4. Sustitución trigonométrica</strong>
  </div>
  
  <h3>Ejemplos paso a paso:</h3>
  <div class="example">
    <strong>Ejemplo 1:</strong> \( 2\sin x - 1 = 0 \) en [0, 2π)<br>
    • \( \sin x = \frac{1}{2} \)<br>
    • Ángulos de referencia: \( x = \frac{\pi}{6}, \frac{5\pi}{6} \)<br>
    • Solución: \( x = \frac{\pi}{6}, \frac{5\pi}{6} \)
  </div>
  
  <div class="example">
    <strong>Ejemplo 2:</strong> \( \cos^2 x - \sin^2 x = \frac{1}{2} \)<br>
    • Usar identidad: \( \cos 2x = \cos^2 x - \sin^2 x \)<br>
    • \( \cos 2x = \frac{1}{2} \)<br>
    • \( 2x = \frac{\pi}{3} + 2\pi k \) o \( 2x = -\frac{\pi}{3} + 2\pi k \)<br>
    • \( x = \frac{\pi}{6} + \pi k \) o \( x = -\frac{\pi}{6} + \pi k \)
  </div>
  
  <div class="example">
    <strong>Ejemplo 3:</strong> \( 2\sin^2 x + \sin x - 1 = 0 \)<br>
    • Factorizar: \( (2\sin x - 1)(\sin x + 1) = 0 \)<br>
    • \( \sin x = \frac{1}{2} \) o \( \sin x = -1 \)<br>
    • Soluciones: \( x = \frac{\pi}{6}, \frac{5\pi}{6}, \frac{3\pi}{2} \)
  </div>
</div>

<div class="section" id="inversas">
  <h2>8. Funciones Inversas</h2>
  <table>
    <tr><th>Función</th><th>Dominio</th><th>Rango</th></tr>
    <tr><td>arcsen x</td><td>[-1,1]</td><td>[-π/2, π/2]</td></tr>
    <tr><td>arccos x</td><td>[-1,1]</td><td>[0, π]</td></tr>
    <tr><td>arctan x</td><td>ℝ</td><td>(-π/2, π/2)</td></tr>
  </table>
</div>

<div class="important">
  <h3>Consideraciones Finales</h3>
  <ul>
    <li>Las funciones trigonométricas son periódicas y tienen múltiples soluciones.</li>
    <li>El círculo unitario ayuda a recordar signos y valores.</li>
  </ul>
</div>

<?php include __DIR__ . '/footer.php'; ?>
