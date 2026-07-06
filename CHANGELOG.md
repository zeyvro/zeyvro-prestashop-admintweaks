# Changelog

## 1.1.6 — 2026-07-06

### Cambiado
- `classes/ZeyvroModuleTrait.php`: canon reformateado al estándar oficial PS (llaves, `zvTabIdFromClassName`), sha256 `f51419f3441b7d17e233ba6d8873bfbb32f3a847909d3f748035586077be7d61` (antes `1c0a27c2...`, formato `if/endif`). Validado 9/9 VERDE en el Validator oficial para el módulo hermano `zeyvro_producttabs` (run 3744711).
- `.php-cs-fixer.dist.php`: config simplificada a la clase oficial `PrestaShop\CodingStandards\CsFixer\Config` con un único override (`blank_line_after_opening_tag => false`); ya no excluye el trait del Finder (el canon nuevo ya está en formato oficial, cs-fixer no lo re-modifica).
- Sin cambios de comportamiento ni de base de datos. Pendiente de que el Validator oficial confirme 9/9 antes de publicar esta versión.

### Fixed
- **Requirements (hallazgo Validator oficial, run 3744718, 8/9):** `$this->displayName` en `zeyvro_admintweaks.php` no coincidía con `<displayName>` de `config.xml`/`config_es.xml` ("Zeyvro Admin Tweaks" vs "Zeyvro — Admin Tweaks"). Unificado quitando el em-dash de `config.xml`/`config_es.xml` → "Zeyvro Admin Tweaks" en los 3 sitios (evita tocar el string fuente de `$this->l()` y romper la clave i18n existente). Sin bump de versión (misma iteración 1.1.6).

## 1.1.5 — 2026-07-04

### Cambiado
- **Tanda Trait Fase B4 — canon FULL unificado:** `classes/ZeyvroModuleTrait.php` reemplazado por copia VERBATIM del canon `_shared/ZeyvroModuleTrait.php` (sha256 `1c0a27c234f7e82f012f83fc8a98d62f0189626e17df87c181ee35ba12a59119`), pasando de MEDIA (banner estático sin i18n) a FULL (feed remoto + caché 12h + i18n). Sin cambio de comportamiento en `installBase()`/`uninstallBase()`/`ensureTabs()` (módulo sin BO controller, `ZV_TAB_CLASS=''`).
- `translations/es.php`: añadidas las 2 claves del banner genérico heredado del canon.

## 1.1.4 — 2026-07-04
- fix: Compat PS9: ps_versions_compliancy max 9.99.99 (antes 8.99.99, no cubría 9.x).
- fix: declarada ZV_LICENSE_TYPE = 'free' (faltaba; bloqueaba build-module-zip.py estándar, fail-closed §trampas).
- fix: primer paso por la puerta verify-module-build.py (nunca corrida antes en este módulo) — 7 hallazgos corregidos:
  - index.php y .htaccess en la raíz del módulo (faltaban).
  - Cabecera @license MIT en classes/index.php, views/css/admin-tweaks.css y views/js/meta-counter.js.
  - config.xml <description> sincronizada con $this->description (drift ES vs EN).
  - classes/ZeyvroModuleTrait.php: ->active asignado como bool true (antes int 1) en los 3 Tab.
  - classes/ZeyvroModuleTrait.php: clearAllCaches() ya no llama opcache_reset()/generateIndex() — bloqueaban el pool FPM en request HTTP (mismo patrón que el incidente de zeyvro_insights 2026-07-02); install() ya no llama clearAllCaches() síncronamente.
  - translations/es.php añadido (ausente; paridad md5 de las 3 cadenas l()).

## 1.1.3 — 2026-06-15

### Añadido
- **Retrofit ZeyvroModuleTrait (Fase 2):** `use ZeyvroModuleTrait` con 6 constantes (`ZV_TAB_CLASS=''` — sin tab, `ZV_ADS_VARIANT='free'`, `ZV_SCHEMA_KEY='ZEYVROADMINTWEAKS_TABV'`).
- `classes/ZeyvroModuleTrait.php`: base común verbatim de `_shared/`. Guard `trait_exists`.
- **§7.1 Auto-upgrade:** `runAutoUpgrade()` en `__construct()` — detecta versión instalada, ejecuta upgrade scripts intermedios en orden semver, actualiza BD automáticamente.
- `upgrade-1.1.3.php`: `clearAllCaches()`. Idempotente.
- `install()` y `uninstall()` con return type `: bool` explícito.
- `hookActionAdminControllerSetMedia` con type hints `: void` — la clase mantiene prioridad sobre el trait (PHP: class wins) e inyecta CSS/JS admin.

### Cambiado
- `clearAllCaches()` delegado al trait (OPcache + Smarty + CCC + autoload). Disponible en `install()` y upgrade scripts.

## 1.1.2 — 2026-06-12
- fix: class naming PS8 coreLoadModule — el módulo no instalaba en PS8 (exit 255, `get_parent_class(): bool` en `ModuleRepository.php:252`). Clase principal renombrada `ZeyvroAdmintweaks` → `Zeyvro_Admintweaks`: PS8 hace `class_exists()` con el nombre literal del módulo, y al llevar el name underscore la clase debe llevarlo también (patrón oficial `Ps_Emailsubscription`).

## 1.1.1 — 2026-05-04
- Oculta contador nativo de PrestaShop en campos meta del form V2 de productos (`.js-text-with-length-counter .input-group-append`). Su límite era el `maxlength` de BD (128/512), no el SEO (60/160). Eliminado para no duplicar y evitar confusión.
- Sin cambios en JS ni en PHP de lógica.

## 1.1.0 — 2026-05-04
- Añadido: contador de caracteres en `meta_title` (60) y `meta_description` (160).
- Verde si quedan >10, naranja si quedan ≤10, rojo y negativo si se pasa.
- Aplica en cualquier formulario BO con campos meta (Productos V2 Symfony, Categorías, Fabricantes, Proveedores, CMS).
- Sin cambios en los hides v1.0.0.

## 1.0.0 — 2026-05-04
- Hook `actionAdminControllerSetMedia` para inyectar CSS solo en BO.
- Oculta `.psxdesign-notification` (badge rojo "1" del menú Diseño).
- Oculta iframe `mbo.prestashop.com/#/dashboard/tips-and-updates` (widget azul "Inicie sesión...") y contenedores con id/clase `tipsandupdates`/`tips-and-updates`.
