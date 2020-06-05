<table class="form-table">
	<tbody>
    <tr>
        <th><?php echo __('Vesrion', 'falang'); ?></th>
        <td>
            <label>
                <p><?php echo $falang_version;?></p>
            </label>
        </td>
    </tr>
	<tr>
		<th><?php echo __('Show slug for main language', 'falang'); ?></th>
		<td>
			<label>
				<input type="checkbox" name="show_slug" value="1"<?php echo $falang_model->get_option('show_slug') ? ' checked' : '' ?>/>
				<?php echo __('Show language slug for main language in site url', 'falang') ?>
			</label>
		</td>
	</tr>
	<tr>
		<th><?php echo __('Auto-detect language', 'falang'); ?></th>
		<td>
			<label>
				<input type="checkbox" name="autodetect" value="1"<?php echo $falang_model->get_option('autodetect') ? ' checked' : ''; ?>/>
				<?php echo __('Auto-detect language when language is not specified in url.', 'falang'); ?>
			</label>
		</td>
	</tr>
    <tr>
        <th><?php echo __('Translation service', 'falang'); ?></th>
        <td>
            <label>
                <input type="checkbox" name="enable_service"  id="enable_service" value="1" <?php echo $falang_model->get_option('enable_service') ? ' checked' : ''; ?>/>
				<?php echo __('Enable Translation Service', 'falang'); ?>
            </label>
        </td>
    </tr>
    <tr>
        <th><?php echo __('Service name', 'falang'); ?></th>
        <td>
            <select id="service_name" name="service_name" title="Service" class=" required-entry select">
                <option value="yandex" <?php if ( $falang_model->get_option('service_name') == 'yandex' ): ?>selected="selected"<?php endif; ?>><?php echo __('Yandex','falang'); ?></option>
<!--                <option value="azure" --><?php //if ( $falang_model->get_option('service_name') == 'azure' ): ?><!--selected="selected"--><?php //endif; ?><!-->--><?php //echo __('Bing / Azure','falang'); ?><!--</option>-->
            </select>
	        <?php  \Falang\Core\Falang_Core::falang_tooltip(__('Select Translation Service', 'falang')); ?>
        </td>
    </tr>
    <tr>
        <th><?php echo __('Yandex API Key', 'falang'); ?></th>
        <td>
            <label>
                <input type="text" size="40" name="yandex_key" value=<?php echo $falang_model->get_option('yandex_key'); ?> />
				<?php  \Falang\Core\Falang_Core::falang_tooltip('Sign-up at Yandex for a free access key to the Translator API service at <a href=\'https://tech.yandex.com/translate/\'>https://tech.yandex.com/translate/</a>'); ?>
            </label>
        </td>
    </tr>
<!--
    <tr>
        <th><?php /*echo __('Azure Key', 'falang'); */?></th>
        <td>
            <label>
                <input type="text" size="40" name="azure_key" value="<?php /*echo $falang_model->get_option('azure_key'); */?>" />
				<?php /*\Falang\Core\Falang_Core::falang_tooltip('Sign-up at Microsoft Bing Azure for a free access key to the Translator API service at <a href=\'https://www.microsoft.com/en-us/translator/getstarted.aspx\'>https://www.microsoft.com/en-us/translator/getstarted.aspx</a>'); */?>
            </label>
        </td>
    </tr>
-->
    <tr>
        <th><?php echo __('Debug admin', 'falang'); ?></th>
        <td>
            <label>
                <input type="checkbox" name="debug_admin" value="1" <?php echo $falang_model->get_option('debug_admin') ? ' checked' : ''; ?>/>
			    <?php echo __('View debug info on admin section', 'falang'); ?>
            </label>
        </td>
    </tr>

    <tr>
        <th><?php echo __('Delete Translations on uninstall', 'falang'); ?></th>
        <td>
            <label>
                <input type="checkbox" name="delete_trans_on_uninstall" value="1"<?php echo $falang_model->get_option('delete_trans_on_uninstall') ? ' checked' : ''; ?>/>
		        <?php echo __('Delete all translations when Falang is desinstalled', 'falang'); ?>
            </label>
        </td>
    </tr>
    </tbody>
</table>
