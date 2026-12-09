<?php

/**
 * Delete data and table during plugin uninstall.
 */
if (!defined('WP_UNINSTALL_PLUGIN'))
{
	die();
}

// delete main settings an notices options
delete_option('wpkqcg_qrcode_generator');
delete_option('wpkqcg_kaya_qr_code_generator_admin_notices');

// delete multisite settings an notices options
if (is_multisite())
{
	$wpkqcg_subSites = get_sites();
	foreach ($wpkqcg_subSites as $wpkqcg_subSites_site)
	{
		switch_to_blog($wpkqcg_subSites_site->blog_id);
		if (get_option('wpkqcg_qrcode_generator'))
		{
			delete_option('wpkqcg_qrcode_generator');
			delete_option('wpkqcg_kaya_qr_code_generator_admin_notices');
		}
		restore_current_blog();
	}
}
