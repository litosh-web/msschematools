<?php
/** @var xPDOTransport $transport */
/** @var array $options */
/** @var modX $modx */
if ($transport->xpdo) {
    $modx =& $transport->xpdo;

    $dev = MODX_BASE_PATH . 'Extras/msSchemaTools/';
    /** @var xPDOCacheManager $cache */
    $cache = $modx->getCacheManager();
    if (file_exists($dev) && $cache) {
        if (!is_link($dev . 'assets/components/msschematools')) {
            $cache->deleteTree(
                $dev . 'assets/components/msschematools/',
                ['deleteTop' => true, 'skipDirs' => false, 'extensions' => []]
            );
            symlink(MODX_ASSETS_PATH . 'components/msschematools/', $dev . 'assets/components/msschematools');
        }
        if (!is_link($dev . 'core/components/msschematools')) {
            $cache->deleteTree(
                $dev . 'core/components/msschematools/',
                ['deleteTop' => true, 'skipDirs' => false, 'extensions' => []]
            );
            symlink(MODX_CORE_PATH . 'components/msschematools/', $dev . 'core/components/msschematools');
        }
    }
}

return true;