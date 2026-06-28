<?php
/** @var modX $modx */
/** @var array $scriptProperties */
/** @var msSchemaTools $msSchemaTools */

$msSchemaTools = $modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/', $scriptProperties);
if (!$msSchemaTools) {
    return 'Could not load msSchemaTools class!';
}

$ids = $modx->getOption('ids', $scriptProperties, '', true);
$addIds = $modx->getOption('addIds', $scriptProperties, '', true);
$thousandsSep = $modx->getOption('thousandsSep', $scriptProperties, '', true);
$addDecimals = $modx->getOption('addDecimals', $scriptProperties, false, true);
$decimalsSep = $modx->getOption('decimalsSep', $scriptProperties, '.', true);

$addDecimals = ($addDecimals == true) ? 2 : 0;

if (empty($ids)) {
    if (!$msSchemaTools->checkCategory($modx->resource->id)) {
        return;
    }
    $ids = [$modx->resource->id];
} else {
    $ids = explode(',', $ids);
    $ids = array_map('trim', $ids);
    $ids = array_map('strtolower', $ids);
}

foreach ($ids as $id) {
    if (!$msSchemaTools->checkCategory($id)) {
        continue;
    }

    $pids = array_merge(array($id), $modx->getChildIds($id));
    $arr = array();
    $q = $modx->newQuery('msProduct');
    $q->leftJoin('msProductData', 'Data');
    $q->where(array('class_key' => 'msProduct', 'parent:IN' => $pids, 'published' => 1, 'deleted' => 0));
    $q->select($modx->getSelectColumns('msProductData', 'Data', '', array('id', 'price')));
    if ($q->prepare() && $q->stmt->execute()) {
        $arr = $q->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    $q = $modx->newQuery('msProduct');
    $q->leftJoin('msCategoryMember', 'Member', '`Member`.`product_id` = `msProduct`.`id`');
    $q->leftJoin('msProductData', 'Data');
    $q->where(array('class_key' => 'msProduct', 'Member.category_id:IN' => $pids, 'published' => 1, 'deleted' => 0));
    $q->select($modx->getSelectColumns('msProductData', 'Data', '', array('id', 'price')));
    if ($q->prepare() && $q->stmt->execute()) {
        $arr2 = $q->stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($arr2)) {
            $arr = array_unique(array_merge($arr, $arr2), SORT_REGULAR);
        }
    }

    if ($arr) {
        $arr = array_column($arr, 'price');
        $arr = array_map(function ($num) {
            return number_format($num, 0, '', '');
        },
            $arr);
        $arr = array_diff($arr, [null, 0]);

        $min = number_format(min($arr), $addDecimals, $decimalsSep, $thousandsSep);
        $max = number_format(max($arr), $addDecimals, $decimalsSep, $thousandsSep);

        $addIds_res = ($addIds) ? "_$id" : '';

        $modx->setPlaceholders(array(
            'min_price' . $addIds_res => $min,
            'max_price' . $addIds_res => $max,
        ));
    }
}