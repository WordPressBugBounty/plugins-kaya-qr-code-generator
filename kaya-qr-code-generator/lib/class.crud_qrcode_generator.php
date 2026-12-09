<?php

/** 
 * Kaya QR Code Generator - QR Code Generator CRUD Class
 * Loads, Saves and Reset QR Code Generator Object.
 *
 * @since 1.5.0
 */

if (!defined('ABSPATH'))
{
	exit; // Exit if accessed directly
}

class WPKQCG_qrcode_generator
{
	public $id;
	public $data;
	public $new;
	public $saved = false;
	public $deleted = false;
	private $formData  = array();

	/**
	 * Creates QR Code Generator Object.
	 * Preloads with all QR Code Generator through 'all'
	 *
	 * @param string $action : 'all' will load all QR Code Generator records into $kayaQRCodeGenerator
	 * @param string $action : 'new' will load new QR Code Generator with defaults
	 * @param array  $formData	Form data
	 */
	public function __construct($action = 'all', $formData = array())
	{
		$this->formData = is_array($formData) ? $formData : array();

		if ($action == 'all') $this->load_all();
		elseif ($action == 'new') $this->load_new();
		elseif ($action == 'update') $this->update();
		elseif ($action == 'delete') $this->destroy();
	}

	/**
	 * Defaults data
	 *
	 * @return array
	 */
	private function default_new()
	{
		$new_qcg = array();
		$new_qcg['new'] = true;
		$new_qcg['id'] = WPKQCG_QRCODE_GENERATOR_DB;
		$new_qcg['data'] = array();
		$new_qcg['data']['_shortcode_assistant_to_administrator']	= true;
		$new_qcg['data']['_shortcode_assistant_to_editor']			= true;
		$new_qcg['data']['_shortcode_assistant_to_author']			= true;
		$new_qcg['data']['_shortcode_assistant_to_contributor']		= true;
		$new_qcg['data']['_shortcode_assistant_to_subscriber']		= true;

		// add super admin role if multisite
		if (is_multisite())
		{
			$new_qcg['data']['_shortcode_assistant_to_superadmin']	= true;
		}

		// add customs roles
		$wpkqcg_customRoles = wpkqcg_admin_getUsersRoles();
		foreach ($wpkqcg_customRoles as $i_role)
		{
			$role_key = esc_attr($i_role['id']);
			$data_role_id = esc_attr('_shortcode_assistant_to_' . $role_key);

			if (!isset($new_qcg['data'][$data_role_id]))
			{
				$new_qcg['data'][$data_role_id] = true;
			}
		}

		$new_qcg['data']['_shortcode_assistant_in_page'] = true;
		$new_qcg['data']['_shortcode_assistant_in_post'] = true;

		// add all public post types
		$wpkqcg_postTypes = wpkqcg_admin_getAllPostTypesAsList();
		unset($wpkqcg_postTypes['wpkqcg_admin_dashboard']);
		foreach ($wpkqcg_postTypes as $i_postTypeKey => $i_postTypeValue)
		{
			$postType_key = esc_attr($i_postTypeKey);
			$data_post_id = esc_attr('_shortcode_assistant_in_' . $postType_key);

			if (!isset($new_qcg['data'][$data_post_id]))
			{
				$new_qcg['data'][$data_post_id] = true;
			}
		}

		// add light form
		$new_qcg['data']['_shortcode_assistant_light'] = true;

		// add metabox context
		$new_qcg['data']['_shortcode_assistant_metabox_context'] = 'normal';

		// add metabox priority
		$new_qcg['data']['_shortcode_assistant_metabox_priority'] = 'high';

		// add image default color
		$new_qcg['data']['_shortcode_assistant_image_defaultColor'] = '#000000';

		// add image default background color
		$new_qcg['data']['_shortcode_assistant_image_defaultBGColor'] = '#FFFFFF';

		return $new_qcg;
	}

	/**
	 * Loads defaults into class attributes
	 *
	 * @return bool
	 */
	private function load_new()
	{
		$kayaQRCodeGenerator = stripslashes_deep($this->default_new());

		if (empty($kayaQRCodeGenerator)) return false;

		return $this->create($kayaQRCodeGenerator);
	}

	/**
	 * Creates new QR Code Generator record
	 * 
	 * @param array  $kayaQRCodeGenerator	defaults plugin settings data
	 *
	 * @return bool
	 */
	private function create($kayaQRCodeGenerator)
	{
		$this->saved = false;

		if (empty($kayaQRCodeGenerator)) return false;

		if ($kayaQRCodeGenerator['new'])
		{
			$this->saved = update_option(WPKQCG_QRCODE_GENERATOR_DB, $this->prepare($kayaQRCodeGenerator), false);

			// The settings may already contain the default values.
			if (!$this->saved)
			{
				$currentSettingsData = get_option(WPKQCG_QRCODE_GENERATOR_DB);

				$preparedSettingsData = $this->prepare($kayaQRCodeGenerator);

				if ($currentSettingsData === $preparedSettingsData)
				{
					$this->saved = true;
				}
			}
		}

		return $this->saved;
	}

	/**
	 * Updates QR Code Generator record and call update functions.
	 * Set $this->saved on success.
	 *
	 * @return bool
	 */
	private function update()
	{
		$this->saved = false;

		if (empty($this->formData) || !isset($this->formData['id']))
		{
			return false;
		}

		$preparedSettingsData = $this->prepare($this->formData);

		$this->saved = update_option(WPKQCG_QRCODE_GENERATOR_DB, $preparedSettingsData, false);

		if (!$this->saved)
		{
			$currentSettingsData = get_option(WPKQCG_QRCODE_GENERATOR_DB);
			if ($currentSettingsData === $preparedSettingsData)
			{
				// new settings value is same as current settings value
				$this->saved = true;
			}
		}

		return $this->saved;
	}

	/**
	 * Delete QR Code Generator record from $_POST
	 * Set $this->deleted on success.
	 */
	private function destroy()
	{
		$this->deleted = false;
		$this->saved = false;

		if (empty($this->formData) || !isset($this->formData['id']))
		{
			return false;
		}

		$this->deleted = update_option(WPKQCG_QRCODE_GENERATOR_DB, '', false);

		// The option may already have been deleted.
		if (!$this->deleted && !get_option(WPKQCG_QRCODE_GENERATOR_DB, false))
		{
			$this->deleted = true;
		}

		$this->saved = $this->load_new();

		return ($this->deleted && $this->saved) ? true : false;
	}

	/**
	 * Converts array input values into values need for database storage
	 *
	 * @param array $q : raw QR Code Generator associative array from $_POST
	 *
	 * @return string : base64 encoded string prepared for database insertion
	 */
	private function prepare($q)
	{
		if (empty($q) || !is_array($q) || empty($q['data']) || empty($q['id'])) return '';

		$attributes = array();
		$bools = array();

		$wpkqcg_custom_roles = wpkqcg_admin_getUsersRoles();
		foreach ($wpkqcg_custom_roles as $i_role)
		{
			$role_key = esc_attr($i_role['id']);
			$bools[] = esc_attr('_shortcode_assistant_to_' . $role_key);
		}

		$wpkqcg_postTypes = wpkqcg_admin_getAllPostTypesAsList();
		unset($wpkqcg_postTypes['wpkqcg_admin_dashboard']);
		foreach ($wpkqcg_postTypes as $i_postTypeKey => $i_postTypeValue)
		{
			$postType_key = esc_attr($i_postTypeKey);
			$bools[] = esc_attr('_shortcode_assistant_in_' . $postType_key);
		}

		$bools[] = esc_attr('_shortcode_assistant_light');

		$attributes[] = esc_attr('_shortcode_assistant_metabox_context');
		$attributes[] = esc_attr('_shortcode_assistant_metabox_priority');
		$attributes[] = esc_attr('_shortcode_assistant_image_defaultColor');
		$attributes[] = esc_attr('_shortcode_assistant_image_defaultBGColor');

		foreach ($attributes as $att)
		{
			$raw_val = !empty($q['data'][$att]) ? sanitize_text_field($q['data'][$att]) : '';

			if (in_array($att, array('_shortcode_assistant_image_defaultColor', '_shortcode_assistant_image_defaultBGColor'), true) && !empty($raw_val))
			{
				$hex		= ltrim($raw_val, '#');
				$raw_val	= (ctype_xdigit($hex) && in_array(strlen($hex), array(3, 4, 6, 8), true)) ? '#' . $hex : '';
			}

			$attributes[$att] = $raw_val;
		}

		foreach ($bools as $b)
		{
			$attributes[$b] = empty($q['data'][$b]) ? 0 : 1;
		}

		$result = base64_encode(serialize($attributes));

		return $result;
	}

	/**
	 * Load all QR Code Generator
	 * Stripslashes on DB return values.
	 */
	private function load_all()
	{
		$settingsData = get_option(WPKQCG_QRCODE_GENERATOR_DB);

		if (!empty($settingsData))
		{
			$kayaQRCodeGenerator = stripslashes_deep($settingsData);
			$this->id = WPKQCG_QRCODE_GENERATOR_DB;
			$data_attributes = stripslashes_deep(unserialize(base64_decode($kayaQRCodeGenerator), array('allowed_classes' => false)));

			if (empty($data_attributes) || !is_array($data_attributes)) return '';

			if (!isset($this->data))
				$this->data = new stdClass();

			foreach ($data_attributes as $i_attr => $i_val)
			{
				$attribute = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $i_attr);
				$value = sanitize_text_field($i_val);

				$this->data->{$attribute} = $value;
			}
			$this->new = false;
		}
	}
}
