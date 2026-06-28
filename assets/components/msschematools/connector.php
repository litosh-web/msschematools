<?php
if (file_exists(dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php')) {
    /** @noinspection PhpIncludeInspection */
    require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php';
} else {
    require_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/config.core.php';
}
/** @noinspection PhpIncludeInspection */
require_once MODX_CORE_PATH . 'config/' . MODX_CONFIG_KEY . '.inc.php';
/** @noinspection PhpIncludeInspection */
require_once MODX_CONNECTORS_PATH . 'index.php';
/** @var msSchemaTools $msSchemaTools */
$msSchemaTools = $modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/');
$modx->lexicon->load('msschematools:default');

// handle request
$corePath = $modx->getOption('msst_core_path', null, $modx->getOption('core_path') . 'components/msschematools/');
$path = $modx->getOption('processorsPath', $msSchemaTools->config, $corePath . 'processors/');
$modx->getRequest();

/** @var modConnectorRequest $request */
$request = $modx->request;
$request->handleRequest([
    'processors_path' => $path,
    'location' => '',
]);