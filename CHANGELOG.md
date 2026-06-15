# Changelog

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
