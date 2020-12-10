<?php
/**
 * The translator external functionality of the plugin.
 *
 * @link       www.faboba.com
 * @since      1.3
 *
 * @package    Falang
 */

namespace Falang\Translator;


use Falang\Model\Falang_Model;

class TranslatorYandex extends TranslatorDefault {


	function __construct()
	{
		$falang_model = new Falang_Model();
		$this->token= $falang_model->get_option('yandex_key');

		//add script to page
		$this->script = 'translatorYandex.js';
	}


	public function installScripts ($from,$to) {

	    parent::installScripts($from,$to);

        $inline_script = "var translator = {'from' : '".strtolower($from). "','to' : '".strtolower($to). "'};\n";
        $inline_script .= "var YandexKey = '".$this->token."';\n";
		wp_add_inline_script('translatorService',$inline_script,'before');
	}

}