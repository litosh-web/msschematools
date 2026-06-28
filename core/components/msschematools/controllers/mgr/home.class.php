<?php

require_once dirname(__DIR__) . "/../index.class.php";

class msSchemaToolsMgrHomeManagerController extends msSchemaToolsIndexManagerController
{
    /** @var msst $msst */
    public $msst;

    public function initialize()
    {
        $this->mssst = $this->modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/');
        parent::initialize();
    }

    /**
     * @return null|string
     */
    public function getPageTitle()
    {
        return $this->modx->lexicon('msst');
    }


    /**
     * @return void
     */
    public function loadCustomCssJs()
    {
        parent::loadCustomCssJs();

        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/home/main.js');
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/home/panel.home.js');

        //Confs
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/home/confs/grid.js');
        $this->addJavascript($this->msst->config['jsUrl'] . 'mgr/home/confs/window.js');


        $this->addHtml('<script type="text/javascript">
        Msst.config = ' . json_encode($this->msst->config) . ';
        Msst.config.connector_url = "' . $this->msst->config['connectorUrl'] . '";
        Ext.onReady(function() {
            MODx.load({ xtype: "msst-page-home"});
        });
        </script>');
    }


    /**
     * @return string
     */
    public function getTemplateFile()
    {
        $this->content .= '<div id="msst-panel-home-div"></div>';

        return '';
    }
}

return 'msSchemaToolsMgrHomeManagerController';