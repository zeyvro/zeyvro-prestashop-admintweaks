# Changelog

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
