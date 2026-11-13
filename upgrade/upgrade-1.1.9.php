<?php
/**
 * Upgrade 1.1.9: la compatibilidad declarada pasa de 9.99.99 a 9.2.0, la versión más alta probada.
 *
 * @author    Zeyvro <hello@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/AFL-3.0 AFL-3.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Upgrade to version 1.1.9
 * Summary: no schema or configuration changes (declared compatibility only). Idempotent.
 */
function upgrade_module_1_1_9(Module $module): bool
{
    return true;
}
