<?php


class msSchemaToolsIndexManagerController extends modExtraManagerController
{
    public $msst;
    public $version = "1.0.6";

    public function initialize()
    {
        $version = $this->modx->getVersionData();

        $corePath = $this->modx->getOption('msst_core_path', null, $this->modx->getOption('core_path') . 'components/msschematools/');
        require_once $corePath . 'model/msst.class.php';

        $this->msst = new msst($this->modx);
    }

    public function getLanguageTopics()
    {
        return ['msschematools:default'];
    }

    public function checkPermissions()
    {
        return true;
    }

    public function loadCustomCssJs()
    {
        //CSS
        $this->addCss($this->msst->config['cssUrl'] . 'mgr/main.css');
        $this->addCss(MODX_ASSETS_URL . 'components/msschematools/css/mgr/bootstrap.buttons.min.css');

        //JS
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/index.js');

        //Default
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/default/grid.js');
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/default/window.js');

        //Utils
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/misc/utils.js');
    }
}

return 'msSchemaToolsIndexManagerController';