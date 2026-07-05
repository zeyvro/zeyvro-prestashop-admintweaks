<?php
/**
 * Zeyvro PrestaShop Module
 *
 * @author    Zeyvro <admin@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/MIT  MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_1_0($module)
{
    // v1.1.0: añade contadores de caracteres en metas (meta_title / meta_description).
    // Sin cambios de BD ni de hooks. Solo se suma views/js/meta-counter.js
    // y se registra con addJS en hookActionAdminControllerSetMedia.
    return true;
}
