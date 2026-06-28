<?php


class UpdateMsstConf extends modObjectUpdateProcessor
{
    public $objectType = 'MsstConfs';
    public $classKey = 'MsstConfs';


    public function beforeSet()
    {

        $required = ['name'];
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

return 'UpdateMsstConf';
