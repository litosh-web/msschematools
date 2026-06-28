<?php


class CreateItemMsst extends modObjectCreateProcessor
{
    public $objectType = 'MsstItems';
    public $classKey = 'MsstItems';


    public function beforeSet()
    {
        $props = $this->getProperties();

        $required = ['type'];
        foreach ($required as $tmp) {
            if (!$this->getProperty($tmp)) {
                $this->addFieldError($tmp, $this->modx->lexicon('msst_not_all_fields'));
            }
        }

        if ($this->hasErrors()) {
            return false;
        }

        $query = $this->modx->newQuery($this->classKey, ['parent' => $props['parent']]);
        $query->select('MAX(menuindex)');
        $max_index = $this->modx->getValue($query->prepare());
        $this->setProperty('menuindex', $max_index + 1);

        return !$this->hasErrors();
    }

}

return 'CreateItemMsst';