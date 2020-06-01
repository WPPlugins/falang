<?php
/**
 * Adds the language column in woocommerce attributes
 *
 * @since 1.2.1
 */


namespace Falang\Filter\Admin;

use Falang\Filter\Filters;

class Filters_WC_Columns extends Filters {

    var $falang_wc_attributes_options;
    var $option_wc_attr_name = 'falang_wc_attributes';


	/**
	 * Constructor.
	 */
	public function __construct() {

	    //load options
		$this->falang_wc_attributes_options = get_option($this->option_wc_attr_name);

		//add attributes translation on the edit attribute page
		add_action( 'woocommerce_after_edit_attribute_fields', array( $this, 'add_attributes_fields'), 10, 0 );

        //save translated attribute
		add_action('woocommerce_attribute_updated', array($this ,'woocommerce_attribute_updated'), 10, 3);

		//delte translated attributes on default attribute language deleted
		add_action('woocommerce_attribute_deleted', array($this ,'woocommerce_attribute_deleted'), 10, 3);


	}

	public function add_attributes_fields() {
		global $wpdb;
		$edit = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;

		//same request from wp-content/plugins/woocommerce/includes/admin/class-wc-admin-attributes.php
        //to try to use query cache
		$attribute_to_edit = $wpdb->get_row(
			$wpdb->prepare(
				"
				SELECT attribute_type, attribute_label, attribute_name, attribute_orderby, attribute_public
				FROM {$wpdb->prefix}woocommerce_attribute_taxonomies WHERE attribute_id = %d
				",
				$edit
			)
		);

		foreach ( Falang()->get_model()->get_languages_list(array('hide_default' => true)) as $language ) {
			?>
			<!-- label is name displayed-->
			<tr class="form-field form-required">
				<th><?php echo $language->get_flag() ?><?php echo esc_html_e( 'Name', 'woocommerce' ); ?></th>
				<td>
                    <?php
                    $key = $attribute_to_edit->attribute_name."_label_".$language->locale;
                    $label = isset($this->falang_wc_attributes_options[$key])?$this->falang_wc_attributes_options[$key]:'';
                    ?>
					<input name="<?php echo "attribute_label_".$language->locale;?>" id="<?php echo "attribute_label_".$language->locale;?>" type="text" value="<?php echo $label; ?>"/>
				</td>
			</tr>
			<!-- name is slug displayed-->
			<tr class="form-field form-required">
                <th><?php echo $language->get_flag() ?><?php echo esc_html_e( 'Slug', 'woocommerce' ); ?></th>
				<td>
					<?php
					$key = $attribute_to_edit->attribute_name."_name_".$language->locale;
					$name = isset($this->falang_wc_attributes_options[$key])?$this->falang_wc_attributes_options[$key]:'';
                    ?>
                    <input name="<?php echo "attribute_name_".$language->locale;?>" id="<?php echo "attribute_name_".$language->locale;?>" type="text" value="<?php echo $name; ?>" maxlength="28"/>
				</td>
			</tr>
		   <?php
		}
	}

	/**
	 * Add translation for label and name attributes
	 *
	 * @since 1.2.1
	 *
	 */
	public function woocommerce_attribute_updated($id, $data, $old_slug) {
	    //TODO see security
		$edit = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
		//check_ajax_referer( 'save-attributes', 'security' );

        //the translated slug are stored like
        //slug_label_locale
        //slub_name_locale

        //slug change need to delete all existing translation
        if ($old_slug != $data['attribute_name']){
	        foreach ( Falang()->get_model()->get_languages_list(array('hide_default' => true)) as $language ) {
		        unset($this->falang_wc_attributes_options[$old_slug.'_label_'.$language->locale]);
		        unset($this->falang_wc_attributes_options[$old_slug.'_name_'.$language->locale]);
	        }
	        update_option($this->option_wc_attr_name, $this->falang_wc_attributes_options);
        }

		foreach ( Falang()->get_model()->get_languages_list(array('hide_default' => true)) as $language ) {
			$label = "attribute_label_".$language->locale;
		    if (isset($_POST[$label])) {
		        if(!empty($_POST[$label])){
			        $this->falang_wc_attributes_options[$data['attribute_name'].'_label_'.$language->locale] = $_POST[$label];
			        update_option($this->option_wc_attr_name, $this->falang_wc_attributes_options);
                } else {
			        unset($this->falang_wc_attributes_options[$data['attribute_name'].'_label_'.$language->locale]);
			        update_option($this->option_wc_attr_name, $this->falang_wc_attributes_options);
                }
            }
			$name = "attribute_name_".$language->locale;
			if (isset($_POST[$name])) {
				if(!empty($_POST[$label])) {
					$this->falang_wc_attributes_options[ $data['attribute_name'].'_name_'.$language->locale ] = sanitize_title( $_POST[ $name ] );
					update_option( $this->option_wc_attr_name, $this->falang_wc_attributes_options );
				} else {
					unset($this->falang_wc_attributes_options[$data['attribute_name'].'_name_'.$language->locale]);
					update_option($this->option_wc_attr_name, $this->falang_wc_attributes_options);
                }
			}
		}

		//update permalink
        Falang()->get_model()->update_option('need_flush', 1);


	}

	/**
	 * remove name and label for each language of this attributes
	 *
	 * @since 1.2.1
	 *
	 */
	public function woocommerce_attribute_deleted( $id, $name, $taxonomy ){
		//TODO see security
		foreach ( Falang()->get_model()->get_languages_list(array('hide_default' => true)) as $language ) {
		    //remove name and label for each language of this attributes
			$label = $id."_label_".$language->locale;
			unset($this->falang_wc_attributes_options[$label]);
			$name = $id."_name_".$language->locale;
			unset($this->falang_wc_attributes_options[$name]);

			update_option($this->option_wc_attr_name, $this->falang_wc_attributes_options);
		}

		//remove $key
		if (!isset($this->falang_wc_attributes_options[$name])){
			unset($this->falang_wc_attributes_options[$name]);
			update_option($this->option_wc_attr_name, $this->falang_wc_attributes_options);
		}

    }

}