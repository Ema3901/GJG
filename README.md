# GJG Soluciones Empresariales: Prenómina y Vacantes

Sistema web para el **cálculo automatizado de la prenómina** en **WebAssembly** y la **difusión de vacantes**.
Está hecho con HTML, CSS, JavaScript, PHP y MySQL (XAMPP).

## Instalación

1. Copiar la carpeta `gjg-prenomina` a `C:\xampp\htdocs\`.
2. En XAMPP, iniciar **Apache** y **MySQL**.
3. En http://localhost/phpmyadmin, ir a **Importar**, elegir `database/gjg_prenomina.sql` y presionar **Continuar**.
4. Abrir http://localhost/gjg-prenomina/
   - Acceso administrativo: usuario `admin`, contraseña `admin123`.

## Archivos

| Archivo | Qué hace |
|---|---|
| `app.php` | Conexión a MySQL, funciones, iconos y plantilla (encabezado y pie) |
| `estilos.css` | Diseño (blanco y gris, imágenes grandes) |
| `index.php` | Sitio público: vacantes y formulario de postulación |
| `login.php` / `salir.php` | Inicio y cierre de sesión |
| `panel.php` | Resumen y últimas postulaciones |
| `empleados.php` | Alta, edición y baja de empleados |
| `prenomina.php` | Semanas, captura de incidencias y exportación a Excel |
| `prenomina.js` | Carga el módulo WebAssembly y calcula en el navegador |
| `vacantes.php` | Publicar y ocultar vacantes |
| `assets/wasm/prenomina.wasm` | Módulo de cálculo compilado |
| `wasm-src/assembly/index.ts` | Código fuente del módulo (AssemblyScript) |
| `database/gjg_prenomina.sql` | Base de datos con 6 tablas y datos de ejemplo |

## Reglas de cálculo

- Sueldo = salario diario × días pagados. Cada 3 retardos cuentan como 1 falta.
- Séptimo día = salario × días pagados / 6.
- Horas extra: las primeras 9 se pagan dobles y el resto triples.
- Prima dominical: 25%. Festivo trabajado: doble adicional.
- Bono de puntualidad: 10% si no hay retardos. Bono de asistencia: 10% si no hay faltas.
- Neto = percepciones − deducciones.

## Recompilar el WebAssembly (opcional, requiere Node.js)

```
cd wasm-src
npm install
npm run build
npm test
```

Las imágenes son de StockSnap.io (licencia CC0, de uso libre).
