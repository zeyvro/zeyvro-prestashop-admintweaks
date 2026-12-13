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

require_once __DIR__ . '/classes/ZeyvroModuleTrait.php';
require_once __DIR__ . '/classes/ZeyvroPhoneHome.php';

class Zeyvro_Admintweaks extends Module
{
    use ZeyvroModuleTrait;

    public const ZV_TAB_CLASS = '';
    public const ZV_TAB_NAME = '';
    public const ZV_TAB_ICON = '';
    public const ZV_ADS_VARIANT = 'free';
    public const ZV_LICENSE_TYPE = 'free';
    public const ZV_SCHEMA_TABV = 'A';
    public const ZV_SCHEMA_KEY = 'ZEYVROADMINTWEAKS_TABV';

    public function __construct()
    {
        $this->name = 'zeyvro_admintweaks';
        $this->tab = 'administration';
        $this->version = '1.2.0';
        $this->author = 'Zeyvro';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.2.1'];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Zeyvro Admin Tweaks');
        $this->description = $this->l('Hides noisy backoffice notices (PrestaShop Tips & Updates + psxdesign badge).');
        $this->confirmUninstall = $this->l('Uninstall Zeyvro Admin Tweaks?');

        // §7.1 — Auto-upgrade al subir ZIP por BO
        if (defined('_PS_ADMIN_DIR_') && !defined('ZEYVROADMINTWEAKS_UPGRADING')) {
            $this->runAutoUpgrade();
        }
    }

    public function install(): bool
    {
        // clearAllCaches() eliminado del install (2026-07-02): ejecutarlo
        // síncronamente durante la request HTTP del BO satura el pool FPM
        // (incidente zeyvro_insights, patrón ZeyvroInsightsTrait::installBase()).
        $ok = parent::install()
            && $this->registerHook('actionAdminControllerSetMedia');
        if ($ok) {
            // lista 1 (#670): aviso con dominio y versiones; nunca hace fallar la instalación.
            (new ZeyvroPhoneHome($this, $this->context))->sendInstallNotice('install');
        }

        return $ok;
    }

    public function uninstall(): bool
    {
        return parent::uninstall();
    }

    /**
     * v1.2.0 — pantalla de ajustes: aviso de instalacion de Zeyvro (lista 2, consentimiento) y
     * panel de publicidad dinamica de Zeyvro (modulo gratis). El modulo no tiene mas opciones.
     */
    public function getContent(): string
    {
        $phoneHome = new ZeyvroPhoneHome($this, $this->context);
        $res = $phoneHome->process(true);
        $output = '';
        foreach ($res['confirmations'] as $msg) {
            $output .= $this->displayConfirmation($msg);
        }
        foreach ($res['errors'] as $msg) {
            $output .= $this->displayError($msg);
        }
        $output .= $this->displayConfirmation(
            $this->l('Admin Tweaks works with no configuration: it just hides the noisy backoffice notices.')
        );

        return $output . $phoneHome->render() . $this->renderZeyvroAds();
    }

    public function hookActionAdminControllerSetMedia(array $params = []): void
    {
        $controller = $this->context->controller;
        if (!is_object($controller)) {
            return;
        }
        $controller->addCSS($this->_path . 'views/css/admin-tweaks.css');
        $controller->addJS($this->_path . 'views/js/meta-counter.js');
    }

    // ─── AUTO-UPGRADE §7.1 ───────────────────────────────────────────────────

    private function runAutoUpgrade(): void
    {
        // v1.1.7 — En la gestión de módulos del BO (subir el ZIP, «Actualizar»…) el core ya ejecuta él mismo los
        // upgrade/*.php. Adelantarlos aquí hace que PS 9.1 los vea duplicados (Module::runUpgradeModule) y responda
        // status=false aunque la actualización se haya hecho. En el resto de peticiones del BO sigue igual: PS 9.0.0
        // no aplica los upgrade/*.php al subir el ZIP y es esto lo que lo cubre.
        if (self::isModuleManagerRequest()) {
            return;
        }

        try {
            $installed = (string) Configuration::get('ZEYVROADMINTWEAKS_VERSION');
            if (!$installed || !preg_match('/^\d+\.\d+\.\d+$/', $installed)) {
                $installed = (string) Db::getInstance()->getValue(
                    'SELECT `version` FROM `' . _DB_PREFIX_ . 'module`
                     WHERE `name` = "zeyvro_admintweaks"'
                );
            }
            if (!$installed || !preg_match('/^\d+\.\d+\.\d+$/', $installed)) {
                return;
            }
            $xmlPath = dirname(__FILE__) . '/config.xml';
            if (!file_exists($xmlPath)) {
                return;
            }
            $xml = @simplexml_load_file($xmlPath);
            if (!$xml) {
                return;
            }
            $target = (string) $xml->version;
            if (!preg_match('/^\d+\.\d+\.\d+$/', $target)) {
                return;
            }
            if (version_compare($installed, $target, '>=')) {
                return;
            }
            define('ZEYVROADMINTWEAKS_UPGRADING', true);
            $scripts = glob(dirname(__FILE__) . '/upgrade/upgrade-*.php');
            if ($scripts) {
                usort($scripts, function ($a, $b) {
                    $va = preg_replace('/.*upgrade-(.+)\.php$/', '$1', $a);
                    $vb = preg_replace('/.*upgrade-(.+)\.php$/', '$1', $b);

                    return version_compare($va, $vb);
                });
                foreach ($scripts as $script) {
                    $sv = preg_replace('/.*upgrade-(.+)\.php$/', '$1', $script);
                    if (version_compare($sv, $installed, '>') && version_compare($sv, $target, '<=')) {
                        include_once $script;
                        $fn = 'upgrade_module_' . str_replace('.', '_', $sv);
                        if (function_exists($fn) && !$fn($this)) {
                            PrestaShopLogger::addLog(
                                'zeyvro_admintweaks: upgrade script ' . $sv . ' failed',
                                3, null, 'zeyvroadmintweaks', 0, true
                            );

                            return;
                        }
                    }
                }
            }
            Configuration::updateValue('ZEYVROADMINTWEAKS_VERSION', $target);
            Db::getInstance()->execute(
                'UPDATE `' . _DB_PREFIX_ . 'module` SET `version` = "' . pSQL($target) . '"
                 WHERE `name` = "zeyvro_admintweaks"'
            );
            $this->clearAllCaches();
        } catch (Throwable $t) {
            PrestaShopLogger::addLog(
                'zeyvro_admintweaks auto-upgrade error: ' . $t->getMessage(),
                3, null, 'zeyvroadmintweaks', 0, true
            );
        }
    }

    /**
     * true = la petición actual es la gestión de módulos del BO (rutas Symfony /improve/modules/…:
     * admin_module_import, admin_module_manage_action, admin_module_manage_update_all…), donde
     * ModuleManager ya ejecuta los upgrade/*.php.
     */
    private static function isModuleManagerRequest(): bool
    {
        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';

        return strpos($uri, '/improve/modules/') !== false;
    }
}
