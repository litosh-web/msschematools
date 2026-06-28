<?php

class msst
{
    /** @var modX $modx */
    public $modx;
    public $controller;


    /**
     * @param modX $modx
     * @param array $config
     */
    function __construct(modX &$modx, array $config = [])
    {
        $this->modx =& $modx;
        $corePath = $this->modx->getOption('msst_core_path', $config, $this->modx->getOption('core_path') . 'components/msschematools/');
        $assetsUrl = $this->modx->getOption('msst_assets_url', $config, $this->modx->getOption('assets_url') . 'components/msschematools/');
        $connectorUrl = $assetsUrl . 'connector.php';

        $this->config = array_merge([
            'assetsUrl' => $assetsUrl,
            'actionUrl' => $assetsUrl . 'action.php',
            'cssUrl' => $assetsUrl . 'css/',
            'jsUrl' => $assetsUrl . 'js/',
            'imagesUrl' => $assetsUrl . 'images/',
            'connectorUrl' => $connectorUrl,

            'controllersPath' => $corePath . 'controllers/',
            'corePath' => $corePath,
            'modelPath' => $corePath . 'model/',
            'chunksPath' => $corePath . 'elements/chunks/',
            'templatesPath' => $corePath . 'elements/templates/',
            'chunkSuffix' => '.chunk.tpl',
            'snippetsPath' => $corePath . 'elements/snippets/',
            'processorsPath' => $corePath . 'processors/'
        ], $config);

        $this->modx->addPackage('msschematools', $this->config['modelPath']);
        $this->modx->lexicon->load('msschematools:default');
    }

    public function loadController($controller)
    {
        $classPath = $this->config['controllersPath'] . 'web/' . $controller . '.php';
        $className = $controller . 'MsstController';

        if (file_exists($classPath)) {
            if (!class_exists($className)) {
                $className = require_once $classPath;
            }
            if (class_exists($className)) {
                $this->controller = new $className($this, $this->config);
            } else {
                $this->modx->log(modX::LOG_LEVEL_ERROR, '[msSchemaTools] Could not load controller: ' . $className . ' at ' . $classPath);
            }
        } else {
            $this->modx->log(modX::LOG_LEVEL_ERROR, '[msSchemaTools] Could not load controller file: ' . $classPath);
        }
        return $this->controller;
    }

    public function getData($schema)
    {
        $data = file_get_contents(MODX_ASSETS_PATH . 'components/msschematools/js/mgr/json/ru/schemas.json');
        $data = $this->modx->fromJSON($data);
        $data = $data[$schema];
        //$data = $this->addExtra($data);

        return $data;
    }

    public function checkCategory($id)
    {
        if ($this->modx->getObject('msCategory', $id)) {
            return true;
        } else {
            $this->modx->log(1, $this->modx->lexicon('msst_error_not_a_category') . '. ID: ' . $id);
            return false;
        }
    }

    public function checkProduct($id)
    {
        if ($this->modx->getObject('msProduct', $id)) {
            return true;
        } else {
            $this->modx->log(1, $this->modx->lexicon('msst_error_not_a_product') . '. ID: ' . $id);
            return false;
        }
    }

}