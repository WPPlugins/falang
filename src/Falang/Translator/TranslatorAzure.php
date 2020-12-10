<?php
/**
 * The translator external functionality of the plugin.
 *
 * @link       www.faboba.com
 * @since      1.3.5
 *
 * @package    Falang
 */
namespace Falang\Translator;

use Falang\Model\Falang_Model;

class TranslatorAzure extends TranslatorDefault {

    function __construct()
    {
        $falang_model = new Falang_Model();
        $this->token= $falang_model->get_option('azure_key');

        $this->script = 'translatorAzure.js';
    }

    public function installScripts ($from,$to)
    {
        parent::installScripts($from,$to);

        $inline_script = "var translator = {'from' : '".strtolower($from). "','to' : '".strtolower($to). "'};\n";
        $inline_script .= "var azureKey = '".$this->token."';\n";
        wp_add_inline_script('translatorService',$inline_script,'before');
    }

}