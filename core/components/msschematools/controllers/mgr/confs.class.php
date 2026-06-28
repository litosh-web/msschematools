<?php

require_once dirname(__DIR__) . "/../index.class.php";

class msSchemaToolsMgrConfsManagerController extends msSchemaToolsIndexManagerController
{

    public $msst;


    public function initialize()
    {
        $this->msst = $this->modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/');

        $conf = $this->modx->getObject('MsstConfs', $_GET['id']);
        //$schema = $_GET['schema'];

        if (!$conf) {
            $this->failure($this->modx->lexicon('msst_error_conf'));
            return;
        }

//        if (!$schema) {
//            $this->failure("Schema не указан");
//            return;
//        }

        parent::initialize();
    }

    public function getPageTitle()
    {
        return $this->modx->lexicon('msst');
    }


    public function loadCustomCssJs()
    {
        parent::loadCustomCssJs();

        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/misc/combo.js?ver=' . $this->version);

        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/confs/confs.js?ver=' . $this->version);
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/confs/panel.confs.js');

        //Main
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/confs/main/grid.js?ver=' . $this->version);
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/confs/main/window.js?ver=' . $this->version);

        $this->addHtml('<script type="text/javascript">
        Msst.config = ' . json_encode($this->msst->config) . ';
        Msst.config.connector_url = "' . $this->msst->config['connectorUrl'] . '";
        Ext.onReady(function() {
            MODx.load({ xtype: "msst-page-confs"});
        });
        </script>');
    }


    public function getTemplateFile()
    {
        $this->content .= '<div id="msst-panel-confs-div"></div>';

        return '';
    }
}

return 'msSchemaToolsMgrConfsManagerController';