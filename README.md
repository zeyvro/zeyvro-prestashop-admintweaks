# Zeyvro Admin Tweaks - Free module to hide noisy backoffice notices in PrestaShop 8 & 9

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
- **Solapamiento medido con `zeyvro_metacounter`:** los dos cargan un `meta-counter.js` con **los mismos umbrales, 60 y 160** (medido con `grep -on`: lineas 8-9 aqui, 11-12 en metacounter). Con ambos instalados el contador SEO se inyecta dos veces.
- **Pero no son el mismo fichero.** El `diff` completo da **5 tipos de diferencia repartidos en 10 hunks**: cabecera de licencia, idioma de los comentarios (ES aqui, EN alli), prefijo `sb-` frente a `zv-` (`sb` = SensaBien, origen del fichero) y, sobre todo, **el texto que pinta**: aqui `'Te quedan N (objetivo 60)'`, en metacounter `'SEO: 42 / 60'`.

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

### Tablas de base de datos

- No crea tablas **propias**. Buscado en las 4 rutas (`sql/`, fichero principal, `controllers/`, `classes/`) con 8 patrones distintos: 0 tablas del modulo. Las unicas tablas que aparecen son las del nucleo de PrestaShop `access` y `authorization_role`, referenciadas por `classes/ZeyvroModuleTrait.php:208` (`zvCreateTabRoles()`), no por este modulo.

### Compatibilidad, licencia y motor de licencia

| Dato | Valor medido |
|---|---|
| `ps_versions_compliancy` | `'min' => '8.0.0', 'max' => '9.2.0'` |
| Licencia | MIT (`@license https://opensource.org/licenses/MIT`), fichero `LICENSE` presente |
| `ZV_LICENSE_TYPE` | `'free'` |
| `LICENSE_ENABLED` | no declarada |
| Motor de licencia LemonSqueezy | **No** |
| `ZeyvroModuleTrait` | `use ZeyvroModuleTrait` - aporta menu padre Zeyvro, tab hijo, auto-reparacion de tabs y cards promocionales |
| Tab en el menú Zeyvro | No crea tab: `ZV_TAB_CLASS` esta declarada pero **vacia** |
| `ZV_ADS_VARIANT` | `free` |

### Estructura relevante

- `views/css/admin-tweaks.css` (1.594 B) - todas las reglas del modulo
- `views/js/meta-counter.js` (2.881 B) - variante del JS de `zeyvro_metacounter` (2.883 B)
- `upgrade/` - scripts 1.1.0, 1.1.1, 1.1.3, 1.1.5, 1.1.6

### Afirmaciones que el código SÍ respalda

> Lista de contraste para auditar contenido de marketing. Si una afirmación no está aquí, el código no la respalda.

- Oculta el badge rojo del menu Diseno (`.psxdesign-notification`) - selector literal en el CSS.
- Oculta el widget MBO *Tips & Updates* (iframe de `mbo.prestashop.com`).
- Anade un contador SEO en el backoffice - **si, aunque el README anterior decia 'CSS-only'**.
- Los umbrales del contador son **60 para `meta_title` y 160 para `meta_description`** (medido en el JS, lineas 8-9).
- El contador muestra el texto `'Te quedan N (objetivo 60)'`, con prefijo de clase `sb-meta-counter`.
- No crea tablas propias de base de datos (buscado en `sql/`, fichero principal, `controllers/` y `classes/`).
- No lleva motor de licencia: `ZV_LICENSE_TYPE='free'`, sin `LICENSE_ENABLED`, sin llamadas a LemonSqueezy.

### No deducible del código

- Si el solapamiento con `zeyvro_metacounter` es intencionado o un copy-paste heredado de SensaBien (el prefijo `sb-` apunta a lo segundo, pero el codigo no lo dice).
<!-- ZV-FICHA-MEDIDA:FIN -->

## Aviso de instalación / Install notice

**ES.** Al instalar o actualizar el módulo, se envía a zeyvro.com el dominio de la tienda, la versión del módulo y las versiones de PrestaShop y PHP, para saber dónde se usan nuestros módulos y qué versiones mantener. No se envía ningún correo ni dato personal, y no se avisa desde dominios locales o de pruebas. Responsable: Zeyvro (zeyvro.com). Base legal: interés legítimo (RGPD art. 6.1.f). Puedes oponerte escribiendo a admin@zeyvro.com.

**EN.** When the module is installed or updated, it sends to zeyvro.com the shop domain, the module version and the PrestaShop and PHP versions, to know where our modules are used and which versions to support. No email or personal data is sent, and local or test domains are not reported. Controller: Zeyvro (zeyvro.com). Legal basis: legitimate interest (GDPR art. 6.1.f). You can object by writing to admin@zeyvro.com.

<!-- zeyvro-links-2026-12 -->
## Made by Zeyvro

- Module page, screenshots and documentation: [https://zeyvro.com/en/modules/admintweaks/](https://zeyvro.com/en/modules/admintweaks/) · Español: [https://zeyvro.com/modulos/admintweaks/](https://zeyvro.com/modulos/admintweaks/)
- PrestaShop fixes, audits and paid modules (SEO Redirect 301, Merchandiser, Smart Search): [zeyvro.com](https://zeyvro.com/)
- Who builds and supports this module: [Alex, Zeyvro](https://zeyvro.com/en/about-alex/) · Support: hola@zeyvro.com
