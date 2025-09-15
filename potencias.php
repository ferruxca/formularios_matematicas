<?php
$title = 'Formulario de Propiedades de las Potencias';
$section = 'potencias';
$color = '#f1c40f'; // dorado
include __DIR__ . '/header.php';
?>

<style>
  h2 { color: var(--fg); border-bottom: 2px solid var(--accent); padding-bottom: 10px; margin-top: 30px; }
  h3 { color: var(--accent); }
  .section { background: #ffffff; color: #111827; padding: 25px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .formula { background: #fef9e7; padding: 15px; border-left: 5px solid var(--accent); margin: 15px 0; border-radius: 0 5px 5px 0; overflow-x: auto; }
  .example { background: #f9f9f9; padding: 15px; border-left: 5px solid #22c55e; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .note { background: #fff4e6; padding: 15px; border-left: 5px solid #f59e0b; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .important { background: #ffe6e6; padding: 15px; border-left: 5px solid #ef4444; margin: 15px 0; border-radius: 0 5px 5px 0; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; color: #111827; }
  th { background: var(--accent); color: #111827; }
  tr:hover { background: #fef5e7; }
  .toc { background: #ffffff; color: #111827; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .toc h3 { margin-top: 0; color: var(--fg); }
  .toc a { color: var(--accent); text-decoration: none; font-weight: bold; }
  .toc a:hover { text-decoration: underline; }
  .method { background: #e8f4fc; padding: 15px; margin: 15px 0; border-radius: 5px; border-left: 5px solid #3498db; }
  @media (max-width: 768px) { .section { padding: 15px; } }
</style>

<header>
  <h1>Formulario de Propiedades de las Potencias</h1>
  <p>Guía exhaustiva de todas las propiedades, reglas y aplicaciones de las potencias</p>
</header>

<div class="section" id="interactive-potencias">
  <h2>Canvas interactivo: curvas exponenciales</h2>
  <p>Haz clic para cambiar la base entre {2, 3, 10}. Se grafica y = b^x. Arrastra verticalmente para ajustar la escala.</p>
  <canvas id="cv-exp" width="800" height="320" style="width:100%; max-width:100%; border:1px solid #ddd; border-radius:8px; background:#fff"></canvas>
  <p style="margin-top:8px; color:#374151;" id="info-exp"></p>
  <script>
    (function(){
      const canvas = document.getElementById('cv-exp'); if(!canvas) return; const ctx=canvas.getContext('2d');
      const W=canvas.width, H=canvas.height; const bases=[2,3,10]; let bi=0; let b=bases[bi];
      let yMax=8, yMin=-1; // escala vertical log-friendly
      const xMin=-2, xMax=3; // rango de x
      function X(x){ return (x - xMin) * (W/(xMax-xMin)); }
      function Y(y){ return H - (y - yMin) * (H/(yMax-yMin)); }
      function f(x){ return Math.pow(b, x); }
      function drawAxes(){
        ctx.lineWidth=1; ctx.strokeStyle='#e5e7eb';
        for(let xi=Math.ceil(xMin); xi<=xMax; xi++){
          const Xp=X(xi); ctx.beginPath(); ctx.moveTo(Xp,0); ctx.lineTo(Xp,H); ctx.stroke();
        }
        for(let yi=Math.ceil(yMin); yi<=yMax; yi++){
          const Yp=Y(yi); ctx.beginPath(); ctx.moveTo(0,Yp); ctx.lineTo(W,Yp); ctx.stroke();
        }
        ctx.strokeStyle='#9ca3af'; ctx.lineWidth=1.5; const x0=X(0), y0=Y(0);
        ctx.beginPath(); ctx.moveTo(0,y0); ctx.lineTo(W,y0); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(x0,0); ctx.lineTo(x0,H); ctx.stroke();
      }
      function drawCurve(){
        ctx.lineWidth=2; ctx.strokeStyle='#f1c40f'; ctx.beginPath(); let first=true;
        for(let i=0;i<=W;i++){
          const x=xMin + i*(xMax-xMin)/W; const y=f(x); const yy=Y(y);
          if(i===0){ ctx.moveTo(i,yy); first=false; } else { ctx.lineTo(i,yy); }
        }
        ctx.stroke();
      }
      function render(){ ctx.clearRect(0,0,W,H); drawAxes(); drawCurve(); const p=document.getElementById('info-exp'); if(p) p.textContent = `Base b = ${b}, yMax = ${yMax.toFixed(1)}`; }
      canvas.addEventListener('click', ()=>{ bi=(bi+1)%bases.length; b=bases[bi]; render(); });
      let dragging=false, lastY=0;
      canvas.addEventListener('mousedown', (e)=>{ dragging=true; lastY=e.clientY; });
      window.addEventListener('mouseup', ()=> dragging=false);
      canvas.addEventListener('mousemove', (e)=>{
        if(!dragging) return; const dy=e.clientY-lastY; lastY=e.clientY; const scale = (yMax-yMin); yMax = yMax + dy*scale/400; if(yMax<1) yMax=1; render();
      });
      render();
    })();
  </script>
</div>

<div class="section" id="ejercicios">
  <h2>Ejercicios de Potencias</h2>
  <p>Genera ejercicios aleatorios por tema y por fórmula. Revisa la solución paso a paso y navega a la teoría con el enlace.</p>
  <style>
    .px-controls { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin: 8px 0 14px; }
    .px-controls select, .px-controls button { padding: 8px 10px; border-radius: 10px; border:1px solid #d1d5db; background:#f9fafb; color:#111827; }
    #px-new { background:#f1c40f; color:#111827; border-color:#f1c40f; }
    #px-new:hover { filter: brightness(0.95); }
    #px-reveal { background:#10b981; color:#0b2b22; border-color:#10b981; }
    #px-reveal[aria-expanded="true"] { background:#6b7280; color:#fff; border-color:#6b7280; }
    .px-card { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
    .px-card h3 { margin:0 0 8px 0; color:#111827; }
    .px-solution { display:none; margin-top:12px; border-top:1px dashed #d1d5db; padding-top:12px; }
    .px-solution.visible { display:block; }
    .formula-section { background: #fef9e7; border-left: 4px solid #f1c40f; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
    .steps-section { background: #f9f9f9; border-left: 4px solid #9ca3af; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
    .answer { background: #f0fdf4; border:1px dashed #10b981; border-radius: 8px; padding: 10px 12px; margin: 8px 0; }
    .badge { display:inline-block; padding:3px 8px; border-radius:999px; border:1px solid #d1d5db; font-size:12px; color:#111827; }
  </style>
  <div class="px-controls">
    <label> Tema:
      <select id="px-topic">
        <option value="producto">Producto (misma base)</option>
        <option value="cociente">Cociente (misma base)</option>
        <option value="pot-pot">Potencia de potencia</option>
        <option value="negativos">Exponentes negativos</option>
        <option value="fraccionarios">Exponentes fraccionarios</option>
        <option value="mismo-exponente">Mismo exponente</option>
        <option value="cientifica">Notación científica</option>
        <option value="radicales">Relación con radicales</option>
        <option value="ecuaciones">Ecuaciones exponenciales</option>
        <option value="aplicaciones">Aplicaciones</option>
      </select>
    </label>
    <label> Fórmula:
      <select id="px-formula">
        <option value="">Aleatorio</option>
      </select>
    </label>
    <button id="px-new">Nuevo ejercicio</button>
    <button id="px-reveal" disabled>Mostrar solución</button>
    <a class="badge" id="px-link" href="#" target="_self" rel="noopener">Ir a la teoría</a>
  </div>
  <div class="px-card">
    <h3 id="px-title">Ejercicio</h3>
    <div id="px-prob">Selecciona un tema y pulsa "Nuevo ejercicio".</div>
    <div id="px-sol" class="px-solution"></div>
  </div>
  <script>
    (function(){
      const topic=document.getElementById('px-topic');
      const formulaSel=document.getElementById('px-formula');
      const btnNew=document.getElementById('px-new');
      const btnReveal=document.getElementById('px-reveal');
      const titleEl=document.getElementById('px-title');
      const probEl=document.getElementById('px-prob');
      const solEl=document.getElementById('px-sol');
      const linkEl=document.getElementById('px-link');

      function rnd(){ return Math.random(); }
      function rndInt(a,b){ return Math.floor(rnd()*(b-a+1))+a; }
      function choice(arr){ return arr[Math.floor(rnd()*arr.length)]; }

      const SECTION_LINK={
        'producto':'#producto','cociente':'#cociente','pot-pot':'#potencia-potencia',
        'negativos':'#negativos','fraccionarios':'#fraccionarios','mismo-exponente':'#mismo-exponente',
        'cientifica':'#cientifica','radicales':'#radicales','ecuaciones':'#ecuaciones','aplicaciones':'#aplicaciones'
      };

      const FORMULAS={
        'producto':[ {id:'sum-exp', label:'a^m · a^n = a^{m+n}'} ],
        'cociente':[ {id:'resta-exp', label:'a^m / a^n = a^{m-n}'} ],
        'pot-pot':[ {id:'mn', label:'(a^m)^n = a^{mn}'} ],
        'negativos':[ {id:'neg', label:'a^{-n} = 1/a^n'} ],
        'fraccionarios':[ {id:'frac', label:'a^{m/n} = √[n]{a^m}'} ],
        'mismo-exponente':[ {id:'same-exp', label:'a^n b^n = (ab)^n'} ],
        'cientifica':[ {id:'nc', label:'N = a·10^n'} ],
        'radicales':[ {id:'rad', label:'√[n]{a^m} = a^{m/n}'} ],
        'ecuaciones':[ {id:'axk', label:'a^{x+k}=N'}, {id:'a^x=N', label:'a^x=N'} ],
        'aplicaciones':[ {id:'interes', label:'Interés compuesto'}, {id:'crecimiento', label:'Crecimiento e^{rt}'} ]
      };

      function populateFormulas(){ const t=topic.value; const arr=FORMULAS[t]||[]; const prev=formulaSel.value;
        formulaSel.innerHTML='<option value="">Aleatorio</option>'+arr.map(o=>`<option value="${o.id}">${o.label}</option>`).join('');
        if(prev && arr.find(o=>o.id===prev)) formulaSel.value=prev; else formulaSel.value=''; }

      function typeset(){ if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([probEl, solEl]); } }

      function buildExercise(kind,fid){
        if(kind==='producto'){
          if(!fid){ fid=choice(FORMULAS['producto']).id; }
          const a=rndInt(2,9), m=rndInt(1,5), n=rndInt(1,5);
          return { title:'Producto de potencias (misma base)', problem:`\\( ${a}^{${m}} \\cdot ${a}^{${n}} \\)`, formula:`\\( a^m a^n = a^{m+n} \\)`, steps:[`Suma exponentes: ${m}+${n}`], answer:`\\( ${a}^{${m+n}} \\)` };
        }
        if(kind==='cociente'){
          if(!fid){ fid=choice(FORMULAS['cociente']).id; }
          const a=rndInt(2,9), m=rndInt(2,6), n=rndInt(1,m-1);
          return { title:'Cociente de potencias (misma base)', problem:`\\( \\dfrac{${a}^{${m}}}{${a}^{${n}}} \\)`, formula:`\\( a^m/a^n = a^{m-n} \\)`, steps:[`Resta exponentes: ${m}-${n}`], answer:`\\( ${a}^{${m-n}} \\)` };
        }
        if(kind==='pot-pot'){
          if(!fid){ fid=choice(FORMULAS['pot-pot']).id; }
          const a=rndInt(2,9), m=rndInt(1,5), n=rndInt(2,5);
          return { title:'Potencia de potencia', problem:`\\( (${a}^{${m}})^{${n}} \\)`, formula:`\\( (a^m)^n=a^{mn} \\)`, steps:[`Multiplica: ${m}\\cdot${n}`], answer:`\\( ${a}^{${m*n}} \\)` };
        }
        if(kind==='negativos'){
          if(!fid){ fid=choice(FORMULAS['negativos']).id; }
          const a=rndInt(2,9), n=rndInt(1,5);
          return { title:'Exponente negativo', problem:`\\( ${a}^{-${n}} \\)`, formula:`\\( a^{-n}=1/a^n \\)`, steps:[`Cambia a recíproco`], answer:`\\( \\dfrac{1}{${a}^{${n}}} \\)` };
        }
        if(kind==='fraccionarios'){
          if(!fid){ fid=choice(FORMULAS['fraccionarios']).id; }
          const a=rndInt(2,20), m=rndInt(1,4), n=rndInt(2,5);
          return { title:'Exponente fraccionario', problem:`\\( ${a}^{${m}/${n}} \\)`, formula:`\\( a^{m/n}=\\sqrt[${n}]{a^{m}} \\)`, steps:[`Eleva y luego raíz`], answer:`Forma radical: \\sqrt[${n}]{${a}^{${m}}}` };
        }
        if(kind==='mismo-exponente'){
          if(!fid){ fid=choice(FORMULAS['mismo-exponente']).id; }
          const a=rndInt(2,5), b=rndInt(2,5), n=rndInt(2,5);
          return { title:'Mismo exponente', problem:`\\( ${a}^{${n}} \\cdot ${b}^{${n}} \\)`, formula:`\\( a^n b^n=(ab)^n \\)`, steps:[`Multiplica bases: ${a}\\cdot${b}`], answer:`\\( (${a*b})^{${n}} \\)` };
        }
        if(kind==='cientifica'){
          if(!fid){ fid=choice(FORMULAS['cientifica']).id; }
          const a=(rndInt(10,99)/10).toFixed(1), n=rndInt(-6,6);
          return { title:'Notación científica', problem:`Escribe el número \\(${a} \\times 10^{${n}}\\) en forma estándar`, formula:`\\( N=a\\cdot 10^n, 1\\le |a|<10 \\)`, steps:[`Mueve punto ${n} lugares`], answer:`Valor aproximado al formato decimal` };
        }
        if(kind==='radicales'){
          if(!fid){ fid=choice(FORMULAS['radicales']).id; }
          const a=rndInt(2,20), m=rndInt(1,4), n=rndInt(2,5);
          return { title:'Relación con radicales', problem:`Convierte \\( \\sqrt[${n}]{${a}^{${m}}} \\) a potencia`, formula:`\\( \\sqrt[n]{a^m}=a^{m/n} \\)`, steps:[`Escribe como exponente racional`], answer:`\\( ${a}^{${m}/${n}} \\)` };
        }
        if(kind==='ecuaciones'){
          if(!fid){ fid=choice(FORMULAS['ecuaciones']).id; }
          if(fid==='axk'){
            const a=rndInt(2,5), k=rndInt(-2,2), N=rndInt(2,200);
            return { title:'Resolver a^{x+k}=N', problem:`\\( ${a}^{x${k>=0?'+':''}${k}} = ${N} \\)`, formula:`Iguala exponentes con logaritmos`, steps:[`x${k>=0?'+':''}${k} = \\log_{${a}}(${N})`], answer:`\\( x = \\log_{${a}}(${N}) ${k>=0?'-':'+'} ${Math.abs(k)} \\)` };
          }
          if(fid==='a^x=N'){
            const a=rndInt(2,9), N=rndInt(2,500);
            return { title:'Resolver a^x=N', problem:`\\( ${a}^x = ${N} \\)`, formula:`\\( x = \\log_{${a}}(${N}) \\)`, steps:[`Usa cambio de base si se requiere`], answer:`\\( x = \\dfrac{\\ln ${N}}{\\ln ${a}} \\)` };
          }
        }
        if(kind==='aplicaciones'){
          if(!fid){ fid=choice(FORMULAS['aplicaciones']).id; }
          if(fid==='interes'){
            const P=rndInt(1000,5000), r=rndInt(1,12)/100, n=choice([1,2,4,12]), t=rndInt(1,5);
            const A=(P*Math.pow(1+r/n,n*t)).toFixed(2);
            return { title:'Interés compuesto', problem:`\\( A = P(1+r/n)^{nt} \\) con P=${P}, r=${(r*100).toFixed(2)}\%, n=${n}, t=${t}`, formula:`\\( A=P(1+r/n)^{nt} \\)`, steps:[`Sustituye y evalúa`], answer:`\\( A = ${A} \\)` };
          }
          if(fid==='crecimiento'){
            const P0=rndInt(100,1000), r=(rndInt(1,20)/100), t=rndInt(1,10);
            const P=(P0*Math.exp(r*t)).toFixed(2);
            return { title:'Crecimiento exponencial', problem:`\\( P(t)=P_0 e^{rt} \\) con P0=${P0}, r=${(r*100).toFixed(1)}\%, t=${t}`, formula:`\\( P=P_0 e^{rt} \\)`, steps:[`Evalúa e^{rt}`], answer:`\\( P(${t}) = ${P} \\)` };
          }
        }
        return { title:'No definido', problem:'-', formula:'-', steps:[], answer:'-' };
      }

      function updateLink(kind){ linkEl.href = SECTION_LINK[kind] || '#producto'; }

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
    <li><a href="#definicion">1. Definición de Potencia</a></li>
    <li><a href="#producto">1. Producto de Potencias</a></li>
    <li><a href="#cociente">2. Cociente de Potencias</a></li>
    <li><a href="#potencia-potencia">3. Potencia de Potencia</a></li>
    <li><a href="#negativos">4. Exponentes Negativos</a></li>
    <li><a href="#fraccionarios">5. Exponentes Fraccionarios</a></li>
    <li><a href="#mismo-exponente">6. Mismo Exponente</a></li>
    <li><a href="#cientifica">7. Notación Científica</a></li>
    <li><a href="#propiedades">8. Propiedades Fundamentales</a></li>
    <li><a href="#radicales">7. Relación con Radicales</a></li>
    <li><a href="#ecuaciones">8. Ecuaciones Exponenciales</a></li>
    <li><a href="#aplicaciones">9. Aplicaciones de las Potencias</a></li>
  </ul>
</div>

<div class="section" id="definicion">
  <h2>1. Definición de Potencia</h2>
  <div class="formula"><strong>Definición:</strong> \( a^n \) con base \( a \) y exponente \( n \). \( a^n = a\times a\times\cdots\times a \) (n veces)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 2^4 = 16 \)</div>
  <div class="note"><strong>Nota:</strong> \( a^1 = a \)</div>
</div>

<div class="section" id="producto">
  <h2>1. Producto de Potencias</h2>
  <div class="formula"><strong>Misma base:</strong> \( a^m \cdot a^n = a^{m+n} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 2^3 \cdot 2^4 = 2^7 = 128 \)</div>
</div>

<div class="section" id="cociente">
  <h2>2. Cociente de Potencias</h2>
  <div class="formula"><strong>Misma base:</strong> \( \frac{a^m}{a^n} = a^{m-n} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \frac{3^5}{3^2} = 3^3 = 27 \)</div>
</div>

<div class="section" id="potencia-potencia">
  <h2>3. Potencia de una Potencia</h2>
  <div class="formula">\( (a^m)^n = a^{mn} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( (2^3)^4 = 2^{12} = 4096 \)</div>
</div>

<div class="section" id="negativos">
  <h2>4. Exponentes Negativos</h2>
  <div class="formula">\( a^{-n} = \frac{1}{a^n} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 2^{-3} = \frac{1}{2^3} = \frac{1}{8} \)</div>
</div>

<div class="section" id="fraccionarios">
  <h2>5. Exponentes Fraccionarios</h2>
  <div class="formula">\( a^{m/n} = \sqrt[n]{a^m} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 8^{2/3} = \sqrt[3]{8^2} = \sqrt[3]{64} = 4 \)</div>
</div>

<div class="section" id="mismo-exponente">
  <h2>6. Mismo Exponente</h2>
  <div class="formula">\( a^n \cdot b^n = (ab)^n \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 2^3 \cdot 3^3 = (2 \cdot 3)^3 = 6^3 = 216 \)</div>
</div>

<div class="section" id="cientifica">
  <h2>7. Notación Científica</h2>
  <div class="formula">\( N = a \times 10^n \), con \( 1 \leq |a| < 10 \), \( n \in \mathbb{Z} \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 6{,}37 \times 10^6 = 6{,}370{,}000 \)</div>
</div>

<div class="section" id="propiedades">
  <h2>8. Propiedades Fundamentales (Resumen)</h2>
  <table>
    <tr><th>Propiedad</th><th>Fórmula</th><th>Ejemplo</th></tr>
    <tr><td>Producto misma base</td><td>\( a^m a^n = a^{m+n} \)</td><td>\( 2^3\cdot 2^4 = 2^7 \)</td></tr>
    <tr><td>Cociente misma base</td><td>\( a^m/a^n = a^{m-n} \)</td><td>\( 3^5/3^2 = 3^3 \)</td></tr>
    <tr><td>Potencia de producto</td><td>\( (ab)^n = a^n b^n \)</td><td>\( (2\cdot3)^3 = 2^3 3^3 \)</td></tr>
    <tr><td>Potencia de cociente</td><td>\( (a/b)^n = a^n/b^n \)</td><td>\( (4/2)^3 = 4^3/2^3 = 8 \)</td></tr>
    <tr><td>Potencia de potencia</td><td>\( (a^m)^n = a^{mn} \)</td><td>\( (2^3)^2 = 2^6 \)</td></tr>
  </table>
</div>

<div class="section" id="exponentes-especiales">
  <h2>3. Exponentes Especiales</h2>
  <div class="formula"><strong>Cero:</strong> \( a^0 = 1 \) (\( a\neq0 \))</div>
  <div class="formula"><strong>Negativo:</strong> \( a^{-n} = 1/a^n \)</div>
  <div class="formula"><strong>Fraccionario:</strong> \( a^{m/n} = \sqrt[n]{a^m} \)</div>
</div>

<div class="section" id="operaciones">
  <h2>4. Operaciones con Potencias</h2>
  <div class="formula"><strong>Suma/resta:</strong> Solo con misma base y exponente: \( ax^n + bx^n = (a+b)x^n \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( 2\cdot3^2 + 5\cdot3^2 = 7\cdot9 = 63 \)</div>
</div>

<div class="section" id="potencias-potencias">
  <h2>5. Potencias de Potencias</h2>
  <div class="formula">\( (a^m)^n = a^{mn} \)</div>
  <div class="example">\( (2^3)^4 = 2^{12} = 4096 \)</div>
  <div class="note"><strong>Nota:</strong> \( a^{m^n} \neq (a^m)^n \)</div>
</div>

<div class="section" id="notacion-cientifica">
  <h2>6. Notación Científica</h2>
  <div class="formula">\( N = a\times 10^n \), con \( 1\le |a|<10 \), \( n\in\mathbb{Z} \)</div>
  <div class="example">\( 6{,}37\times 10^6 \), \( 2{,}5\times 10^{-8} \)</div>
</div>

<div class="section" id="radicales">
  <h2>7. Relación con Radicales</h2>
  <div class="formula">\( \sqrt[n]{a} = a^{1/n} \), \( \sqrt[n]{a^m} = a^{m/n} \)</div>
</div>

<div class="section" id="ecuaciones">
  <h2>8. Ecuaciones Exponenciales</h2>
  <div class="example"><strong>Ejemplo:</strong> \( 2^{x+1} = 8 \Rightarrow x=2 \). Usando logaritmos: \( 3^x=10 \Rightarrow x=\frac{1}{\log 3} \)</div>
</div>

<div class="section" id="aplicaciones">
  <h2>9. Aplicaciones</h2>
  <div class="formula"><strong>Interés compuesto:</strong> \( A = P (1 + r/n)^{nt} \)</div>
  <div class="formula"><strong>Crecimiento exponencial:</strong> \( P(t) = P_0 e^{rt} \)</div>
</div>

<div class="important">
  <h3>Consideraciones Finales</h3>
  <ul>
    <li>Propiedades de potencias son clave para simplificar expresiones.</li>
    <li>Diferenciar entre \( (a^m)^n \) y \( a^{m^n} \).</li>
  </ul>
</div>

<?php include __DIR__ . '/footer.php'; ?>
