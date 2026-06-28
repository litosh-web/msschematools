<?php

require_once MODX_CORE_PATH . 'model/modx/processors/resource/sort.class.php';

class SortItemMsst extends modResourceSortProcessor
{
    public $nodes = array();
    public $nodesAffected = array();

    public $source;
    public $target;
    public $point;
    public $conf;

    public $autoIsFolder = true;

    public function getLanguageTopics()
    {
        return array('resource', 'context');
    }

    public function process()
    {
        $this->conf = $this->getProperty('conf');

        // Because of BC
        $data = urldecode($this->getProperty('data', ''));
        //$this->modx->log(1, print_r($data, 1));
        if (empty($data)) $this->failure($this->modx->lexicon('invalid_data'));
        $data = $this->modx->fromJSON($data);
        if (empty($data)) $this->failure($this->modx->lexicon('invalid_data'));


        $target = $this->getProperty('target', '');
        $source = $this->getProperty('source', '');
        $point = $this->getProperty('point', '');

        if (empty ($target) && $target != 0) {
            return $this->failure('Target not set');
        }

        if (empty($source)) {
            return $this->failure('Source not set');
        }

        if (empty($point)) {
            return $this->failure('Point not set');
        }


        $this->point = $point;
        $this->parseNodes($source, $target);

        $sorted = $this->sort();
        if ($sorted !== true) return $this->failure($sorted);

        return $this->success();
    }

    public function parseNodes($source, $target)
    {

        $this->source = $this->modx->getObject('MsstItems', $source);
       //$this->modx->log(1, $source);
        if ($target == 0) {
             $target = $this->source->conf;
             $this->target = $this->modx->getObject('MsstConfs', $target);

        }
        else {
             $this->target = $this->modx->getObject('MsstItems', $target);
        }

    }

    public function sortResources()
    {
        $lastRank = $this->target->menuindex;

        if ($this->point == 'above') {
            return $this->moveResourceAbove($lastRank);
        }

        if ($this->point == 'below') {
            return $this->moveResourceBelow($lastRank);
        }

        if ($this->point == 'append') {
            return $this->appendResource();
        }

        return false;
    }

    public function moveAffectedResources($lastRank)
    {
        $c = $this->modx->newQuery('MsstItems');
        $c->where(array(
            'id:NOT IN' => array($this->source->id, $this->target->id),
            'menuindex:>=' => $lastRank,
            'parent' => $this->target->parent,
        ));
        $c->sortby('menuindex', 'ASC');

        $resourcesToSort = $this->modx->getIterator('MsstItems', $c);
        $lastRank = $lastRank + 2;

        /** @var MsstItems $resource */
        foreach ($resourcesToSort as $resource) {
            $resource->set('menuindex', $lastRank);

            $resource->save();
            $lastRank++;
        }

        return true;
    }

    public function moveResource($type, $rank)
    {
        $this->$type->set('menuindex', $rank);
        $this->$type->set('parent', $this->target->parent);

        $this->$type->save();

        return true;
    }

    public function moveResourceAbove($lastRank)
    {
        $moved = $this->moveResource('source', $lastRank);
        if ($moved !== true) return $moved;

        $moved = $this->moveResource('target', $lastRank + 1);
        if ($moved !== true) return $moved;

        return $this->moveAffectedResources($lastRank);
    }

    public function moveResourceBelow($lastRank)
    {
        $this->moveResource('source', $lastRank + 1);

        return $this->moveAffectedResources($lastRank);
    }

    public function appendResource()
    {
        $c = $this->modx->newQuery('MsstItems');
        $c->where(array(
            'parent' => $this->target->id,
        ));
        $c->sortby('menuindex', 'DESC');
        $c->limit(1);

        /** @var MsstItems $lastResource */
        $lastResource = $this->modx->getObject('MsstItems', $c);

        if ($lastResource) {
            $this->source->set('menuindex', $lastResource->menuindex + 1);
        } else {
            $this->source->set('menuindex', 0);
        }

        $this->source->set('parent', $this->target->id);
        $this->source->save();
        return true;
    }

    public function sort()
    {
        if (($this->source instanceof MsstItems) && ($this->target instanceof MsstItems)) {
            return $this->sortResources();
        }

        if (($this->source instanceof MsstItems) && ($this->target instanceof MsstConfs)) {
            $this->target->set('id', 0);
            //$this->modx->log(1, print_r($this->source->toArray(), 1));

            return $this->sortResources();
        }
    }
}

return 'SortItemMsst';
