<?php


class UpdateMsstItem extends modObjectUpdateProcessor
{
    public $objectType = 'MsstItems';
    public $classKey = 'MsstItems';


    public function beforeSet()
    {

        $required = ['type'];
        foreach ($required as $tmp) {
            if (!$this->getProperty($tmp)) {
                $this->addFieldError($tmp, $this->modx->lexicon('msst_not_all_fields'));
            }
        }

        if ($this->hasErrors()) {
            return false;
        }

        return !$this->hasErrors();
    }

}

return 'UpdateMsstItem';
