<?php
require_once $modx->getOption('msst_core_path', null, $modx->getOption('core_path') . 'components/msschematools/') . 'model/msst.class.php';
$msst = new msst($modx, $scriptProperties);
if (!is_object($msst) || !($msst instanceof msst)) return '';

$controller = $msst->loadController('msGetSchema');

$output = $controller->run($scriptProperties);
return $output;