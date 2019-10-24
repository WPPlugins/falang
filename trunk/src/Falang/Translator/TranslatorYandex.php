<?php
/**
 * Created by PhpStorm.
 * User: Stéphane
 * Date: 05/06/2019
 * Time: 16:46
 */

namespace Falang\Translator;


use Falang\Model\Falang_Model;

class TranslatorYandex extends TranslatorDefault {

	function __construct()
	{
		$falang_model = new Falang_Model();
		$token= $falang_model->get_option('yandex_key');

		if (strlen($token) < 20){
			//JFactory::getApplication()->enqueueMessage(JText::_('COM_FALANG_INVALID_YANDEX_KEY'), 'error');
			//return;
		}


		//add script to page

		$this->script = 'translatorYandex.js';
	}


	public function installScripts ($from,$to) {
		parent::installScripts($from,$to);

		$falang_model = new Falang_Model();
		$token= $falang_model->get_option('yandex_key');

		if (strlen($token) < 20){
			//JFactory::getApplication()->enqueueMessage(JText::_('COM_FALANG_INVALID_YANDEX_KEY'), 'error');
			//return;
		}

		$script = "var YandexKey = '".$token."';\n";
		wp_add_inline_script('translatorYandex',$script,'before');
	}


}