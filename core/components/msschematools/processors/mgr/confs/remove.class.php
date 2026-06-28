<?php


class RemoveMsstConf extends modProcessor {
	public $objectType = 'MsstConfs';
    public $classKey = 'MsstConfs';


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

return 'RemoveMsstConf';