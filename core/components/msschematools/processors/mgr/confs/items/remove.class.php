<?php


class RemoveMsstItem extends modProcessor {
	public $objectType = 'MsstItems';
    public $classKey = 'MsstItems';


	public function process() {
		if (!$ids = explode(',', $this->getProperty('ids'))) {
			return $this->failure($this->modx->lexicon('msst_newsletters_err_ns'));
		}

		$newsletters = $this->modx->getIterator($this->classKey, ['id:IN' => $ids]);

		foreach ($newsletters as $newsletter) {
			$newsletter->remove();
		}

		return $this->success();
	}

}

return 'RemoveMsstItem';