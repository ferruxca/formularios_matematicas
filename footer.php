      </div>
    </main>
    <footer class="site">
      <div class="wrap row">
        <div class="pill">Formularios de Matemáticas | by <a href="https://ferruzca.com">Jesús Ferruzca</a></div>
        <div class="pill">Sección activa: <?= htmlspecialchars($section) ?></div>
      </div>
    </footer>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <?php if (isset($section) && $section === 'derivadas'): ?>
    <script>
      // Notation transformer for Derivadas only
      (function(){
        const STORAGE_KEY = 'notation_pref_derivadas';
        function getPref(){ try { return localStorage.getItem(STORAGE_KEY) || 'lagrange'; } catch(e){ return 'lagrange'; } }
        function setPref(v){ try { localStorage.setItem(STORAGE_KEY, v); } catch(e){} }
        function transformMath(html, mapper){
          // Find inline math segments: \( ... \) non-greedily across lines
          return html.replace(/\\\(([\s\S]*?)\\\)/g, function(_, tex){
            const mapped = mapper(tex);
            return `\\(${mapped}\\)`;
          });
        }
        function toLagrange(html){
          return transformMath(html, function(tex){
            // dy/dx -> f'(x), d^n y/dx^n -> f^{(n)}(x)
            tex = tex.replace(/\\frac\{dy\}\{dx\}/g, "f'(x)");
            tex = tex.replace(/\\frac\{d\^\{(\d+)\}\s*y\}\{dx\^\{\1\}\}/g, "f^{($1)}(x)");
            // Generic single-letter function y = y(x) style: d g / dx -> g'(x), d^n g / dx^n -> g^{(n)}(x)
            tex = tex.replace(/\\frac\{d([a-zA-Z])\}\{dx\}/g, "$1'(x)");
            tex = tex.replace(/\\frac\{d\^\{(\d+)\}\s*([a-zA-Z])\}\{dx\^\{\1\}\}/g, "$2^{($1)}(x)");
            // Compact forms d^2y/dx^2 already covered; also support spacing variations
            return tex;
          });
        }
        function toLeibniz(html){
          return transformMath(html, function(tex){
            // f'(x) -> dy/dx, f''(x) -> d^2y/dx^2, f^{(n)}(x) -> d^n y/dx^n
            tex = tex.replace(/f\'\(x\)/g, "\\frac{dy}{dx}");
            tex = tex.replace(/f''\(x\)/g, "\\frac{d^2 y}{dx^2}");
            tex = tex.replace(/f\^\{\((\d+)\)\}\(x\)/g, "\\frac{d^{$1} y}{dx^{$1}}");
            // Generic single-letter: g'(x) -> dg/dx, g''(x) -> d^2 g/dx^2, g^{(n)}(x) -> d^n g/dx^n
            tex = tex.replace(/([a-zA-Z])\'\(x\)/g, "\\frac{d$1}{dx}");
            tex = tex.replace(/([a-zA-Z])''\(x\)/g, "\\frac{d^2 $1}{dx^2}");
            tex = tex.replace(/([a-zA-Z])\^\{\((\d+)\)\}\(x\)/g, "\\frac{d^{$2} $1}{dx^{$2}}");
            return tex;
          });
        }
        async function typeset(target){ if(window.MathJax && MathJax.typesetPromise){ try { await MathJax.typesetPromise([target]); } catch(e){} } }
        function getTargets(){
          const container = document.getElementById('doc-derivadas-content') || document.querySelector('main.page .wrap');
          if(!container) return { container: null, targets: [] };
          const selectors = ['.formula', '.example', '.note', '.toc', 'table', 'h2', 'h3', 'p', 'li'];
          const targets = container.querySelectorAll(selectors.join(','));
          return { container, targets };
        }
        function apply(mode){
          const { container, targets } = getTargets();
          if(!container) return;
          const mapper = (mode === 'lagrange') ? toLagrange : toLeibniz;
          targets.forEach(el => {
            if(!el.dataset.origHtml){ el.dataset.origHtml = el.innerHTML; }
            const orig = el.dataset.origHtml;
            el.innerHTML = mapper(orig);
          });
          typeset(container);
        }
        // Expose global function for on-demand updates from Derivadas page
        window.applyDerivadasNotation = function(mode){ setPref(mode); apply(mode); };
        window.addEventListener('DOMContentLoaded', ()=> apply(getPref()));
        setTimeout(()=> apply(getPref()), 200);
      })();
    </script>
    <?php endif; ?>
  </body>
</html>
