# zeyvro_admintweaks

Módulo PrestaShop 8 de uso interno Zeyvro. Tweaks visuales en backoffice (CSS-only):

1. Oculta el badge rojo "1" del menú lateral "Diseño" (`.psxdesign-notification`).
2. Oculta el widget azul "Inicie sesión para recibir notificaciones del módulo" (iframe `mbo.prestashop.com/#/dashboard/tips-and-updates`).

## Instalación
BO → Módulos → Subir un módulo → arrastrar el zip → Instalar.

## Desinstalación
BO → Módulos → buscar "Zeyvro — Admin Tweaks" → Desinstalar. Sin tablas, sin huérfanos.

## Compatibilidad
PrestaShop 8.0 – 8.x.

## Uso interno
No pensado para distribución pública.

---

<!-- ZV-FICHA-MEDIDA:INI -->
## Ficha técnica — ✅ MEDIDA DEL CÓDIGO 2026-09-03

> Todo lo de esta sección sale de leer el código de la versión **1.1.6** en disco.
> Fichero principal: `zeyvro_admintweaks.php`.

### Qué hace (respaldado por el código)

- En cada carga del backoffice (`hookActionAdminControllerSetMedia`) inyecta **un CSS y un JS**: `addCSS('views/css/admin-tweaks.css')` y `addJS('views/js/meta-counter.js')` (lineas 69-70).
- El CSS oculta con `display:none !important`: el badge `.psxdesign-notification`, los iframes de `mbo.prestashop.com` (*tips-and-updates* y *dashboard*), y cualquier elemento cuyo `id` o `class` contenga `tipsandupdates` o `tips-and-updates`.
- El CSS tambien oculta el contador nativo de PrestaShop (`.js-text-with-length-counter .input-group-append`) y estiliza `.sb-meta-counter` en tres estados: `--ok` (#5cb85c), `--warn` (#e67e22), `--over` (#d9534f).
- **Solapamiento medido:** al cargar `meta-counter.js` y estilizar `.sb-meta-counter`, este modulo **duplica la funcion de `zeyvro_metacounter`**. Con los dos instalados, el contador SEO se inyecta dos veces.

### Hooks

| Hook registrado | Método que lo implementa |
|---|---|
| `actionAdminControllerSetMedia` | `hookActionAdminControllerSetMedia() (linea 63)` |

### Ajustes de configuración (nombre exacto de la clave)

| Clave `Configuration::` | Para qué |
|---|---|
| `ZEYVROADMINTWEAKS_VERSION` | version instalada; la lee `runAutoUpgrade()` para decidir si aplica los scripts de `upgrade/` |
| `ZEYVRO_PROMO_FEED_CACHE` | cache del feed de cards promocionales Zeyvro (la pone el trait compartido) |
| `ZEYVRO_PROMO_FEED_TS` | timestamp de ese cache (trait compartido) |

### Compatibilidad, licencia y motor de licencia

| Dato | Valor medido |
|---|---|
| `ps_versions_compliancy` | `'min' => '8.0.0', 'max' => '9.99.99'` |
| Licencia | MIT (`@license https://opensource.org/licenses/MIT`), fichero `LICENSE` presente |
| `ZV_LICENSE_TYPE` | `'free'` |
| `LICENSE_ENABLED` | no declarada |
| Motor de licencia LemonSqueezy | **No** |
| `ZeyvroModuleTrait` | `use ZeyvroModuleTrait` - aporta menu padre Zeyvro, tab hijo, auto-reparacion de tabs y cards promocionales |
| Tab en el menú Zeyvro | No crea tab: `ZV_TAB_CLASS` esta declarada pero **vacia** |
| `ZV_ADS_VARIANT` | `free` |

### Estructura relevante

- `views/css/admin-tweaks.css` (1.594 B) - todas las reglas del modulo
- `views/js/meta-counter.js` (2.881 B) - **copia casi identica** del JS de `zeyvro_metacounter` (2.883 B, md5 distinto)
- `upgrade/` - scripts 1.1.0, 1.1.1, 1.1.3, 1.1.5, 1.1.6

### Afirmaciones que el código SÍ respalda

> Lista de contraste para auditar contenido de marketing. Si una afirmación no está aquí, el código no la respalda.

- Oculta el badge rojo del menu Diseno (`.psxdesign-notification`) - selector literal en el CSS.
- Oculta el widget MBO *Tips & Updates* (iframe de `mbo.prestashop.com`).
- Anade un contador SEO en el backoffice - **si, aunque el README anterior decia 'CSS-only'**.
- No crea tablas de base de datos: 0 usos de `_DB_PREFIX_`.
- No lleva motor de licencia: `ZV_LICENSE_TYPE='free'`, sin `LICENSE_ENABLED`, sin llamadas a LemonSqueezy.
- Declara compatibilidad PS 8.0.0 -> 9.99.99 (declaracion, no prueba de ejecucion).

### No deducible del código

- Si los objetivos 60/160 del contador coinciden con los de `zeyvro_metacounter`: habria que diffear los dos JS, que tienen md5 distinto y 2 B de diferencia.
- Si el solapamiento con `zeyvro_metacounter` es intencionado o un copy-paste.
<!-- ZV-FICHA-MEDIDA:FIN -->
