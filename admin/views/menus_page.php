<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       www.faboba.com
 * @since      1.0.0
 *
 * @package    Falang
 * @subpackage Falang/admin/partials
 */
?>

<div id="col-container">
        <div class="col-wrap">
			<?php
			// Displays the language list in a table
			$menu_list_table->display();
			?>
        </div><!-- col-wrap -->
</div><!-- col-container -->