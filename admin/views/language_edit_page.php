<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       www.faboba.com
 * @since      1.0
 *
 * @package    Falang
 * @subpackage Falang/admin/partials
 */
?>

<div id="col-container">
    <div class="col-wrap">
	    <?php if ( !empty($falang_language)): ?>
            <h2><?php echo __('Edit language','falang') ?></h2>
	    <?php else: ?>
            <h2><?php echo __('Add new language','falang') ?></h2>
	    <?php endif; ?>
        <form id="add-language" method="post" action="<?php echo $falang_form_action; ?>" class="validate">

            <!-- Display info message on edition -->
            <?php if (!empty($falang_language)){?>
                <div class="update-nag notice">
                    <p><?php _e( 'Don\'t change slug and language code , it\'s not yet supported !', 'falang' );?></p>
                </div>
            <?php } ?>


            <p><?php esc_html_e( 'You can choose a language in the list or directly edit it below.', 'falang' ); ?></p>

            <div class="form-field">
                <label for="language_list"><?php esc_html_e( 'Choose a language', 'falang' ); ?></label>
                <select name="language_list" id="language_list">
                    <option value=""></option>
			        <?php
			        foreach ( $falang_predefined_language_list as $lg ) {
				        printf(
					        '<option value="%1$s:%2$s:%3$s:%4$s">%5$s - %2$s</option>' . "\n",
					        esc_attr( $lg['code'] ),
					        esc_attr( $lg['locale'] ),
					        'rtl' == $lg['dir'] ? '1' : '0',
					        esc_attr( $lg['flag'] ),
					        esc_html( $lg['name'] )
				        );
			        }
			        ?>
                </select>
                <p><?php esc_html_e( 'You can choose a language in the list or directly edit it below.', 'falang' ); ?></p>
            </div>


            <div class="form-field form-required">
                <label for="language_name"><?php esc_html_e( 'Full name', 'falang' ); ?></label>
		        <?php
		        printf(
			        '<input name="name" id="language_name" type="text" value="%s" size="40" aria-required="true" />',
			        ! empty( $falang_language ) ? esc_attr( $falang_language->name ) : ''
		        );
		        ?>
                <p><?php esc_html_e( 'The name is how it is displayed on your site (for example: English).', 'falang' ); ?></p>
            </div>

            <div class="form-field form-required">
                <label for="language_locale"><?php esc_html_e( 'Locale', 'falang' ); ?></label>
		        <?php
		        printf(
			        '<input name="locale" id="language_locale" type="text" value="%s" size="40" aria-required="true" />',
			        ! empty( $falang_language ) ? esc_attr( $falang_language->locale ) : ''
		        );
		        ?>
                <p><?php esc_html_e( 'WordPress Locale for the language (for example: en_US). You will need to install the .mo file for this language.', 'falang' ); ?></p>
            </div>

            <div class="form-field">
                <label for="language_slug"><?php esc_html_e( 'SEF language code', 'falang' ); ?></label>
		        <?php
		        printf(
			        '<input name="slug" id="language_slug" type="text" value="%s" size="40"/>',
			        ! empty( $falang_language ) ? esc_attr( $falang_language->slug ) : ''
		        );
		        ?>
                <p><?php esc_html_e( 'Language code - preferably 2-letters ISO 639-1  (for example: en)', 'falang' ); ?></p>
            </div>

            <!-- RTL -container -->
            <div class="form-field"><fieldset>
                    <legend><?php esc_html_e( 'Text direction', 'falang' ); ?></legend>
			        <?php
			        printf(
				        '<label><input name="rtl" type="radio" value="0" %s /> %s</label>',
				        ! empty( $edit_lang ) && $edit_lang->is_rtl ? '' : 'checked="checked"',
				        esc_html__( 'left to right', 'falang' )
			        );
			        printf(
				        '<label><input name="rtl" type="radio" value="1" %s /> %s</label>',
				        ! empty( $edit_lang ) && $edit_lang->is_rtl ? 'checked="checked"' : '',
				        esc_html__( 'right to left', 'falang' )
			        );
			        ?>
                    <p><?php esc_html_e( 'Choose the text direction for the language', 'falang' ); ?></p>
                </fieldset></div>


            <!-- FLAG -container -->
            <div class="form-field">
                <label for="flag_list"><?php esc_html_e( 'Flag', 'falang' ); ?></label>
                <select name="flag" id="flag_list">
                    <option value=""></option>
			        <?php
			        foreach ( $falang_flag_list as $code => $label ) {
				        /** This filter is documented in Falang/Core/language.php */
				        $flag = apply_filters( 'falang_flag', array( 'url' => plugins_url( "/flags/{$code}.png", FALANG_FILE ) ), $code );

				        printf(
					        '<option value="%s" data-url="%s"%s%s%s>%s</option>' . "\n",
					        esc_attr( $code ),
					        esc_url( $flag['url'] ),
					        empty( $flag['width'] ) ? '' : sprintf( ' data-width="%s"', (int) $flag['width'] ),
					        empty( $flag['height'] ) ? '' : sprintf( ' data-height="%s"', (int) $flag['height'] ),
					        isset( $language->flag_code ) && $language->flag_code == $code ? ' selected="selected"' : '',
					        esc_html( $label )
				        );
			        }
			        ?>
                </select>
                <p><?php esc_html_e( 'Choose a flag for the language.', 'falang' ); ?></p>
            </div>
            <!-- position set to 0 -->
            <input type="hidden" name="position" value="0">
            <?php
            if ( ! empty( $falang_language ) ) {
					?>
					<input type="hidden" name="action" value="update" />
					<input type="hidden" name="language_id" value="<?php echo esc_attr( $falang_language->term_id ); ?>" />
					<?php
				} else {
					?>
					<input type="hidden" name="action" value="add" />
					<?php
				}


			?>
            <div class="row">
                    <?php submit_button( ! empty( $falang_language ) ? __( 'Update' ) : __( 'Add new language', 'falang' ) ); ?>
                    <a class="button button-primary cancel-edit" href="<?php echo $falang_cancel_action; ?>"><?php echo __( 'Cancel', 'falang' );?> </a>
	            <?php if ( !empty($falang_language)): ?>
                    <a class="button button-primary delete-edit" href="<?php echo $falang_delete_action; ?>"><?php echo __( 'Delete ', 'falang' );?> </a>
                <?php endif ?>

            </div>
        </form>
    </div><!-- col-container -->
</div><!-- col-container -->