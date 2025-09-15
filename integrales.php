<?php
$title = 'Formulario de Integrales';
$section = 'integrales';
$color = '#a855f7'; // morado
include __DIR__ . '/header.php';
?>

<style>
  h2 { color: var(--fg); border-bottom: 2px solid var(--accent); padding-bottom: 10px; margin-top: 30px; }
  h3 { color: var(--accent); }
  .section { background: #ffffff; color: #111827; padding: 25px; margin-bottom: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .formula { background: #f0e6f5; padding: 15px; border-left: 5px solid var(--accent); margin: 15px 0; border-radius: 0 5px 5px 0; overflow-x: auto; }
  .example { background: #f9f9f9; padding: 15px; border-left: 5px solid #22c55e; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .note { background: #fff4e6; padding: 15px; border-left: 5px solid #f59e0b; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .important { background: #ffe6e6; padding: 15px; border-left: 5px solid #ef4444; margin: 15px 0; border-radius: 0 5px 5px 0; }
  .method { background: #e8f4fc; padding: 15px; margin: 15px 0; border-radius: 5px; border-left: 5px solid #3498db; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; color: #111827; }
  th { background: var(--accent); color: #fff; }
  tr:hover { background: #f5f0f9; }
  .toc { background: #ffffff; color: #111827; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,.08); }
  .toc h3 { margin-top: 0; color: var(--fg); }
  .toc a { color: var(--accent); text-decoration: none; }
  .toc a:hover { text-decoration: underline; }
  @media (max-width: 768px) { .section { padding: 15px; } }
</style>

<header>
  <h1>Formulario de Integrales</h1>
  <p>Guía exhaustiva de todos los métodos de integración y tipos de integrales</p>
</header>

<div class="section" id="interactive-integrales">
  <h2>Canvas interactivo: área bajo la curva</h2>
  <p>Arrastra con el mouse para seleccionar un intervalo [a, b]. Función de ejemplo: f(x) = sin(x) + 1</p>
  <canvas id="cv-integrales" width="800" height="320" style="width:100%; max-width:100%; border:1px solid #ddd; border-radius:8px; background:#fff"></canvas>
  <p style="margin-top:8px; color:#374151;" id="info-integrales"></p>
  <script>
    (function(){
      const canvas = document.getElementById('cv-integrales');
      if(!canvas) return; const ctx = canvas.getContext('2d');
      const W=canvas.width, H=canvas.height;
      const xMin=-Math.PI*2, xMax=Math.PI*2, yMin=-0.5, yMax=2.5;
      const sx=W/(xMax-xMin), sy=H/(yMax-yMin);
      const X=(x)=> (x-xMin)*sx; const Y=(y)=> H-(y-yMin)*sy;
      function f(x){ return Math.sin(x)+1; }
      function drawAxes(){
        // background grid
        ctx.lineWidth=1; ctx.strokeStyle='#e5e7eb';
        for(let x=Math.ceil(xMin); x<=xMax; x++){ ctx.beginPath(); ctx.moveTo(X(x),0); ctx.lineTo(X(x),H); ctx.stroke(); }
        for(let y=Math.ceil(yMin); y<=yMax; y++){ ctx.beginPath(); ctx.moveTo(0,Y(y)); ctx.lineTo(W,Y(y)); ctx.stroke(); }
        // axes
        ctx.strokeStyle='#9ca3af'; ctx.lineWidth=1.5; const yAxis=X(0), xAxis=Y(0);
        ctx.beginPath(); ctx.moveTo(0,xAxis); ctx.lineTo(W,xAxis); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(yAxis,0); ctx.lineTo(yAxis,H); ctx.stroke();
        // ticks and labels
        ctx.save(); ctx.fillStyle='#6b7280'; ctx.font='12px system-ui, Segoe UI, sans-serif';
        ctx.textAlign='center'; ctx.textBaseline='top';
        for(let x=Math.ceil(xMin); x<=xMax; x++){
          const Xp=X(x); ctx.strokeStyle='#9ca3af'; ctx.lineWidth=1;
          ctx.beginPath(); ctx.moveTo(Xp,xAxis-4); ctx.lineTo(Xp,xAxis+4); ctx.stroke();
          if(x!==0 && Xp>=0 && Xp<=W) ctx.fillText(String(x), Xp, xAxis+6);
        }
        ctx.textAlign='right'; ctx.textBaseline='middle';
        for(let y=Math.ceil(yMin); y<=yMax; y++){
          const Yp=Y(y); ctx.strokeStyle='#9ca3af'; ctx.lineWidth=1;
          ctx.beginPath(); ctx.moveTo(yAxis-4,Yp); ctx.lineTo(yAxis+4,Yp); ctx.stroke();
          if(y!==0 && Yp>=0 && Yp<=H) ctx.fillText(String(y), yAxis-6, Yp);
        }
        ctx.textAlign='left'; ctx.textBaseline='top'; ctx.fillStyle='#111827';
        ctx.fillText('x', W-12, xAxis+6);
        ctx.textAlign='right'; ctx.fillText('y', yAxis-6, 4);
        ctx.restore();
      }
      function drawGuides(xp){
        const yp=f(xp); const px=X(xp), py=Y(yp);
        ctx.save(); ctx.setLineDash([6,6]); ctx.strokeStyle='#8b5cf6'; ctx.lineWidth=1.2;
        // vertical to x-axis
        ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(px, Y(0)); ctx.stroke();
        // horizontal to y-axis
        ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(X(0), py); ctx.stroke();
        ctx.setLineDash([]);
        // point and labels
        ctx.fillStyle='#8b5cf6'; ctx.beginPath(); ctx.arc(px, py, 3, 0, Math.PI*2); ctx.fill();
        ctx.fillStyle='#111827'; ctx.font='12px system-ui, Segoe UI, sans-serif';
        ctx.textAlign='center'; ctx.textBaseline='bottom'; ctx.fillText(`x = ${xp.toFixed(2)}`, px, Y(0)-4);
        ctx.textAlign='right'; ctx.textBaseline='middle'; ctx.fillText(`f(x) = ${yp.toFixed(2)}`, X(0)-6, py);
        ctx.restore();
      }
      function drawIntervalMarkers(a,b){
        // Ensure a <= b
        let ai=a, bi=b; if(ai>bi){ const t=ai; ai=bi; bi=t; }
        const pts=[{x:ai,label:'a'},{x:bi,label:'b'}];
        ctx.save();
        ctx.setLineDash([5,4]); ctx.strokeStyle='#0ea5e9'; ctx.lineWidth=1.2;
        for(const p of pts){
          const px=X(p.x), py=Y(f(p.x));
          // vertical line to x-axis
          ctx.beginPath(); ctx.moveTo(px, Y(0)); ctx.lineTo(px, py); ctx.stroke();
        }
        ctx.setLineDash([]);
        // markers and labels near x-axis and points on curve
        ctx.fillStyle='#0ea5e9';
        ctx.font='12px system-ui, Segoe UI, sans-serif';
        ctx.textAlign='center'; ctx.textBaseline='top';
        const xAxis=Y(0);
        for(const p of pts){
          const px=X(p.x), py=Y(f(p.x));
          // small tick at axis
          ctx.strokeStyle='#0ea5e9'; ctx.lineWidth=1;
          ctx.beginPath(); ctx.moveTo(px, xAxis-5); ctx.lineTo(px, xAxis+5); ctx.stroke();
          // label under axis
          ctx.fillStyle='#111827';
          ctx.fillText(`${p.label} = ${p.x.toFixed(2)}`, px, xAxis+6);
          // point on curve
          ctx.fillStyle='#0ea5e9'; ctx.beginPath(); ctx.arc(px, py, 3, 0, Math.PI*2); ctx.fill();
        }
        ctx.restore();
      }
      function drawFunc(){
        ctx.lineWidth=2; ctx.strokeStyle='#a855f7'; ctx.beginPath();
        for(let i=0;i<=W;i++){ const x=xMin+i/sx; const y=f(x); const yy=Y(y); if(i===0) ctx.moveTo(i,yy); else ctx.lineTo(i,yy);} ctx.stroke();
      }
      function shade(a,b){
        if(a>b){ const t=a; a=b; b=t; }
        const steps = Math.max(2, Math.floor((X(b)-X(a))/2));
        ctx.fillStyle='rgba(168,85,247,0.18)';
        ctx.beginPath(); ctx.moveTo(X(a), Y(0));
        for(let i=0;i<=steps;i++){ const xi=a + (b-a)*i/steps; ctx.lineTo(X(xi), Y(f(xi))); }
        ctx.lineTo(X(b), Y(0)); ctx.closePath(); ctx.fill();
      }
      function integrateTrap(a,b,n=400){ if(a>b){ const t=a; a=b; b=t; } let s=0; const h=(b-a)/n; let prev=f(a);
        for(let i=1;i<=n;i++){ const x=a+i*h; const fx=f(x); s += (prev+fx)*0.5*h; prev=fx; } return s; }
      let dragging=false, xa=-1, xb=1;
      function render(){ ctx.clearRect(0,0,W,H); drawAxes(); shade(xa,xb); drawFunc(); drawIntervalMarkers(xa,xb); if(hoverLocked){ drawGuides(hoverX); } else { drawGuides(currMouseX); } updateInfo(); }
      function updateInfo(){ const info=document.getElementById('info-integrales'); if(!info) return; const area=integrateTrap(xa,xb); const x=hoverLocked?hoverX:currMouseX; info.textContent = `a = ${xa.toFixed(2)}, b = ${xb.toFixed(2)}, Área ≈ ${area.toFixed(3)} | x = ${x.toFixed(2)}, f(x) = ${f(x).toFixed(3)}`; }
      const clamp=(v,a,b)=> Math.max(a, Math.min(b,v));
      function pxToX(px){ return xMin + px/sx; }
      canvas.addEventListener('mousedown', (e)=>{ dragging=true; const r=canvas.getBoundingClientRect(); const scaleX = canvas.width / r.width; const px=(e.clientX-r.left)*scaleX; const x=clamp(pxToX(px), xMin, xMax); xa=x; xb=x; currMouseX=x; if(hoverLocked){ hoverLocked=false; } render(); });
      window.addEventListener('mouseup', ()=>{ dragging=false; });
      canvas.addEventListener('mousemove', (e)=>{ const r=canvas.getBoundingClientRect(); const scaleX = canvas.width / r.width; const px=(e.clientX-r.left)*scaleX; const x=clamp(pxToX(px), xMin, xMax); currMouseX=x; if(dragging){ xb=x; } render(); });
      canvas.addEventListener('click', ()=>{ if(!dragging){ hoverLocked=!hoverLocked; hoverX = currMouseX; render(); } });
      render();
    })();
  </script>
</div>

<div class="section" id="ejercicios">
  <h2>Ejercicios de Integrales</h2>
  <p>Genera ejercicios aleatorios por tema y por fórmula, y revisa la solución paso a paso.</p>
  <style>
    .ix-controls { display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin: 8px 0 14px; }
    .ix-controls select, .ix-controls button { padding: 8px 10px; border-radius: 10px; border:1px solid #d1d5db; background:#f9fafb; color:#111827; }
    #ix-new { background:#a855f7; color:#fff; border-color:#a855f7; }
    #ix-new:hover { filter: brightness(0.95); }
    #ix-reveal { background:#10b981; color:#0b2b22; border-color:#10b981; }
    #ix-reveal[aria-expanded="true"] { background:#6b7280; color:#fff; border-color:#6b7280; }
    .ix-card { background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; padding:16px; }
    .ix-card h3 { margin:0 0 8px 0; color:#111827; }
    .ix-solution { display:none; margin-top:12px; border-top:1px dashed #d1d5db; padding-top:12px; }
    .ix-solution.visible { display:block; }
    .formula-section { background: #f0e6f5; border-left: 4px solid #a855f7; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
    .steps-section { background: #f9f9f9; border-left: 4px solid #9ca3af; border-radius: 0 6px 6px 0; padding: 10px 12px; margin: 8px 0; }
    .answer { background: #f0fdf4; border:1px dashed #10b981; border-radius: 8px; padding: 10px 12px; margin: 8px 0; }
    .badge { display:inline-block; padding:3px 8px; border-radius:999px; border:1px solid #d1d5db; font-size:12px; color:#111827; }
  </style>
  <div class="ix-controls">
    <label> Tema:
      <select id="ix-topic">
        <option value="basicas">Básicas</option>
        <option value="propiedades">Propiedades</option>
        <option value="trigonometricas">Trigonométricas</option>
        <option value="exponenciales">Exponenciales y Logarítmicas</option>
        <option value="sustitucion">Sustitución</option>
        <option value="partes">Por partes</option>
        <option value="trig-sub">Sustitución trigonométrica</option>
        <option value="fracciones">Fracciones parciales</option>
        <option value="impropias">Impropias</option>
        <option value="definidas">Definidas</option>
        <option value="aplicaciones">Aplicaciones</option>
        <option value="multiples">Múltiples</option>
      </select>
    </label>
    <label> Fórmula:
      <select id="ix-formula">
        <option value="">Aleatorio</option>
      </select>
    </label>
    <button id="ix-new">Nuevo ejercicio</button>
    <button id="ix-reveal" disabled>Mostrar solución</button>
    <a class="badge" id="ix-link" href="#" target="_self" rel="noopener">Ir a la teoría</a>
  </div>
  <div class="ix-card">
    <h3 id="ix-title">Ejercicio</h3>
    <div id="ix-prob">Selecciona un tema y pulsa "Nuevo ejercicio".</div>
    <div id="ix-sol" class="ix-solution"></div>
  </div>
  <script>
    (function(){
      const topic = document.getElementById('ix-topic');
      const formulaSel = document.getElementById('ix-formula');
      const btnNew = document.getElementById('ix-new');
      const btnReveal = document.getElementById('ix-reveal');
      const titleEl = document.getElementById('ix-title');
      const probEl = document.getElementById('ix-prob');
      const solEl = document.getElementById('ix-sol');
      const linkEl = document.getElementById('ix-link');

      function rnd(){ return Math.random(); }
      function rndInt(a,b){ return Math.floor(rnd()*(b-a+1))+a; }
      function choice(arr){ return arr[Math.floor(rnd()*arr.length)]; }

      const SECTION_LINK = {
        'basicas': '#basicas', 'propiedades': '#propiedades', 'trigonometricas': '#trigonometricas',
        'exponenciales': '#exponenciales', 'sustitucion': '#sustitucion', 'partes': '#partes',
        'trig-sub': '#trig-sub', 'fracciones': '#fracciones', 'impropias': '#impropias',
        'definidas': '#definidas', 'aplicaciones': '#aplicaciones', 'multiples': '#multiples'
      };

      const FORMULAS = {
        basicas: [
          {id:'k', label:'∫k dx'},
          {id:'x^n', label:'∫x^n dx'},
          {id:'1/x', label:'∫1/x dx'},
          {id:'e^x', label:'∫e^x dx'},
          {id:'a^x', label:'∫a^x dx'},
          {id:'sin', label:'∫sin x dx'},
          {id:'cos', label:'∫cos x dx'},
          {id:'sec^2', label:'∫sec^2 x dx'},
          {id:'csc^2', label:'∫csc^2 x dx'},
          {id:'sec*tan', label:'∫sec x tan x dx'},
          {id:'csc*cot', label:'∫csc x cot x dx'},
          {id:'1/sqrt(1-x^2)', label:'∫1/√(1-x^2) dx'},
          {id:'1/(1+x^2)', label:'∫1/(1+x^2) dx'}
        ],
        propiedades: [ {id:'linealidad', label:'Linealidad'} ],
        trigonometricas: [
          {id:'tan', label:'∫tan x dx'}, {id:'cot', label:'∫cot x dx'},
          {id:'sec', label:'∫sec x dx'}, {id:'csc', label:'∫csc x dx'},
          {id:'sin^2', label:'∫sin^2 x dx'}, {id:'cos^2', label:'∫cos^2 x dx'},
          {id:'sinmcosn', label:'∫sin(mx)cos(nx) dx'}
        ],
        exponenciales: [
          {id:'ln', label:'∫ln x dx'}, {id:'log_a', label:'∫log_a x dx'},
          {id:'x e^{ax}', label:'∫x e^{ax} dx'}, {id:'x^n e^{ax}', label:'∫x^n e^{ax} dx'},
          {id:'e^{ax} sin bx', label:'∫e^{ax} sin bx dx'}, {id:'e^{ax} cos bx', label:'∫e^{ax} cos bx dx'},
          {id:'e^x/(e^x+1)', label:'∫ e^x/(e^x+1) dx'}, {id:'1/(x ln x)', label:'∫ 1/(x ln x) dx'}
        ],
        sustitucion: [ {id:'ej', label:'Caso típico'} ],
        partes: [ {id:'xe^x', label:'∫x e^x dx'} ],
        'trig-sub': [ {id:'a2-x2', label:'√(a^2-x^2)'}, {id:'a2+x2', label:'√(a^2+x^2)'}, {id:'x2-a2', label:'√(x^2-a^2)'} ],
        fracciones: [ {id:'simple', label:'Descomposición simple'} ],
        impropias: [ {id:'tipoI', label:'Tipo I: a→∞'}, {id:'tipoII', label:'Tipo II: discontinuidad'} ],
        definidas: [ {id:'sin_0_pi', label:'∫_0^π sin x dx'} ],
        aplicaciones: [ {id:'area', label:'Área bajo curva'} ],
        multiples: [ {id:'doble_rect', label:'Doble rectangular'}, {id:'polares', label:'Polares'} ]
      };

      function populateFormulas(){
        const t = topic.value; const arr = FORMULAS[t]||[]; const prev=formulaSel.value;
        formulaSel.innerHTML = '<option value="">Aleatorio</option>' + arr.map(o=>`<option value="${o.id}">${o.label}</option>`).join('');
        if(prev && arr.find(o=>o.id===prev)) formulaSel.value=prev; else formulaSel.value='';
      }

      function typeset(){ if(window.MathJax && MathJax.typesetPromise){ MathJax.typesetPromise([probEl, solEl]); } }

      function buildExercise(kind, fid){
        if(kind==='basicas'){
          if(!fid){ fid = choice(FORMULAS.basicas).id; }
          if(fid==='k'){ const k=rndInt(-6,6)||1; return { title:'Integral de constante', problem:`\\( \\int ${k} \, dx \\)`, formula:`\\( \\int k dx = kx + C \\)`, steps:[`k=${k}`], answer:`\\( ${k}x + C \\)` } }
          if(fid==='x^n'){ const n=rndInt(-3,5); if(n===-1){ return { title:'Integral 1/x', problem:`\\( \\int x^{-1} dx \\)`, formula:`\\( \\int x^{-1} dx = \\ln|x| + C \\)`, steps:[], answer:`\\( \\ln|x| + C \\)` } } const nn=n+1; return { title:'Integral de potencia', problem:`\\( \\int x^{${n}} dx \\)`, formula:`\\( \\int x^n dx = \\dfrac{x^{n+1}}{n+1} + C \\)`, steps:[`n=${n}`], answer:`\\( \\dfrac{x^{${nn}}}{${nn}} + C \\)` } }
          if(fid==='1/x'){ return { title:'Integral 1/x', problem:`\\( \\int \\dfrac{1}{x} dx \\)`, formula:`\\( \\int \\dfrac{1}{x} dx = \\ln|x| + C \\)`, steps:[], answer:`\\( \\ln|x| + C \\)` } }
          if(fid==='e^x'){ return { title:'Integral e^x', problem:`\\( \\int e^x dx \\)`, formula:`\\( \\int e^x dx = e^x + C \\)`, steps:[], answer:`\\( e^x + C \\)` } }
          if(fid==='a^x'){ const a=rndInt(2,7); return { title:'Integral a^x', problem:`\\( \\int ${a}^x dx \\)`, formula:`\\( \\int a^x dx = \\dfrac{a^x}{\\ln a} + C \\)`, steps:[`a>0, a\\ne1`], answer:`\\( \\dfrac{${a}^x}{\\ln ${a}} + C \\)` } }
          if(fid==='sin'){ return { title:'Integral sin x', problem:`\\( \\int \\sin x \, dx \\)`, formula:`\\( \\int \\sin x dx = -\\cos x + C \\)`, steps:[], answer:`\\( -\\cos x + C \\)` } }
          if(fid==='cos'){ return { title:'Integral cos x', problem:`\\( \\int \\cos x \, dx \\)`, formula:`\\( \\int \\cos x dx = \\sin x + C \\)`, steps:[], answer:`\\( \\sin x + C \\)` } }
          if(fid==='sec^2'){ return { title:'Integral sec^2 x', problem:`\\( \\int \\sec^2 x dx \\)`, formula:`\\( \\int \\sec^2 x dx = \\tan x + C \\)`, steps:[], answer:`\\( \\tan x + C \\)` } }
          if(fid==='csc^2'){ return { title:'Integral csc^2 x', problem:`\\( \\int \\csc^2 x dx \\)`, formula:`\\( \\int \\csc^2 x dx = -\\cot x + C \\)`, steps:[], answer:`\\( -\\cot x + C \\)` } }
          if(fid==='sec*tan'){ return { title:'Integral sec x tan x', problem:`\\( \\int \\sec x \\tan x dx \\)`, formula:`\\( \\int \\sec x \\tan x dx = \\sec x + C \\)`, steps:[], answer:`\\( \\sec x + C \\)` } }
          if(fid==='csc*cot'){ return { title:'Integral csc x cot x', problem:`\\( \\int \\csc x \\cot x dx \\)`, formula:`\\( \\int \\csc x \\cot x dx = -\\csc x + C \\)`, steps:[], answer:`\\( -\\csc x + C \\)` } }
          if(fid==='1/sqrt(1-x^2)'){ return { title:'Integral 1/√(1-x^2)', problem:`\\( \\int \\dfrac{dx}{\\sqrt{1-x^2}} \\)`, formula:`= \\arcsin x + C`, steps:[], answer:`\\( \\arcsin x + C \\)` } }
          if(fid==='1/(1+x^2)'){ return { title:'Integral 1/(1+x^2)', problem:`\\( \\int \\dfrac{dx}{1+x^2} \\)`, formula:`= \\arctan x + C`, steps:[], answer:`\\( \\arctan x + C \\)` } }
        }

        if(kind==='propiedades'){
          return { title:'Linealidad', problem:`\\( \\int (3x^2 + 2\\sin x) dx \\)`, formula:`\\( \\int(af+bg)=a\\int f + b\\int g \\)`, steps:[`3\\int x^2 dx + 2\\int \\sin x dx`], answer:`\\( x^3 - 2\\cos x + C \\)` };
        }

        if(kind==='trigonometricas'){
          if(!fid){ fid = choice(FORMULAS.trigonometricas).id; }
          if(fid==='tan'){ return { title:'∫tan x', problem:`\\( \\int \\tan x dx \\)`, formula:`= -\\ln|\\cos x| + C`, steps:[], answer:`\\( -\\ln|\\cos x| + C \\)` } }
          if(fid==='cot'){ return { title:'∫cot x', problem:`\\( \\int \\cot x dx \\)`, formula:`= \\ln|\\sin x| + C`, steps:[], answer:`\\( \\ln|\\sin x| + C \\)` } }
          if(fid==='sec'){ return { title:'∫sec x', problem:`\\( \\int \\sec x dx \\)`, formula:`= \\ln|\\sec x + \\tan x| + C`, steps:[`Multiplica y divide por (sec x + tan x)`], answer:`\\( \\ln|\\sec x + \\tan x| + C \\)` } }
          if(fid==='csc'){ return { title:'∫csc x', problem:`\\( \\int \\csc x dx \\)`, formula:`= -\\ln|\\csc x + \\cot x| + C`, steps:[], answer:`\\( -\\ln|\\csc x + \\cot x| + C \\)` } }
          if(fid==='sin^2'){ return { title:'∫sin^2 x', problem:`\\( \\int \\sin^2 x dx \\)`, formula:`Identidad \\sin^2 x = (1-\\cos 2x)/2`, steps:[`Integra término a término`], answer:`\\( x/2 - \\sin 2x/4 + C \\)` } }
          if(fid==='cos^2'){ return { title:'∫cos^2 x', problem:`\\( \\int \\cos^2 x dx \\)`, formula:`\\cos^2 x = (1+\\cos 2x)/2`, steps:[], answer:`\\( x/2 + \\sin 2x/4 + C \\)` } }
          if(fid==='sinmcosn'){ const m=rndInt(1,3), n=rndInt(1,3); return { title:'∫sin(mx)cos(nx)', problem:`\\( \\int \\sin(${m}x) \\cos(${n}x) dx \\)`, formula:`Producto a suma`, steps:[`Usa identidades`], answer:`\\( -\\dfrac{\\cos(${m+n}x)}{2(${m+n})} - \\dfrac{\\cos(${m-n}x)}{2(${m-n})} + C \\)` } }
        }

        if(kind==='exponenciales'){
          if(!fid){ fid = choice(FORMULAS.exponenciales).id; }
          if(fid==='ln'){ return { title:'∫ln x', problem:`\\( \\int \\ln x dx \\)`, formula:`Partes con u=\\ln x`, steps:[`u=ln x, dv=dx`], answer:`\\( x\\ln x - x + C \\)` } }
          if(fid==='log_a'){ const a=rndInt(2,9); return { title:'∫log_a x', problem:`\\( \\int \\log_{${a}} x dx \\)`, formula:`= (x\\ln x - x)/\\ln a + C`, steps:[], answer:`\\( \\dfrac{x\\ln x - x}{\\ln ${a}} + C \\)` } }
          if(fid==='x e^{ax}'){ const a=rndInt(1,5); return { title:'∫x e^{ax}', problem:`\\( \\int x e^{${a}x} dx \\)`, formula:`Partes`, steps:[`u=x, dv=e^{ax}dx`], answer:`\\( \\frac{e^{${a}x}(${a}x-1)}{${a*a}} + C \\)` } }
          if(fid==='x^n e^{ax}'){ const a=rndInt(1,4), n=rndInt(2,4); return { title:'∫x^n e^{ax}', problem:`\\( \\int x^{${n}} e^{${a}x} dx \\)`, formula:`Partes repetidas`, steps:[`Aplica ${n} veces`], answer:`\\( e^{${a}x} P_${n}(x) + C \\)` } }
          if(fid==='e^{ax} sin bx'){ const a=rndInt(1,4), b=rndInt(1,4); return { title:'∫e^{ax} sin bx', problem:`\\( \\int e^{${a}x} \\sin(${b}x) dx \\)`, formula:`Resultado estándar`, steps:[], answer:`\\( \\frac{e^{${a}x}(${a}\\sin ${b}x - ${b}\\cos ${b}x)}{${a*a + b*b}} + C \\)` } }
          if(fid==='e^{ax} cos bx'){ const a=rndInt(1,4), b=rndInt(1,4); return { title:'∫e^{ax} cos bx', problem:`\\( \\int e^{${a}x} \\cos(${b}x) dx \\)`, formula:`Resultado estándar`, steps:[], answer:`\\( \\frac{e^{${a}x}(${a}\\cos ${b}x + ${b}\\sin ${b}x)}{${a*a + b*b}} + C \\)` } }
          if(fid==='e^x/(e^x+1)'){ return { title:'∫ e^x/(e^x+1)', problem:`\\( \\int \\dfrac{e^x}{e^x+1} dx \\)`, formula:`Sustitución u=e^x+1`, steps:[`u=e^x+1, du=e^x dx`], answer:`\\( \\ln(e^x+1) + C \\)` } }
          if(fid==='1/(x ln x)'){ return { title:'∫ 1/(x ln x)', problem:`\\( \\int \\dfrac{dx}{x \\ln x} \\)`, formula:`u=\\ln x`, steps:[`du=dx/x`], answer:`\\( \\ln|\\ln x| + C \\)` } }
        }

        if(kind==='sustitucion'){
          return { title:'Sustitución', problem:`\\( \\int 2x \\cos(x^2) dx \\)`, formula:`u=x^2`, steps:[`du=2x dx`], answer:`\\( \\sin(x^2) + C \\)` };
        }
        if(kind==='partes'){
          return { title:'Por partes', problem:`\\( \\int x e^x dx \\)`, formula:`\\( \\int u dv = uv - \\int v du \\)`, steps:[`u=x, dv=e^x dx`], answer:`\\( x e^x - e^x + C \\)` };
        }
        if(kind==='trig-sub'){
          if(!fid){ fid = choice(FORMULAS['trig-sub']).id; }
          if(fid==='a2-x2'){ const a=rndInt(2,6); return { title:'Sustitución x=a sinθ', problem:`\\( \\int \\dfrac{dx}{\\sqrt{${a}^2-x^2}} \\)`, formula:`x=a\\sin\\theta`, steps:[`dx=a\\cos\\theta d\\theta`], answer:`\\( \\arcsin(x/${a}) + C \\)` } }
          if(fid==='a2+x2'){ const a=rndInt(2,6); return { title:'Sustitución x=a tanθ', problem:`\\( \\int \\dfrac{dx}{x^2+${a}^2} \\)`, formula:`x=a\\tan\\theta`, steps:[`dx=a\\sec^2\\theta d\\theta`], answer:`\\( \\dfrac{1}{${a}} \\arctan(x/${a}) + C \\)` } }
          if(fid==='x2-a2'){ const a=rndInt(2,6); return { title:'Sustitución x=a secθ', problem:`\\( \\int \\dfrac{dx}{\\sqrt{x^2-${a}^2}} \\)`, formula:`x=a\\sec\\theta`, steps:[`dx=a\\sec\\theta\\tan\\theta d\\theta`], answer:`\\( \\operatorname{arcosh}(x/${a}) + C \\)` } }
        }
        if(kind==='fracciones'){
          return { title:'Fracciones parciales', problem:`\\( \\int \\dfrac{x+5}{x^2+x-6} dx \\)`, formula:`Factoriza y descompón`, steps:[`(x+5)/((x+3)(x-2)) = A/(x+3)+B/(x-2)`], answer:`\\( A \\ln|x+3| + B \\ln|x-2| + C \\)` };
        }
        if(kind==='impropias'){
          if(!fid){ fid = choice(FORMULAS.impropias).id; }
          if(fid==='tipoI'){ return { title:'Impropia tipo I', problem:`\\( \\int_1^{\\infty} x^{-2} dx \\)`, formula:`Límite b→∞`, steps:[`= [ -x^{-1} ]_1^b`], answer:`\\( 1 \\)` } }
          if(fid==='tipoII'){ return { title:'Impropia tipo II', problem:`\\( \\int_{-1}^{1} \\dfrac{dx}{x} \\)`, formula:`Partir en puntos de discontinuidad`, steps:[`No converge`], answer:`Divergente` } }
        }
        if(kind==='definidas'){
          return { title:'Definida', problem:`\\( \\int_0^{\\pi} \\sin x dx \\)`, formula:`Antiderivada -\\cos x`, steps:[`[ -\\cos x ]_0^{\\pi}`], answer:`\\( 2 \\)` };
        }
        if(kind==='aplicaciones'){
          return { title:'Área bajo la curva', problem:`Área bajo \\( y=x^2 \\) en [0,2]`, formula:`\\( A=\\int_0^2 x^2 dx \\)`, steps:[`= [x^3/3]_0^2`], answer:`\\( 8/3 \\)` };
        }
        if(kind==='multiples'){
          if(!fid){ fid = choice(FORMULAS.multiples).id; }
          if(fid==='doble_rect'){ return { title:'Doble rectangular', problem:`\\( \\int_0^1 \\int_0^1 xy \, dy \, dx \\)`, formula:`Integra interno y luego externo`, steps:[`∫_0^1 xy dy = x/2`], answer:`\\( 1/4 \\)` } }
          if(fid==='polares'){ const a=rndInt(1,3); return { title:'Polares', problem:`Área círculo r≤${a}`, formula:`\\( A=\\int_0^{2\\pi}\\int_0^{${a}} r \, dr \, d\\theta \\)`, steps:[`= (a^2/2)∫_0^{2π} dθ`], answer:`\\( \\pi ${a}^2 \\)` } }
        }
        return { title:'No definido', problem:'-', formula:'-', steps:[], answer:'-' };
      }

      function updateLink(kind){ linkEl.href = SECTION_LINK[kind] || '#basicas'; }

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
    <li><a href="#ejercicios">0. Ejercicios</a></li>
    <li><a href="#basicas">1. Integrales Básicas e Inmediatas</a></li>
    <li><a href="#propiedades">2. Propiedades de las Integrales</a></li>
    <li><a href="#trigonometricas">3. Integrales Trigonométricas</a></li>
    <li><a href="#exponenciales">4. Integrales Exponenciales y Logarítmicas</a></li>
    <li><a href="#sustitucion">5. Método de Sustitución</a></li>
    <li><a href="#partes">6. Integración por Partes</a></li>
    <li><a href="#trig-sub">7. Sustitución Trigonométrica</a></li>
    <li><a href="#fracciones">8. Fracciones Parciales</a></li>
    <li><a href="#impropias">9. Integrales Impropias</a></li>
    <li><a href="#definidas">10. Integrales Definidas</a></li>
    <li><a href="#aplicaciones">11. Aplicaciones de las Integrales</a></li>
    <li><a href="#multiples">12. Integrales Múltiples</a></li>
  </ul>
</div>

<div class="section" id="basicas">
  <h2>1. Integrales Básicas e Inmediatas</h2>
  <table>
    <tr><th>Función</th><th>Integral</th></tr>
    <tr><td>\( \int k \, dx \)</td><td>\( kx + C \)</td></tr>
    <tr><td>\( \int x^n \, dx \)</td><td>\( \frac{x^{n+1}}{n+1} + C, \; n \neq -1 \)</td></tr>
    <tr><td>\( \int \frac{1}{x} \, dx \)</td><td>\( \ln|x| + C \)</td></tr>
    <tr><td>\( \int e^x \, dx \)</td><td>\( e^x + C \)</td></tr>
    <tr><td>\( \int a^x \, dx \)</td><td>\( \frac{a^x}{\ln a} + C \)</td></tr>
    <tr><td>\( \int \sin x \, dx \)</td><td>\( -\cos x + C \)</td></tr>
    <tr><td>\( \int \cos x \, dx \)</td><td>\( \sin x + C \)</td></tr>
    <tr><td>\( \int \sec^2 x \, dx \)</td><td>\( \tan x + C \)</td></tr>
    <tr><td>\( \int \csc^2 x \, dx \)</td><td>\( -\cot x + C \)</td></tr>
    <tr><td>\( \int \sec x \tan x \, dx \)</td><td>\( \sec x + C \)</td></tr>
    <tr><td>\( \int \csc x \cot x \, dx \)</td><td>\( -\csc x + C \)</td></tr>
    <tr><td>\( \int \frac{1}{\sqrt{1-x^2}} \, dx \)</td><td>\( \arcsin x + C \)</td></tr>
    <tr><td>\( \int \frac{1}{1+x^2} \, dx \)</td><td>\( \arctan x + C \)</td></tr>
  </table>
</div>

<div class="section" id="propiedades">
  <h2>2. Propiedades de las Integrales</h2>
  <div class="formula"><strong>Linealidad:</strong> \( \int [af(x) + bg(x)] \, dx = a\int f(x) \, dx + b\int g(x) \, dx \)</div>
  <div class="formula"><strong>Aditividad:</strong> \( \int_a^b f(x) \, dx + \int_b^c f(x) \, dx = \int_a^c f(x) \, dx \)</div>
  <div class="formula"><strong>Desplazamiento:</strong> \( \int f(x + c) \, dx = F(x + c) + C \)</div>
  <div class="formula"><strong>Escalamiento:</strong> \( \int f(cx) \, dx = \frac{1}{c} F(cx) + C \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \int (3x^2 + 2\sin x) \, dx = x^3 - 2\cos x + C \)</div>
</div>

<div class="section" id="trigonometricas">
  <h2>3. Integrales Trigonométricas</h2>
  <table>
    <tr><th>Función</th><th>Integral</th></tr>
    <tr><td>\( \int \tan x \, dx \)</td><td>\( -\ln|\cos x| + C \)</td></tr>
    <tr><td>\( \int \cot x \, dx \)</td><td>\( \ln|\sin x| + C \)</td></tr>
    <tr><td>\( \int \sec x \, dx \)</td><td>\( \ln|\sec x + \tan x| + C \)</td></tr>
    <tr><td>\( \int \csc x \, dx \)</td><td>\( -\ln|\csc x + \cot x| + C \)</td></tr>
    <tr><td>\( \int \sin^2 x \, dx \)</td><td>\( \frac{x}{2} - \frac{\sin 2x}{4} + C \)</td></tr>
    <tr><td>\( \int \cos^2 x \, dx \)</td><td>\( \frac{x}{2} + \frac{\sin 2x}{4} + C \)</td></tr>
    <tr><td>\( \int \sin mx \cos nx \, dx \)</td><td>\( -\frac{\cos(m+n)x}{2(m+n)} - \frac{\cos(m-n)x}{2(m-n)} + C \)</td></tr>
  </table>
  <div class="note"><strong>Nota:</strong> Para integrales con potencias, usa identidades para reducir potencias.</div>
</div>

<div class="section" id="exponenciales">
  <h2>4. Integrales Exponenciales y Logarítmicas</h2>
  <table>
    <tr><th>Función</th><th>Integral</th></tr>
    <tr><td>\( \int \ln x \, dx \)</td><td>\( x\ln x - x + C \)</td></tr>
    <tr><td>\( \int \log_a x \, dx \)</td><td>\( \frac{x\ln x - x}{\ln a} + C \)</td></tr>
    <tr><td>\( \int x e^{ax} \, dx \)</td><td>\( \frac{e^{ax}(ax - 1)}{a^2} + C \)</td></tr>
    <tr><td>\( \int x^n e^{ax} \, dx \)</td><td>Usar integración por partes repetidamente</td></tr>
    <tr><td>\( \int e^{ax} \sin bx \, dx \)</td><td>\( \frac{e^{ax}(a\sin bx - b\cos bx)}{a^2 + b^2} + C \)</td></tr>
    <tr><td>\( \int e^{ax} \cos bx \, dx \)</td><td>\( \frac{e^{ax}(a\cos bx + b\sin bx)}{a^2 + b^2} + C \)</td></tr>
    <tr><td>\( \int \frac{e^x}{e^x + 1} \, dx \)</td><td>\( \ln(e^x + 1) + C \)</td></tr>
    <tr><td>\( \int \frac{dx}{x \ln x} \)</td><td>\( \ln|\ln x| + C \)</td></tr>
  </table>
  <div class="example"><strong>Ejemplo detallado:</strong> \( \int x^2 e^x \, dx \)<br>
    Usando integración por partes dos veces:<br>
    \( = x^2 e^x - 2x e^x + 2e^x + C = e^x(x^2 - 2x + 2) + C \)
  </div>
</div>

<div class="section" id="sustitucion">
  <h2>5. Método de Sustitución</h2>
  <div class="formula"><strong>Regla:</strong> \( \int f(g(x))g'(x) \, dx = \int f(u) \, du \) donde \( u = g(x) \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \int 2x\cos(x^2) \, dx = \sin(x^2) + C \)</div>
  <div class="note"><strong>Nota:</strong> Es la regla de la cadena en reversa.</div>
</div>

<div class="section" id="partes">
  <h2>6. Integración por Partes</h2>
  <div class="formula"><strong>Fórmula:</strong> \( \int u \, dv = uv - \int v \, du \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \int x e^x \, dx = x e^x - e^x + C \)</div>
  <div class="note"><strong>Regla LIATE:</strong> Log, Inversa trig., Algebraica, Trigonométrica, Exponencial.</div>
</div>

<div class="section" id="trig-sub">
  <h2>7. Sustitución Trigonométrica</h2>
  <table>
    <tr><th>Expresión</th><th>Sustitución</th><th>Identidad</th><th>dx</th></tr>
    <tr><td>\( \sqrt{a^2 - x^2} \)</td><td>\( x = a\sin\theta \)</td><td>\( 1 - \sin^2\theta = \cos^2\theta \)</td><td>\( dx = a\cos\theta \, d\theta \)</td></tr>
    <tr><td>\( \sqrt{a^2 + x^2} \)</td><td>\( x = a\tan\theta \)</td><td>\( 1 + \tan^2\theta = \sec^2\theta \)</td><td>\( dx = a\sec^2\theta \, d\theta \)</td></tr>
    <tr><td>\( \sqrt{x^2 - a^2} \)</td><td>\( x = a\sec\theta \)</td><td>\( \sec^2\theta - 1 = \tan^2\theta \)</td><td>\( dx = a\sec\theta\tan\theta \, d\theta \)</td></tr>
  </table>
  
  <h3>Ejemplos paso a paso:</h3>
  <div class="example">
    <strong>Ejemplo 1:</strong> \( \int \frac{dx}{\sqrt{9-x^2}} \)<br>
    • Sea \( x = 3\sin\theta \), entonces \( dx = 3\cos\theta \, d\theta \)<br>
    • \( \sqrt{9-x^2} = \sqrt{9-9\sin^2\theta} = 3\cos\theta \)<br>
    • \( \int \frac{3\cos\theta \, d\theta}{3\cos\theta} = \int d\theta = \theta + C \)<br>
    • \( = \arcsin(x/3) + C \)
  </div>
  
  <div class="example">
    <strong>Ejemplo 2:</strong> \( \int \frac{dx}{x^2\sqrt{x^2+4}} \)<br>
    • Sea \( x = 2\tan\theta \), entonces \( dx = 2\sec^2\theta \, d\theta \)<br>
    • \( \sqrt{x^2+4} = 2\sec\theta \)<br>
    • \( \int \frac{2\sec^2\theta \, d\theta}{4\tan^2\theta \cdot 2\sec\theta} = \frac{1}{4}\int \frac{\cos\theta}{\sin^2\theta} \, d\theta \)<br>
    • \( = -\frac{1}{4\sin\theta} + C = -\frac{\sqrt{x^2+4}}{4x} + C \)
  </div>
</div>

<div class="section" id="fracciones">
  <h2>8. Fracciones Parciales</h2>
  <div class="method"><strong>Para \( \frac{P(x)}{Q(x)} \) con grado(P) < grado(Q):</strong>
    <ol>
      <li>Factoriza Q(x)</li>
      <li>Expresa como suma de fracciones simples</li>
      <li>Determina las constantes</li>
      <li>Integra cada término</li>
    </ol>
  </div>
  <div class="example"><strong>Ejemplo:</strong> \( \int \frac{x+5}{x^2+x-6} \, dx = -\frac{2}{5}\ln|x+3| + \frac{7}{5}\ln|x-2| + C \)</div>
</div>

<div class="section" id="impropias">
  <h2>9. Integrales Impropias</h2>
  <div class="formula"><strong>Tipo I:</strong> \( \int_a^\infty f(x) \, dx = \lim_{b \to \infty} \int_a^b f(x) \, dx \)</div>
  <div class="formula"><strong>Tipo II:</strong> \( \int_a^b f(x) \, dx = \lim_{t \to c^-} \int_a^t f(x) \, dx + \lim_{t \to c^+} \int_t^b f(x) \, dx \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \int_1^\infty x^{-2} \, dx = 1 \)</div>
</div>

<div class="section" id="definidas">
  <h2>10. Integrales Definidas</h2>
  <div class="formula"><strong>Teorema Fundamental del Cálculo:</strong> Si \( F'(x) = f(x) \), entonces \( \int_a^b f(x) \, dx = F(b) - F(a) \)</div>
  <div class="example"><strong>Ejemplo:</strong> \( \int_0^{\pi} \sin x \, dx = 2 \)</div>
</div>

<div class="section" id="aplicaciones">
  <h2>11. Aplicaciones de las Integrales</h2>
  <div class="formula"><strong>Área bajo una curva:</strong> \( A = \int_a^b f(x) \, dx \)</div>
  <div class="formula"><strong>Volumen por discos:</strong> \( V = \pi \int_a^b [f(x)]^2 \, dx \)</div>
  <div class="formula"><strong>Longitud de arco:</strong> \( L = \int_a^b \sqrt{1 + [f'(x)]^2} \, dx \)</div>
</div>

<div class="section" id="multiples">
  <h2>12. Integrales Múltiples</h2>
  <div class="formula"><strong>Integral doble rectangular:</strong> \( \iint_R f(x,y) \, dA = \int_a^b \int_c^d f(x,y) \, dy \, dx \)</div>
  <div class="formula"><strong>Coordenadas polares:</strong> \( dA = r \, dr \, d\theta \), \( x = r\cos\theta, y = r\sin\theta \)</div>
  <div class="formula"><strong>Integral triple:</strong> \( \iiint_D f(x,y,z) \, dV = \int \int \int f(x,y,z) \, dx \, dy \, dz \)</div>
  
  <h3>Aplicaciones comunes:</h3>
  <div class="example">
    <strong>Área:</strong> \( A = \iint_R 1 \, dA \)<br>
    <strong>Volumen:</strong> \( V = \iint_R f(x,y) \, dA \) (bajo superficie z = f(x,y))<br>
    <strong>Masa:</strong> \( m = \iint_R \rho(x,y) \, dA \) (densidad ρ)
  </div>
  
  <div class="example">
    <strong>Ejemplo en polares:</strong> Área del círculo \( x^2 + y^2 \leq a^2 \)<br>
    \( A = \int_0^{2\pi} \int_0^a r \, dr \, d\theta = \int_0^{2\pi} \frac{a^2}{2} \, d\theta = \pi a^2 \)
  </div>
</div>

<div class="important">
  <h3>Consideraciones Finales</h3>
  <ul>
    <li>La práctica es esencial para elegir el método adecuado</li>
    <li>Algunas integrales no elementales no se expresan con funciones elementales</li>
    <li>La constante C es importante en integrales indefinidas</li>
  </ul>
</div>

<?php include __DIR__ . '/footer.php'; ?>
