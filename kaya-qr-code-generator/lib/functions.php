<?php

/**
 * Kaya QR Code Generator - Main Functions.
 * Functions for displaying QR Code image.
 */

if (!defined('ABSPATH'))
{
	exit; // Exit if accessed directly
}

/**
 * Global boolean $wpkqcg_qrcode_isDisplayed, true if a qrcode is about to be displayed.
 * Used to a better management and lighter loading of scripts and resources.
 *
 * @since 1.1.1
 */
global $wpkqcg_qrcode_isDisplayed;

/**
 * Displays QR Code structure.
 *
 * @param array	$p_qrcodeValues QR Code form fields values.
 * @param array	$p_widgetArgs Arguments from the widget.
 *
 * @return string
 */
function wpkqcg_doDisplayQRCode($p_qrcodeValues, $p_widgetArgs = array())
{
	global $wpkqcg_qrcode_isDisplayed;
	$wpkqcg_qrcode_isDisplayed = true;

	// set QR Code img ID
	$qrcodeUniqueID	= wp_rand(0, 99) . uniqid() . wp_rand(0, 99);
	$qrcodeImgID	= esc_attr('wpkqcg_qrcode_outputimg_' . $qrcodeUniqueID);

	// prepare QR Code values
	$qrcodeTitle		= (!empty($p_qrcodeValues['title'])) ? esc_html($p_qrcodeValues['title']) : '';						// QR Code title
	$qrcodeTitleAlign	= (!empty($p_qrcodeValues['title_align'])) ? esc_attr($p_qrcodeValues['title_align']) : '';			// Horizontal alignment of the QR Code title
	$qrcodeTitleLevel	= (!empty($p_qrcodeValues['title_level'])) ? esc_attr($p_qrcodeValues['title_level']) : '';			// Heading level of the QR Code title
	$qrcodeContent		= (!empty($p_qrcodeValues['content'])) ? esc_attr($p_qrcodeValues['content']) : '';					// Content to encode in QR Code
	$qrcodeAnchor		= (!empty($p_qrcodeValues['anchor'])) ? esc_attr($p_qrcodeValues['anchor']) : '';					// Anchor link added to the automatic current page url
	$qrcodeQueryString	= (!empty($p_qrcodeValues['querystring'])) ? esc_attr($p_qrcodeValues['querystring']) : '';			// Query String added to the automatic current page url
	$qrcodeEccLevel		= (!empty($p_qrcodeValues['ecclevel'])) ? esc_attr($p_qrcodeValues['ecclevel']) : '';				// QR Code information repetition level
	$qrcodeURL			= (!empty($p_qrcodeValues['url'])) ? esc_attr($p_qrcodeValues['url']) : '';							// QR Code image clickable link
	$qrcodeNewWindow	= (!empty($p_qrcodeValues['new_window'])) ? esc_attr($p_qrcodeValues['new_window']) : '';			// Open link in a new window
	$qrcodeContentURL	= (!empty($p_qrcodeValues['content_url'])) ? esc_attr($p_qrcodeValues['content_url']) : '';			// Use content or automatic current page URL as clickable link
	$qrcodeCssShadow	= (!empty($p_qrcodeValues['css_shadow'])) ? esc_attr($p_qrcodeValues['css_shadow']) : '';			// Add shadows to QR Code image
	$qrcodeNoCss		= (!empty($p_qrcodeValues['no_css'])) ? esc_attr($p_qrcodeValues['no_css']) : '';					// Remove plugin style from QR Code image
	$qrcodeAlign		= (!empty($p_qrcodeValues['align'])) ? esc_attr($p_qrcodeValues['align']) : '';						// Horizontal alignment of the QR Code image
	$qrcodeSize			= (!empty($p_qrcodeValues['size'])) ? esc_attr($p_qrcodeValues['size']) : '';						// Size in pixel of the QR Code image
	$qrcodeBorder		= (!empty($p_qrcodeValues['border'])) ? esc_attr($p_qrcodeValues['border']) : '4';					// Border level of the QR Code image
	$qrcodeColor		= (!empty($p_qrcodeValues['color'])) ? esc_attr($p_qrcodeValues['color']) : '';						// Hexadecimal color code of the QR Code image patterns
	$qrcodeBgColor		= (!empty($p_qrcodeValues['bgcolor'])) ? esc_attr($p_qrcodeValues['bgcolor']) : '';					// Hexadecimal color code of the QR Code image background
	$qrcodeAlt			= (!empty($p_qrcodeValues['alt'])) ? esc_attr($p_qrcodeValues['alt']) : 'QR Code';					// Image alternate text
	$qrcodeDlButton		= (!empty($p_qrcodeValues['download_button'])) ? esc_attr($p_qrcodeValues['download_button']) : '';	// Add button to download QR Code image
	$qrcodeDlText		= (!empty($p_qrcodeValues['download_text'])) ? esc_html($p_qrcodeValues['download_text']) : '';		// Download button text
	$qrcodeDlAlign		= (!empty($p_qrcodeValues['download_align'])) ? esc_attr($p_qrcodeValues['download_align']) : '';	// Horizontal alignment of the download button


	// set content as current page url
	if (empty($qrcodeContent))
	{
		$request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';

		// Detection of fallback during an AJAX call (e.g., Ninja Forms)
		if ((defined('DOING_AJAX') && DOING_AJAX) || (!empty($request_uri) && strpos($request_uri, 'admin-ajax.php') !== false))
		{
			if (!empty($_SERVER['HTTP_REFERER']))
			{
				// Cleaning of the received original URL
				$qrcodeContent = esc_url_raw(wp_unslash($_SERVER['HTTP_REFERER']));
			}
			else
			{
				// Security in case the referrer is blocked by the browser
				$qrcodeContent = home_url('/');
			}
		}
		else
		{
			// NORMAL OPERATION (Page loaded directly)
			$scheme			= is_ssl() ? 'https://' : 'http://';
			$http_host		= isset($_SERVER['HTTP_HOST']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'])) : '';
			$current_url	= !empty($http_host) ? $scheme . $http_host . $request_uri : home_url($request_uri);
			$qrcodeContent	= esc_attr(esc_url($current_url));
		}

		// Adding query strings and global anchors
		$qrcodeContent .= (!empty($qrcodeQueryString)) ? esc_attr((strpos($qrcodeContent, '?') === false ? '?' : '&') . $qrcodeQueryString) : '';
		$qrcodeContent .= (!empty($qrcodeAnchor)) ? esc_attr('#' . $qrcodeAnchor) : '';
	}

	// get QR Code URL for image link (raw unescaped value first for accurate scheme inspection)
	$qrcodeLinkRaw = '';
	if (!empty($p_qrcodeValues['url']))
	{
		$qrcodeLinkRaw = trim((string) $p_qrcodeValues['url'], " \n\r\t\v\x00");
	}
	elseif (!empty($qrcodeContentURL))
	{
		// Decode entities from $qrcodeContent to inspect the real underlying URI
		$qrcodeLinkRaw = trim(html_entity_decode($qrcodeContent, ENT_QUOTES, 'UTF-8'), " \n\r\t\v\x00");
	}

	// set QR Code image link sanitized and escaped
	$qrcodeLinkToDisplay = '';
	if (!empty($qrcodeLinkRaw))
	{
		// Decode HTML entities and strip ASCII control chars / whitespace that browsers ignore inside URI schemes (e.g. \x00-\x20, \x7F)
		$normalizedLink = html_entity_decode($qrcodeLinkRaw, ENT_QUOTES, 'UTF-8');
		$normalizedLink = preg_replace('/[\x00-\x20\x7F]+/', '', $normalizedLink);

		// Allow relative URLs starting with / ? or # (but never protocol-relative //)
		if (preg_match('/^(\/(?!\/)|\?|#)/', $normalizedLink))
		{
			$qrcodeLinkToDisplay = esc_attr(esc_url($qrcodeLinkRaw));
		}
		elseif (preg_match('/^([a-z][a-z0-9+.-]*):/i', $normalizedLink, $schemeMatch))
		{
			$scheme = strtolower($schemeMatch[1]);

			// Strictly block executable / dangerous URI schemes after full normalization
			$blockedSchemes = array(
				'javascript',
				'vbscript',
				'livescript',
				'mocha',
				'data',
				'feed',
				'blob',
				'file',
				'filesystem',
				'about',
				'jar',
			);

			if (!in_array($scheme, $blockedSchemes, true))
			{
				// Use esc_url() with a dynamic allowlist containing the validated custom scheme
				$allowedProtocols    = array_unique(array_merge(wp_allowed_protocols(), array($scheme)));
				$qrcodeLinkToDisplay = esc_attr(esc_url($qrcodeLinkRaw, $allowedProtocols));
			}
		}
	}

	// set the title alignment
	$qrcodeTitleInlineAlign = '';
	if ($qrcodeTitleAlign == 'alignleft')
	{
		$qrcodeTitleInlineAlign = 'text-align: left;';
	}
	else if ($qrcodeTitleAlign == 'alignright')
	{
		$qrcodeTitleInlineAlign = 'text-align: right;';
	}
	else if ($qrcodeTitleAlign == 'aligncenter')
	{
		$qrcodeTitleInlineAlign = 'text-align: center;';
	}

	// set the title heading level
	$qrcodeTitleInlineLevel = 'h2';
	if ($qrcodeTitleLevel && is_numeric(intval($qrcodeTitleLevel)))
	{
		$qrcodeTitleInlineLevel = 'h' . intval($qrcodeTitleLevel);
	}

	// set QR Code image style
	$qrcodeCssInlineBasic = 'width: auto; height: auto; max-width: 100%;';
	$qrcodeCssInlineShadow = (!empty($qrcodeCssShadow)) ? ' box-shadow: 2px 2px 10px #4A4242;' : '';

	// set QR Code image alignment
	$qrcodeCssInlineAlign = '';
	$qrcodeLinkCssInlineAlign = 'display: table; width: auto; height: auto; max-width: 100%;';
	$qrcodeClearBlock = '<div style="clear: none;"></div>';
	if ($qrcodeAlign == 'alignleft')
	{
		$qrcodeCssInlineAlign		= ' display: block; float: left; margin-right: 1.5em;';
		$qrcodeLinkCssInlineAlign	= 'display: block; float: left; width: auto; height: auto; max-width: 100%;';
		$qrcodeClearBlock			= '<div style="clear: left;"></div>';
	}
	else if ($qrcodeAlign == 'alignright')
	{
		$qrcodeCssInlineAlign		= ' display: block; float: right; margin-left: 1.5em;';
		$qrcodeLinkCssInlineAlign	= 'display: block; float: right; width: auto; height: auto; max-width: 100%;';
		$qrcodeClearBlock			= '<div style="clear: right;"></div>';
	}
	else if ($qrcodeAlign == 'aligncenter')
	{
		$qrcodeCssInlineAlign		= ' clear: both; display: block; margin-left: auto; margin-right: auto;';
		$qrcodeLinkCssInlineAlign	= 'display: table; width: auto; height: auto; max-width: 100%; margin-left: auto; margin-right: auto;';
		$qrcodeClearBlock			= '<div style="clear: both;"></div>';
	}

	// include the WPKQCG_qrcode_generator class
	require_once(WPKQCG_PLUGIN_PATH . 'lib/class.crud_qrcode_generator.php');
	// init WPKQCG_qrcode_generator object
	$kayaQRCodeGenerator = new WPKQCG_qrcode_generator();

	// Get default QR Code image color
	if (empty($qrcodeColor))
	{
		$qrcodeColor = isset($kayaQRCodeGenerator->data->_shortcode_assistant_image_defaultColor) ? $kayaQRCodeGenerator->data->_shortcode_assistant_image_defaultColor : '#000000';
		$qrcodeColor = str_replace('"', '', $qrcodeColor);
		$qrcodeColor = str_replace("'", "", $qrcodeColor);
		$qrcodeColor = ltrim($qrcodeColor, '#');
		$qrcodeColor = (ctype_xdigit($qrcodeColor)) ? '#' . $qrcodeColor : '000000';
		$qrcodeColor = sanitize_text_field($qrcodeColor);
	}

	// Get default QR Code image background color
	if (empty($qrcodeBgColor))
	{
		$qrcodeBgColor = isset($kayaQRCodeGenerator->data->_shortcode_assistant_image_defaultBGColor) ? $kayaQRCodeGenerator->data->_shortcode_assistant_image_defaultBGColor : '#FFFFFF';
		$qrcodeBgColor = str_replace('"', '', $qrcodeBgColor);
		$qrcodeBgColor = str_replace("'", "", $qrcodeBgColor);
		$qrcodeBgColor = ltrim($qrcodeBgColor, '#');
		$qrcodeBgColor = (ctype_xdigit($qrcodeBgColor)) ? '#' . $qrcodeBgColor : 'FFFFFF';
		$qrcodeBgColor = sanitize_text_field($qrcodeBgColor);
	}

	// QR Code structure to display
	$output = '<!-- START Kaya QR Code Generator -->';
	$output .= '<div class="wpkqcg_qrcode_wrapper">';
	$output .= '<input type="hidden" id="' . $qrcodeImgID . '_ecclevel" value="' . $qrcodeEccLevel . '" />';
	$output .= '<input type="hidden" id="' . $qrcodeImgID . '_size" value="' . $qrcodeSize . '" />';
	$output .= '<input type="hidden" id="' . $qrcodeImgID . '_border" value="' . $qrcodeBorder . '" />';
	$output .= '<input type="hidden" id="' . $qrcodeImgID . '_color" value="' . $qrcodeColor . '" />';
	$output .= '<input type="hidden" id="' . $qrcodeImgID . '_bgcolor" value="' . $qrcodeBgColor . '" />';
	$output .= '<input type="hidden" id="' . $qrcodeImgID . '_content" value="' . $qrcodeContent . '" />';

	// set the title
	if (!empty($qrcodeTitle) && empty($p_widgetArgs))
	{
		$output .= '<' . $qrcodeTitleInlineLevel . ' style="' . $qrcodeTitleInlineAlign . '">' . $qrcodeTitle . '</' . $qrcodeTitleInlineLevel . '>'; // shortcode title
	}
	elseif (!empty($qrcodeTitle) && !empty($p_widgetArgs) && !empty($p_widgetArgs['before_title']) && !empty($p_widgetArgs['after_title']))
	{
		if (strpos($p_widgetArgs['before_title'], '>') !== false)
		{
			$p_widgetArgs['before_title'] = str_replace('>', ' style="' . $qrcodeTitleInlineAlign . '">', $p_widgetArgs['before_title']);
			$p_widgetArgs['before_title'] = preg_replace('/<h[1-6](\s|>)/i', '<' . $qrcodeTitleInlineLevel . '$1', $p_widgetArgs['before_title']);
			$p_widgetArgs['after_title'] = preg_replace('/<\/h[1-6]>/i', '</' . $qrcodeTitleInlineLevel . '>', $p_widgetArgs['after_title']);
		}
		$output .= $p_widgetArgs['before_title'] . $qrcodeTitle . $p_widgetArgs['after_title']; // widget title
	}

	// surround with a link to the URL
	if (!empty($qrcodeLinkToDisplay))
	{
		$output .= '<a href="' . $qrcodeLinkToDisplay . '"';
		$output .= ' style="' . $qrcodeLinkCssInlineAlign . '" ';
		if (!empty($qrcodeNewWindow))
		{
			$output .= ' target="_blank" rel="noopener noreferrer"'; // open in new window, rel="noopener noreferrer" improves security.
		}
		$output .= '>';
	}

	// set QR Code image structure
	$output .= '<img src="" id="' . $qrcodeImgID . '" alt="' . $qrcodeAlt . '" class="wpkqcg_qrcode"';

	// Adding data attributes for the fallback mechanism
	$output .= ' data-ecclevel="' . $qrcodeEccLevel . '"';
	$output .= ' data-size="' . $qrcodeSize . '"';
	$output .= ' data-border="' . $qrcodeBorder . '"';
	$output .= ' data-color="' . $qrcodeColor . '"';
	$output .= ' data-bgcolor="' . $qrcodeBgColor . '"';
	$output .= ' data-content="' . $qrcodeContent . '"';

	// Adding style to QR Code image
	if (empty($qrcodeNoCss))
	{
		$output .= ' style="' . $qrcodeCssInlineBasic . $qrcodeCssInlineShadow . $qrcodeCssInlineAlign . '"';
	}
	$output .= ' >';

	// close the link
	if (!empty($qrcodeLinkToDisplay))
	{
		$output .= '</a>';
	}

	$output .= $qrcodeClearBlock;

	// Add QR Code download button
	if (!empty($qrcodeDlButton))
	{
		// set the button alignment
		$qrcodeButtonInlineAlign = 'margin-top: 10px;';
		if ($qrcodeDlAlign == 'alignleft')
		{
			$qrcodeButtonInlineAlign .= 'display: block; float: left; margin-right: 1.5em;';
		}
		else if ($qrcodeDlAlign == 'alignright')
		{
			$qrcodeButtonInlineAlign .= 'display: block; float: right; margin-left: 1.5em;';
		}
		else if ($qrcodeDlAlign == 'aligncenter')
		{
			$qrcodeButtonInlineAlign .= 'clear: both; display: block; margin-left: auto; margin-right: auto;';
		}
		$output .= '<button type="button" 
				style="' . $qrcodeButtonInlineAlign . '" 
				onclick="wpkqcg_qrcode_download(\'' . $qrcodeUniqueID . '\');" 
				id="wpkqcg_qrcode_download_button_' . $qrcodeUniqueID . '" class="wpkqcg_button button">'
			. (!empty($qrcodeDlText) ? $qrcodeDlText : esc_html__('Download QR Code', 'kaya-qr-code-generator')) .
			'</button>';
	}

	$output .= '</div>';
	$output .= '<!-- END Kaya QR Code Generator -->';

	return $output;
}

/**
 * Register Public front scripts in footer.
 * Required for qrcode generation and display.
 *
 * @since 1.5.0
 */
function wpkqcg_registerFrontScripts()
{
	global $wpkqcg_qrcode_isDisplayed;
	if ($wpkqcg_qrcode_isDisplayed)
	{
		// wp_enqueue_script('wpkqcg-asset', WPKQCG_PLUGIN_URL . 'assets/qrcode-v2.min.js', array(), WPKQCG_VERSION, true);
		// wp_enqueue_script('wpkqcg-pkg', WPKQCG_PLUGIN_URL . 'js/wpkqcg-pkg.min.js', array(), WPKQCG_VERSION, true);
		// wp_enqueue_script('wpkqcg-display', WPKQCG_PLUGIN_URL . 'js/wpkqcg-display.min.js', array('jquery'), WPKQCG_VERSION, true);
		wp_enqueue_script('wpkqcg-display');
	}
}
add_action('wp_footer', 'wpkqcg_registerFrontScripts');
