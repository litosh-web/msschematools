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
    $q->where(array('class_key' => 'msProduct', 'parent:IN' => $pids, 'published' => 1, 'deleted' => 0));
    $q->select('`msProduct`.`id`');
    if ($q->prepare() && $q->stmt->execute()) {
        $arr = $q->stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    $q = $modx->newQuery('msProduct');
    $q->leftJoin('msCategoryMember', 'Member', '`Member`.`product_id` = `msProduct`.`id`');
    $q->where(array('class_key' => 'msProduct', 'Member.category_id:IN' => $pids, 'published' => 1, 'deleted' => 0));
    $q->select('`msProduct`.`id`');
    if ($q->prepare() && $q->stmt->execute()) {
        $arr2 = $q->stmt->fetchAll(PDO::FETCH_COLUMN);
        if (!empty($arr2)) {
            $arr = array_unique(array_merge($arr, $arr2));
        }
    }

    if ($arr) {
        $addIds_res = ($addIds) ? "_$id" : '';

        $number = number_format(count($arr), $addDecimals, $decimalsSep, $thousandsSep);

        $modx->setPlaceholders(array(
            'total_count' . $addIds_res => $number,
        ));
    }
}