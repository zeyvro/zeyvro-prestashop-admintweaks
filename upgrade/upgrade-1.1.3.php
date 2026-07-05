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

/**
 * v1.1.3 — Retrofit ZeyvroModuleTrait: base común de código. §7.1 auto-upgrade.
 * Sin cambios de BD ni tabs (módulo sin BO controller).
 * Idempotente: re-ejecutar es inocuo.
 */
function upgrade_module_1_1_3($module)
{
    $module->clearAllCaches();

    return true;
}
