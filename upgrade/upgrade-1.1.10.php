<?php
/**
 * Upgrade 1.1.10: la compatibilidad declarada pasa de 9.2.0 a 9.2.1.
 *
 * @author    Zeyvro <hello@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/AFL-3.0 AFL-3.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * v1.1.10 — Compatibilidad con PrestaShop 9.2.1: `ps_versions_compliancy` sube su máximo de 9.2.0 a 9.2.1.
 * Aquí no hay nada que migrar: ni base de datos, ni hooks, ni configuración.
 *
 * Idempotente: re-ejecutarlo es inocuo.
 */
function upgrade_module_1_1_10($module)
{
    return true;
}
