<?php

class getSchemas extends modObjectGetListProcessor
{
    public $schema;
    public $msst;

    public function process()
    {
        $this->schema = $this->getProperty('schema');
        $this->msst = $this->modx->getService('msst', 'msst', MODX_CORE_PATH . 'components/msschematools/model/');

        $limit = intval($this->getProperty('limit'));
        $start = intval($this->getProperty('start'));

        $data = $this->msst->getData($this->schema);

        foreach ($data as $d => $key) {
            //$this->modx->log(1, print_r($data[$d], 1));
            $data[$d]['name'] = ($data[$d]['title']) ? $this->modx->lexicon($data[$d]['title']) : $this->modx->lexicon($data[$d]['id']);
            $data[$d]['description'] = $this->modx->lexicon($data[$d]['description']);
        }

        $show = array_slice($data, $start, $limit);

        $output = [
            'success' => true,
            'results' => $show,
            'total' => count($data)
        ];

        $output = $this->modx->toJSON($output);

        return $output;
    }

    public function addExtra($arr)
    {
        $arr[] = [
            'id' => 'snippet',
            'name' => 'Сниппет'
        ];

        $arr[] = [
            'id' => 'json',
            'name' => 'JSON'
        ];

        return $arr;
    }
}

return 'getSchemas';