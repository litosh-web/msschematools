<?php

class GetListConfsMsst extends modObjectGetListProcessor
{
    public $objectType = 'MsstConfs';
    public $classKey = 'MsstConfs';
    public $defaultSortField = 'id';
    public $defaultSortDirection = 'asc';

    public function prepareRow(xPDOObject $object)
    {
        $array = $object->toArray();
        $array['actions'] = [];

        // Update
        $array['actions'][] = array(
            'class' => '',
            'button' => true,
            'menu' => true,
            'icon' => 'edit',
            'type' => 'updateItem',
        );
        // Remove
        $array['actions'][] = array(
            'class' => '',
            'button' => true,
            'menu' => true,
            'icon' => 'trash-o red',
            'type' => 'removeItem',
        );

        return $array;
    }
}

return 'GetListConfsMsst';