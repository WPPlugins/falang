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
	        <?php $post_list_table->views(); ?>
            <!-- Forms are NOT created automatically, so you need to wrap the table in one to use features like bulk actions -->
            <form id="listings-filter" method="post">

                <?php $post_list_table->search_box( __('Search','falang'), 's' );?>

                <!-- Displays the post list in a table -->
                <?php $post_list_table->display();?>
            </form>
        </div><!-- col-wrap -->
</div><!-- col-container -->