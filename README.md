# Formularios de Matemáticas

Sitio web en PHP con formularios y guías rápidas de matemáticas para temas clave: Derivadas, Integrales, Logaritmos, Potencias y Trigonometría. Incluye un módulo de ejercicios aleatorios con solución paso a paso y renderizado de fórmulas con MathJax.

## Características principales

- __Formularios por tema__: páginas dedicadas con fórmulas, propiedades y ejemplos.
- __Ejercicios aleatorios__: generador por tema, subtipo y dificultad con solución explicada.
- __Render de LaTeX__: integración con MathJax para visualización de fórmulas matemáticas.
- __Interactividad__: canvas para visualizar recta tangente en `derivadas.php` y selector de notación Lagrange/Leibniz.
- __Diseño responsivo__: estilos adaptativos y soporte para modo claro/oscuro (según preferencias del sistema).
- __Accesibilidad básica__: navegación semántica y etiquetas ARIA en la interfaz.

## Estructura del proyecto

- `index.php`: página de inicio con tarjetas de navegación a cada tema.
- `header.php`: cabecera común, estilos base, menú y metadatos.
- `footer.php`: pie de página, carga de Polyfill y MathJax, y script de transformación de notación para Derivadas.
- `derivadas.php`: formulario extenso de reglas de derivación, con canvas interactivo y selector Lagrange/Leibniz.
- `integrales.php`: formulario de integrales (indefinidas, definidas, sustitución, por partes, etc.).
- `logaritmos.php`: propiedades, cambio de base y ecuaciones logarítmicas.
- `potencias.php`: propiedades de potencias y casos comunes (negativos, fraccionarios, científica, etc.).
- `trigonometria.php`: razones trigonométricas e identidades notables.
- `ejercicios.php`: generador de ejercicios aleatorios por tema, con solución paso a paso.

## Requisitos

- PHP 8.0 o superior.
- Conexión a internet para cargar CDN de MathJax y Polyfill (ver `footer.php`).

## Cómo ejecutar localmente

1. Clona o descarga este repositorio.
2. Inicia un servidor embebido de PHP en la carpeta raíz del proyecto:

```bash
php -S localhost:8000
```

3. Abre en tu navegador: `http://localhost:8000/index.php`

Nota: Si utilizas otro puerto o un servidor diferente (Apache/Nginx), asegúrate de servir la raíz del proyecto y permitir la ejecución de archivos `.php`.

## Sitio de prueba

Puedes visitar la versión desplegada de este sitio en:

- https://mate.ferruzca.com/

Si detectas diferencias con respecto al código de este repositorio, por favor abre un issue.

## Tecnologías y dependencias

- PHP + HTML + CSS + JavaScript (sin frameworks de servidor).
- [MathJax 3](https://www.mathjax.org/) vía CDN para fórmulas LaTeX.
- [polyfill.io](https://polyfill.io) para compatibilidad de ES6 en navegadores antiguos.

## Convenciones de código y estilo

- Las páginas comparten cabecera y pie mediante `include` de `header.php` y `footer.php`.
- Variables de página: `\$title`, `\$section`, `\$color` controlan el título, el estado activo del menú y el color de acento.
- CSS base definido en `header.php` usando variables CSS y preferencias del sistema.

## Contribuir

Las contribuciones son bienvenidas:

1. Abre un issue describiendo la mejora o el bug.
2. Crea un fork y una rama con tu cambio.
3. Envía un Pull Request con una descripción clara y capturas si aplica.

Sugerencias de mejora:

- Añadir más ejercicios y soluciones detalladas en `ejercicios.php`.
- Extender los formularios con más ejemplos y demostraciones.
- Internacionalización (i18n) y pruebas automatizadas.

## Autor y créditos

Desarrollado por [Jesús Ferruzca](https://ferruzca.com). Diseño y scripts de interfaz creados a medida. Las fórmulas se renderizan con MathJax.

## Licencia

Si este repositorio incluye un archivo `LICENSE`, se aplica esa licencia. En caso contrario, todos los derechos están reservados por su autor.
