<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Zeyvro_Admintweaks extends Module
{
    public function __construct()
    {
        $this->name = 'zeyvro_admintweaks';
        $this->tab = 'administration';
        $this->version = '1.1.2';
        $this->author = 'Zeyvro';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '8.99.99'];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Zeyvro Admin Tweaks');
        $this->description = $this->l('Hides noisy backoffice notices (PrestaShop Tips & Updates + psxdesign badge).');
        $this->confirmUninstall = $this->l('Uninstall Zeyvro Admin Tweaks?');
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('actionAdminControllerSetMedia');
    }

    public function uninstall()
    {
        return parent::uninstall();
    }

    public function hookActionAdminControllerSetMedia($params)
    {
        $controller = $this->context->controller;
        if (!is_object($controller)) {
            return;
        }
        $controller->addCSS($this->_path . 'views/css/admin-tweaks.css');
        $controller->addJS($this->_path . 'views/js/meta-counter.js');
    }
}
