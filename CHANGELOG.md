# Changelog

## 1.2.0 - 2026-12-12

### Corregido (ES)
- Publicidad dinamica de Zeyvro en la pantalla del modulo (modulo gratis): panel con feed remoto de zeyvro.com y banner generico de reserva.
- `upgrade/upgrade-1.2.0.php` invalida en OPcache solo los .php del módulo; no migra nada.

### Fixed (EN)
- Zeyvro dynamic advertising on the module screen (free module): panel with the zeyvro.com remote feed and a generic fallback banner.
- `upgrade/upgrade-1.2.0.php` invalidates in OPcache only the module's .php files; it migrates nothing.

## 1.1.11 — 2026-12-12

### Cambiado (ES)
- **Aviso de instalación con el dominio.** Al instalar o actualizar, el módulo avisa a zeyvro.com con el dominio de la tienda, la versión del módulo y las de PrestaShop y PHP. Sin correo ni nombre de tienda. Se explica en el README.
- `upgrade/upgrade-1.1.11.php` solo manda el aviso; no migra nada.

### Changed (EN)
- **Install notice with the domain.** On install or update, the module tells zeyvro.com the shop domain, the module version and the PrestaShop and PHP versions. No email or shop name. Explained in the README.
- `upgrade/upgrade-1.1.11.php` only sends the notice; it migrates nothing.

## 1.1.10 - 2026-12-11

### Cambiado (ES)
- **Compatible con PrestaShop 9.2.1.** `ps_versions_compliancy` sube su máximo de 9.2.0 a 9.2.1 (en el PHP del módulo y en `config.xml`), para que PrestaShop 9.2.1 lo acepte. Probado en PrestaShop 9.2.1 con PHP 8.4.
- La función del módulo no cambia. `upgrade/upgrade-1.1.10.php` no migra nada.

### Changed (EN)
- **Compatible with PrestaShop 9.2.1.** `ps_versions_compliancy` raises its maximum from 9.2.0 to 9.2.1 (in the module PHP and in `config.xml`), so PrestaShop 9.2.1 accepts it. Tested on PrestaShop 9.2.1 with PHP 8.4.
- The module's behaviour does not change. `upgrade/upgrade-1.1.10.php` migrates nothing.

## 1.1.9 - 2026-11-13

### Cambiado (ES)
- Compatibilidad declarada (`ps_versions_compliancy`): máximo `9.2.0`, la versión más alta de PrestaShop que Zeyvro prueba, en lugar de `9.99.99`. El mínimo sigue en `8.0.0`.
- Sin cambios de comportamiento ni de base de datos. `upgrade/upgrade-1.1.9.php` no cambia esquema ni configuración.

### Changed (EN)
- Declared compatibility (`ps_versions_compliancy`): maximum `9.2.0`, the highest PrestaShop version Zeyvro tests, instead of `9.99.99`. The minimum stays at `8.0.0`.
- No behaviour or database changes. `upgrade/upgrade-1.1.9.php` changes no schema or configuration.

## 1.1.8 - 2026-11-03

### Corregido (ES)
- `PrestaShopLogger::addLog()` usa un tipo de objeto solo con letras: PS 8.0.x rechazaba el guion bajo y el registro fallaba.
- Upgrade 1.1.8 sin cambios de esquema ni de configuración.

## 1.1.7 — 2026-09-12

### Corregido (ES)
- **Aviso falso al actualizar desde el BO en PrestaShop 9.1.** Al subir el ZIP de una versión nueva, PS 9.1 puede responder «No se han hecho actualizaciones… El módulo zeyvro_admintweaks no se puede actualizar ahora mismo» aunque la actualización sí se haya hecho (base de datos y código en la versión nueva). Causa: el auto-upgrade del módulo (`runAutoUpgrade()`, en el constructor) ejecutaba los `upgrade/*.php` dentro de la misma petición en la que PS 9.1 los vuelve a ejecutar; el core los ve ya cargados, los marca como duplicados (`classes/module/Module.php`, `runUpgradeModule()`) y devuelve error.
- `runAutoUpgrade()` ya no hace nada en las peticiones de gestión de módulos del BO (rutas `/improve/modules/…`: subir el ZIP, «Actualizar»), donde PrestaShop ejecuta él mismo los scripts. En el resto de páginas del BO sigue funcionando igual: PS 9.0.0 no aplica los scripts al subir el ZIP y es el auto-upgrade el que lo cubre.
- `upgrade/upgrade-1.1.7.php`: sin cambios de esquema. Invalida en OPcache solo los ficheros `.php` del módulo (nunca la caché de toda la tienda) y limpia la caché del módulo. Idempotente.
- **Al actualizar a esta versión desde una anterior**, PrestaShop 9.1 todavía puede mostrar ese aviso: en esa subida el servidor ejecuta aún el código de la versión que tenías instalada. **La actualización se ha realizado.** Desde la 1.1.7, las siguientes actualizaciones ya no lo muestran.

### Fixed (EN)
- **False warning when upgrading from the Back Office on PrestaShop 9.1.** When uploading the ZIP of a new version, PS 9.1 may answer "No update has been applied… Module zeyvro_admintweaks cannot be updated this time" even though the upgrade has been applied (database and code on the new version). Cause: the module's auto-upgrade (`runAutoUpgrade()`, in the constructor) ran the `upgrade/*.php` scripts inside the same request in which PS 9.1 runs them again; the core finds them already loaded, flags them as duplicates (`classes/module/Module.php`, `runUpgradeModule()`) and returns an error.
- `runAutoUpgrade()` now does nothing on Back Office module-management requests (`/improve/modules/…` routes: ZIP upload, "Upgrade"), where PrestaShop runs the scripts itself. It keeps working on every other Back Office page: PS 9.0.0 does not apply the scripts when the ZIP is uploaded and the auto-upgrade covers that.
- `upgrade/upgrade-1.1.7.php`: no schema change. It invalidates only the module's own `.php` files in OPcache (never the whole shop's cache) and clears the module cache. Idempotent.
- **When upgrading to this version from an older one**, PrestaShop 9.1 may still show that warning: during that upload the server still runs the code of the version you had installed. **The upgrade has been applied.** From 1.1.7 on, later upgrades no longer show it.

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
