<?php
/** @var modX $modx */
/** @var array $scriptProperties */
/** @var msSchemaTools $msSchemaTools */

$msSchemaTools = $modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/', $scriptProperties);
if (!$msSchemaTools) {
    return 'Could not load msSchemaTools class!';
}

$msop_corePath = $modx->getOption('msoptionsprice_core_path', null, $modx->getOption('core_path', null, MODX_CORE_PATH) . 'components/msoptionsprice/');

$msoptionsprice = $modx->getService('msoptionsprice', 'msoptionsprice', $msop_corePath . 'model/msoptionsprice/',
    array('core_path' => $msop_corePath));

if (!$msoptionsprice) {
    return 'Could not load msoptionsprice class!';
}

$ids = $modx->getOption('ids', $scriptProperties, '', true);
$addIds = $modx->getOption('addIds', $scriptProperties, '', true);
$thousandsSep = $modx->getOption('thousandsSep', $scriptProperties, '', true);
$addDecimals = $modx->getOption('addDecimals', $scriptProperties, false, true);
$decimalsSep = $modx->getOption('decimalsSep', $scriptProperties, '.', true);

$addDecimals = ($addDecimals == true) ? 2 : 0;

if (empty($ids)) {
    if (!$msSchemaTools->checkProduct($modx->resource->id)) {
        return;
    }
    $ids = [$modx->resource->id];
} else {
    $ids = explode(',', $ids);
    $ids = array_map('trim', $ids);
    $ids = array_map('strtolower', $ids);
}

foreach ($ids as $id) {
    if (!$msSchemaTools->checkProduct($id)) {
        continue;
    }

    $modifications = $modx->getCollection('msopModification', array('rid' => $id));
    foreach ($modifications as $mod) {
        $price[] = $mod->price;
    }

    if ($price) {
    $min = number_format(min($price), $addDecimals, $decimalsSep, $thousandsSep);
    $max = number_format(max($price), $addDecimals, $decimalsSep, $thousandsSep);

    $addIds_res = ($addIds) ? "_$id" : '';

    $modx->setPlaceholders(array(
        'min_price' . $addIds_res => $min,
        'max_price' . $addIds_res => $max,
    ));
    }
}