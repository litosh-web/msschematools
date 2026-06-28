<?php

class msGetSchemaMsstController
{

    /** @var modX $modx */
    public $id;
    public $resource;
    public $mc;
    public $ec = false;

    public $modx;
    public $schemas = [];
    protected $scriptProperties = [];

    function __construct(Msst &$msst, array $config = array())
    {
        $this->modx =& $msst->modx;
        $this->mc = $this->modx->getService('msstchunks', 'msstchunks', MODX_CORE_PATH . 'components/msschematools/model/');
    }

    public function run($scriptProperties)
    {
        $this->setProperties($scriptProperties);

        $this->id = $this->getProperty('id');

        return $this->process();
    }

    public function process()
    {
        $arr = [];

        $this->modx->addPackage('minishop2', MODX_CORE_PATH . 'components/minishop2/model/');

        //check if easycomm exists
        if (is_dir(MODX_CORE_PATH . 'components/easycomm')) {
            $this->modx->addPackage('easycomm', MODX_CORE_PATH . 'components/easycomm/model/');
            $this->ec = true;
        }

        if ($res_id = $this->getProperty('resource')) {
            $this->resource = $this->modx->getObject('modResource', $res_id);
        } else {
            $this->resource =& $this->modx->resource;
        }

        if (!$this->id) {
            return 'Не указан ID';
        }

        $types = $this->scriptProperties['types'];
        $types = preg_replace('/\s+/', '', $types);
        $types = explode(',', $types);

        foreach ($types as $type) {

            $items = $this->modx->getCollection('MsstItems', [
                'parent' => $this->id,
                'schema' => $type
            ]);

            switch ($type) {
                case 'product':

                    if ($this->resource->class_key != 'msProduct') {
                        continue 2;
                    }

                    $schema = $this->getProductSchema($items);
                    break;
                case 'organization':
                    $schema = $this->getOrgSchema($items);
                    break;
                case 'breadcrumblist':
                    $schema = $this->getBCrumbs($items);
                    break;
                case 'article':
                    $schema = $this->getArticleSchema($items);
                    break;
            }

            $properties = $this->schemas[$type];

            if (@json_decode($properties)) {
                $properties = $this->modx->fromJSON($properties);
            }

            if (!is_array($properties) || !$properties) {
                $properties = [];
            }

            $schema = array_merge($schema, $properties);

            $arr[] = $schema;
        }

        $output = json_encode($arr, JSON_UNESCAPED_UNICODE);

        //fenom issue
        $output = preg_replace('/{/', '{ ', $output);
        $output = preg_replace('/}/', ' }', $output);

        //return only json
        if (!$this->getProperty('json')) {
            $output = "<script type=\"application/ld+json\">" . $output . "</script>";
        }

        return $output;
    }

    public function getBCrumbs($items)
    {
        $limit = 10;
        $count = 1;
        $list = [];

        $arr["@context"] = "https://schema.org";
        $arr["@type"] = "BreadcrumbList";

        $parentIds = $this->modx->getParentIds($this->resource->id, $limit, array('context' => $this->modx->context->key));
        $parentIds = array_reverse($parentIds);

        foreach ($parentIds as $pid) {
            if (!$pid) {
                $pid = $this->modx->getOption('site_start');
                if (!$pid) {
                    continue;
                }
            }

            $obj = $this->modx->getObject('modResource', $pid);
            //$this->modx->log(1, print_r($obj->toArray(), 1));
            $list[] = [
                '@type' => 'ListItem',
                'position' => $count,
                "item" => [
                    "@id" => $this->modx->makeUrl($obj->id, '', '', 0),
                    "name" => $obj->pagetitle
                ]
            ];

            $count++;
        }

        $arr['itemListElement'] = $list;

        return $arr;
    }


    public function getOrgSchema($items)
    {
        $arr["@context"] = "https://schema.org";
        $arr["@type"] = "Organization";

        foreach ($items as $item) {

            $type = $item->get('type');

            if ($data = $item->get('json')) {
                $data = $this->modx->fromJSON($data);
            }

            switch ($type) {
                default:
                    $arr[$type] = "";
                    break;
                case 'name':
                case 'image':
                case 'email':
                    $arr[$type] = $data[$type];
                    break;
                case 'address':
                    $arr['address'] = [
                        "@type" => "PostalAddress",
                        "addressLocality" => $data['addressLocality'],
                        "postalCode" => $data['postalCode'],
                        "streetAddress" => $data['streetAddress'],
                    ];
                    break;
            }
        }

        return $arr;
    }

    public function getProductSchema($items)
    {
        $arr["@context"] = "https://schema.org";
        $arr["@type"] = "Product";
        $product = $this->modx->getObject('msProduct', $this->resource->id);

        foreach ($items as $item) {
            $type = $item->get('type');

            if ($data = $item->get('json')) {
                $data = $this->modx->fromJSON($data);
            }

            switch ($type) {
                default:
                    $arr[$type] = "";
                    break;
                case 'name':
                    $arr['name'] = $this->resource->get('pagetitle');
                    break;
                case 'description':
                    $arr['description'] = $this->resource->get('description');
                    break;
                case 'category':
                    $parent_id = $this->resource->get('parent');
                    if ($parent_id != 0) {
                        $arr['category'] = $this->modx->getObject('modResource', $parent_id)->pagetitle;
                    } else {
                        $arr['category'] = "";
                    }
                    break;
                case 'sku':
                    $arr['sku'] = $product->get('article');
                    break;
                case 'weight':
                case 'image':
                    $arr[$type] = $product->get($type);
                    break;
                case 'manufacturer':
                    //$this->modx->log(1, print_r($product->get('vendor'), 1));
                    $vendor = $this->modx->getObject('msVendor', 1);
                    $arr['manufacturer'] = [
                        '@type' => 'Organization',
                        'name' => $vendor->get('name')
                    ];
                    break;
                case 'color':
                    $color_arr = $product->get('color');
                    if ($color_arr) {
                        $arr['color'] = $color_arr[0];
                    } else {
                        $arr['color'] = "";
                    }
                    break;
                case 'offers':
                    $arr['offers'] = [
                        '@type' => 'Offer',
                        'availability' => 'https://schema.org/InStock',
                        'price' => $product->get('price'),
                        'priceCurrency' => $data['priceCurrency']
                    ];
                    break;
                case 'aggregateRating':

                    if ($data['easycomm']) {
                        if ($this->ec) {
                            $obj = $this->modx->getObject('ecThread', [
                                'resource' => $this->resource->id
                            ]);
                            $rating = $obj->get('rating_simple');
                            $count = $obj->get('count');
                        } else {
                            $this->modx->log(1, "[msst] easyComm doesn't install");
                        }
                    }

                    $arr['aggregateRating'] = $this->mc->aggregateRating($rating, $count);
                    break;
                case 'review':

                    if ($data['easycomm']) {
                        if ($this->ec) {

                            $thread = $this->getProperty('thread');

                            if ($thread) {
                                $thread_obj = $this->modx->getObject('ecThread', [
                                    'name' => $thread
                                ]);
                            } else {
                                $thread_obj = $this->modx->getObject('ecThread', [
                                    'resource' => $this->resource->id
                                ]);
                            }

                            $messages = $this->modx->getCollection('ecMessage', [
                                'thread' => $thread_obj->id
                            ]);

                            foreach ($messages as $m) {
                                $n_arr[] = $this->mc->review($m->user_name, $m->date, $m->text, $m->subject, $m->rating);
                            }

                            $arr['review'] = $n_arr;
                        } else {
                            $this->modx->log(1, "[msst] easyComm doesn't install");
                        }
                    } else {
                        $arr['review'] = $this->mc->review();
                    }
                    break;
            }
        }

        return $arr;
    }

    public function getArticleSchema($items)
    {
        $arr["@context"] = "https://schema.org";
        $arr["@type"] = "Article";

        foreach ($items as $item) {
            $type = $item->get('type');

            switch ($type) {
                default:
                    $arr[$type] = "";
                    break;
                case 'headline':
                    $arr['headline'] = $this->resource->get('pagetitle');
                    break;
                case 'alternativeHeadline':
                    $arr['alternativeHeadline'] = $this->resource->get('longtitle');
                    break;
                case 'description':
                    $arr['description'] = $this->resource->get('description');
                    break;
                case 'datePublished':
                    $arr['datePublished'] = $this->resource->get('publishedon');
                    break;
                case 'dateCreated':
                    $arr['dateCreated'] = $this->resource->get('publishedon');
                    break;
            }
        }

        return $arr;
    }

    public
    function setSchema($key, $value)
    {
        $this->schemas[$key] = $value;
    }

    public
    function setProperty($key, $value)
    {
        $this->scriptProperties[$key] = $value;
    }

    public
    function getProperty($key)
    {
        return $this->scriptProperties[$key];
    }

    public
    function setProperties($array)
    {
        foreach ($array as $k => $v) {
            if (preg_match('/schema\[.*]/i', $k)) {
                if (preg_match('/schema\[(.*?)\]/i', $k, $matches)) {
                    $this->setSchema($matches[1], $v);
                }
            } else {
                $this->setProperty($k, $v);
            }
        }
    }

}

return 'msGetSchemaMsstController';