<?php

/** 
 * Kaya QR Code Generator - Admin Dashboard Class
 * Manages Kaya QR Code Generator admin page.
 *
 * @since 1.4.1
 */

if (!defined('ABSPATH'))
{
	exit; // Exit if accessed directly
}

class WPKQCG_Admin_Dashboard
{
	/**
	 * Menu Page Slug
	 */
	public static $_pageSlug = 'wpkqcg-kaya-qr-code-generator-admin-settings-page';

	/**
	 * Notice Option Name
	 */
	public static $_noticeOptionName = 'wpkqcg_kaya_qr_code_generator_admin_notices';

	/**
	 * Main Initialisation
	 * Adds admin menu and enqueue scripts.
	 */
	public static function init()
	{
		add_action('admin_menu', array(__CLASS__, 'addAdminMenuPage'));
		add_action('admin_enqueue_scripts', array(__CLASS__, 'addAdminCssJs'));
		add_action('admin_post_wpkqcg_edit_settings', array(__CLASS__, 'handleEditSettings'));
		add_action('admin_post_wpkqcg_delete_settings', array(__CLASS__, 'handleDeleteSettings'));
		add_action('admin_notices', array(__CLASS__, 'doAdminNotices'));
	}

	/**
	 * Adds admin menu
	 * Adds a submenu for Kaya QR Code Generator admin page.
	 */
	public static function addAdminMenuPage()
	{
		// add plugin features page
		add_submenu_page(
			WP_KayaStudio_Plugins_Admin_Dashboard::$_pageSlug,
			esc_html__('QR Code Generator', 'kaya-qr-code-generator'),
			esc_html__('QR Code Generator', 'kaya-qr-code-generator'),
			'manage_options',
			self::$_pageSlug,
			array(__CLASS__, 'doAdminPage')
		);
	}

	/**
	 * Return the plugin informations to be added in Plugins List
	 *
	 * @return array
	 */
	public static function getPluginInfos()
	{
		return array(
			'title'		=> 'Kaya QR Code Generator',
			'page_name'	=> sanitize_text_field(__('Settings', 'kaya-qr-code-generator')),
			'page_slug'	=> self::$_pageSlug,
			'page_text'	=> sanitize_text_field(__('Generate QR codes using shortcodes, the Gutenberg block or widget, with no third-party services or dependencies.', 'kaya-qr-code-generator')),
		);
	}

	/**
	 * Displays admin page
	 * Includes the page and display it.
	 */
	public static function doAdminPage()
	{
		if (is_file(plugin_dir_path(__FILE__) . '../includes/wpkqcg-admin-page.php'))
		{
			include_once plugin_dir_path(__FILE__) . '../includes/wpkqcg-admin-page.php';
			wpkqcg_admin_doOptionPage();
		}
	}

	/**
	 * Adds admin menu styles and scripts
	 * Registers and enqueue styles and scripts for Kaya QR Code Generator admin page.
	 *
	 * @param int $hook Hook suffix for the current admin page.
	 */
	public static function addAdminCssJs($hook)
	{
		if (isset($hook) && !empty($hook) && get_plugin_page_hookname(self::$_pageSlug, WP_KayaStudio_Plugins_Admin_Dashboard::$_pageSlug) === $hook)
		{
			wp_register_style('kayastudio_wp_admin_css', plugin_dir_url(__FILE__) . '../css/kayastudio-admin-page-pkg.min.css', false, '2.0.0');
			wp_enqueue_style('kayastudio_wp_admin_css');

			wp_register_style('kayastudio_wp_admin_css_kqcg', plugin_dir_url(__FILE__) . '../css/kayastudio-admin-page-kqcg-pkg.min.css', false, WPKQCG_VERSION);
			wp_enqueue_style('kayastudio_wp_admin_css_kqcg');

			wp_register_script('kayastudio_wp_admin_js_kqcg', WPKQCG_PLUGIN_URL . 'js/kayastudio-admin-page-pkg.min.js', array('jquery'), WPKQCG_VERSION, true);
			wp_enqueue_script('kayastudio_wp_admin_js_kqcg');
		}
	}

	/**
	 * Modify the notification settings
	 */
	public static function handleEditSettings()
	{
		if (!current_user_can('manage_options'))
		{
			wp_die(
				'<p>' . esc_html__('Sorry, you are not allowed to access this page.', 'kaya-qr-code-generator') . '</p>',
				403
			);
		}

		if (
			!isset($_POST['wpkqcg_nonce_edit_settings']) ||
			!wp_verify_nonce(sanitize_key(wp_unslash($_POST['wpkqcg_nonce_edit_settings'])), 'wpkqcg_nonce_' . get_current_user_id())
		)
		{
			wp_die(
				'<p>' . esc_html__('Sorry, you are not allowed to access this page.', 'kaya-qr-code-generator') . '</p>',
				403
			);
		}

		$saved = false;

		if (!empty($_POST['wpkqcg']) && is_array($_POST['wpkqcg']))
		{
			// include the WPKQCG_qrcode_generator class
			require_once(WPKQCG_PLUGIN_PATH . 'lib/class.crud_qrcode_generator.php');

			$data_sanitized			= map_deep(wp_unslash($_POST['wpkqcg']), 'sanitize_text_field');
			$kayaQRCodeGenerator	= new WPKQCG_qrcode_generator('update', $data_sanitized);
			$saved					= $kayaQRCodeGenerator->saved;
		}

		self::addAdminNotice(
			$saved
				? __('QR Code Generator settings saved successfully.', 'kaya-qr-code-generator')
				: __('QR Code Generator settings failed to save.', 'kaya-qr-code-generator'),
			$saved
		);

		self::redirectAfterAdminAction();
	}

	/**
	 * Reset the notification settings
	 */
	public static function handleDeleteSettings()
	{
		if (!current_user_can('manage_options'))
		{
			wp_die(
				'<p>' . esc_html__('Sorry, you are not allowed to access this page.', 'kaya-qr-code-generator') . '</p>',
				403
			);
		}

		if (
			!isset($_POST['wpkqcg_nonce_delete_settings']) ||
			!wp_verify_nonce(sanitize_key(wp_unslash($_POST['wpkqcg_nonce_delete_settings'])), 'wpkqcg_nonce_' . get_current_user_id())
		)
		{
			wp_die(
				'<p>' . esc_html__('Sorry, you are not allowed to access this page.', 'kaya-qr-code-generator') . '</p>',
				403
			);
		}

		$deleted = false;
		$saved = false;

		if (!empty($_POST['wpkqcg']) && is_array($_POST['wpkqcg']))
		{
			// include the WPKQCG_qrcode_generator class
			require_once(WPKQCG_PLUGIN_PATH . 'lib/class.crud_qrcode_generator.php');

			$data_sanitized			= map_deep(wp_unslash($_POST['wpkqcg']), 'sanitize_text_field');
			$kayaQRCodeGenerator	= new WPKQCG_qrcode_generator('delete', $data_sanitized);
			$deleted				= $kayaQRCodeGenerator->deleted;
			$saved					= $kayaQRCodeGenerator->saved;
		}

		self::addAdminNotice(
			($deleted && $saved)
				? __('QR Code Generator settings reset successfully.', 'kaya-qr-code-generator')
				: __('QR Code Generator settings failed to reset.', 'kaya-qr-code-generator'),
			($deleted && $saved)
		);

		self::redirectAfterAdminAction();
	}

	/**
	 * Secure redirection to the plugin's administration page.
	 */
	private static function redirectAfterAdminAction()
	{
		$adminUrlQuery = array(
			'page'    => self::$_pageSlug
		);
		$redirectURL = admin_url('admin.php?' . http_build_query($adminUrlQuery) . '#settings');

		wp_safe_redirect($redirectURL);
		exit;
	}

	/**
	 * Adds notice to admin page.
	 *
	 * @param string	$p_message The notice message.
	 * @param bool	$p_success Set this to TRUE for a success notice.
	 *
	 * @since 1.5.0
	 */
	public static function addAdminNotice($p_message = '', $p_success = false)
	{
		// get all notices
		$notices = get_option(self::$_noticeOptionName, array());
		// add the notice to the actual list
		array_push($notices, array(
			'message'	=> sanitize_text_field($p_message),
			'type'		=> (($p_success) ? '1' : '0')
		));
		// save notices
		update_option(self::$_noticeOptionName, $notices, false);
	}

	/**
	 * Displays admin page notices
	 * Prints admin screen notices about form requests.
	 *
	 * @since 1.5.0
	 */
	public static function doAdminNotices()
	{
		$currentScreen = get_current_screen();
		if (!$currentScreen || get_plugin_page_hookname(self::$_pageSlug, WP_KayaStudio_Plugins_Admin_Dashboard::$_pageSlug) !== $currentScreen->id)
		{
			return false;
		}

		// get all notices
		$notices = get_option(self::$_noticeOptionName, array());

		$output_safe = '';
		foreach ($notices as $i_notice)
		{
			// get notice message
			$noticeMessage = $i_notice['message'];

			// set default error notice data
			$noticeClasses	= 'notice-error';
			$noticeTitle	= __('Error!', 'kaya-qr-code-generator');

			// set success notice data
			if ('1' === $i_notice['type'])
			{
				$noticeClasses	= 'notice-success';
				$noticeTitle	= __('Success!', 'kaya-qr-code-generator');
			}
			// set notice HTML structure
			$output_safe .= '<div class="notice ' . esc_attr($noticeClasses) . ' is-dismissible">';
			$output_safe .= '<p><b>' . esc_html($noticeTitle) . '</b><br />' . esc_html($noticeMessage) . '</p>';
			$output_safe .= '</div>';
		}

		if (!empty($notices))
		{
			// display the notices
			echo wp_kses_post($output_safe);

			// delete notices to prevent other displaying
			delete_option(self::$_noticeOptionName);
		}
	}
}
