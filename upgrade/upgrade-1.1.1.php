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

function upgrade_module_1_1_1($module)
{
    // v1.1.1: solo CSS — oculta contador nativo PS en .js-text-with-length-counter.
    // Sin cambios de BD, hooks ni assets nuevos.
    return true;
}
