<?php

class GetListItemsMsst extends modObjectGetListProcessor
{
    public $objectType = 'MsstItems';
    public $classKey = 'MsstItems';
    public $defaultSortField = 'id';
    public $defaultSortDirection = 'asc';

    public $schema;
    public $msst;

    public function process()
    {
        $this->msst = $this->modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/');
        $this->schema = $this->getProperty('schema');
        return parent::process();
    }

    public function prepareRow(xPDOObject $object)
    {
        $array = $object->toArray();
        $data = $this->msst->getData($this->schema);

        $type = $array['type'];

        foreach ($data as $d) {
            if ($d['id'] == $type) {
                $array['auto'] = $d['auto'];
            }
        }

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

    public function prepareQueryBeforeCount(xPDOQuery $c)
    {
        $schema = $this->getProperty('schema');
        $parent = $this->getProperty('parent');

        $c->where([
            'schema' => $schema,
            'parent' => $parent
        ]);

        return $c;
    }
}

return 'GetListItemsMsst';