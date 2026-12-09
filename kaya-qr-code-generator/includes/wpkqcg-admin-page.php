<?php

/**
 * Kaya QR Code Generator - Admin Page.
 * Displays the admin plugin page.
 *
 * @since 1.4.1
 */

if (!defined('ABSPATH'))
{
	exit; // Exit if accessed directly
}

if (!is_admin())
{
	exit; // Exit if accessed outside dashboard
}

/**
 * Display QR Code Generator Page.
 */
function wpkqcg_admin_doOptionPage()
{
	if (!current_user_can('manage_options'))
	{
		wp_die(
			'<p>' . esc_html__('Sorry, you are not allowed to access this page.', 'kaya-qr-code-generator') . '</p>',
			403
		);
	}

	$wpkqcg_footer = sprintf(/* translators: 1: Plugin Name 2: Plugin Version */__('%1$s - Version %2$s', 'kaya-qr-code-generator'), 'Kaya QR Code Generator', WPKQCG_VERSION);
?>
	<div class="ks-wp-dashboard-page-container">
		<div class="ks-wp-dashboard-page-row">

			<div class="ks-wp-dashboard-page-header">
				<div class="ks-wp-dashboard-page-header-title">
					<h1>Kaya QR Code Generator</h1>
				</div>
			</div>

			<div class="ks-wp-dashboard-page-content">


				<!-- TABS -->
				<nav class="ks-wp-dashboard-page-content-card-full ks-wp-dashboard-page-tabs" aria-label="<?php esc_attr_e('Plugin sections', 'kaya-qr-code-generator'); ?>">

					<button
						type="button"
						class="ks-wp-dashboard-page-tab is-active"
						id="wpkqcg-tab-overview"
						aria-controls="wpkqcg-panel-overview"
						aria-selected="true"
						data-tab="overview">
						<?php esc_html_e('Overview', 'kaya-qr-code-generator'); ?>
					</button>

					<button
						type="button"
						class="ks-wp-dashboard-page-tab"
						id="wpkqcg-tab-generator"
						aria-controls="wpkqcg-panel-generator"
						aria-selected="false"
						data-tab="generator">
						<?php esc_html_e('Shortcode generator', 'kaya-qr-code-generator'); ?>
					</button>

					<button
						type="button"
						class="ks-wp-dashboard-page-tab"
						id="wpkqcg-tab-settings"
						aria-controls="wpkqcg-panel-settings"
						aria-selected="false"
						data-tab="settings">
						<?php esc_html_e('Settings', 'kaya-qr-code-generator'); ?>
					</button>

				</nav>


				<!-- OVERVIEW -->
				<div
					id="wpkqcg-panel-overview"
					class="ks-wp-dashboard-page-tab-panel is-active"
					role="tabpanel"
					aria-labelledby="wpkqcg-tab-overview">

					<div class="ks-wp-dashboard-page-header-intro">

						<h2><?php esc_html_e('QR Code Generator', 'kaya-qr-code-generator'); ?></h2>

						<p>
							<?php esc_html_e('Create and display QR codes in your WordPress content using shortcodes, the built-in Gutenberg block or widgets.', 'kaya-qr-code-generator'); ?>
						</p>

						<p>
							<?php esc_html_e('You can write a shortcode manually, use the Shortcode generator to create one without having to remember its options, or add a QR code directly with the Gutenberg block.', 'kaya-qr-code-generator'); ?>
						</p>

						<p>
							<?php esc_html_e('The Shortcode generator is also available directly in supported WordPress editors, so you can create a QR code where you are already working.', 'kaya-qr-code-generator'); ?>
						</p>

					</div>

					<div class="ks-wp-dashboard-page-content-grid">

						<div class="ks-wp-dashboard-page-content-card ks-wp-dashboard-page-content-card-full">

							<h2 class="ks-wp-dashboard-page-content-card-title">
								<?php esc_html_e('Shortcode examples', 'kaya-qr-code-generator'); ?>
							</h2>

							<p class="ks-wp-dashboard-page-content-card-description">
								<?php esc_html_e('There are two shortcodes available, depending on whether the QR code content is static or generated dynamically.', 'kaya-qr-code-generator'); ?>
							</p>

							<div class="ks-wp-dashboard-page-shortcode-examples">

								<div class="ks-wp-dashboard-page-shortcode-example">

									<div class="ks-wp-dashboard-page-shortcode-example-header">
										<h3>
											<?php esc_html_e('Static content', 'kaya-qr-code-generator'); ?>
										</h3>
										<span class="ks-wp-dashboard-page-shortcode-example-tag">
											kaya_qrcode
										</span>
									</div>

									<p>
										<?php esc_html_e('Use this shortcode when the QR code content is entered directly in the shortcode. If no content is specified, the URL of the current page is used automatically.', 'kaya-qr-code-generator'); ?>
									</p>

									<div class="ks-wp-dashboard-page-shortcode-example-code">
										<code>[kaya_qrcode]</code>
										<span>
											<?php esc_html_e('Uses the current page URL as QR code content.', 'kaya-qr-code-generator'); ?>
										</span>
									</div>

									<div class="ks-wp-dashboard-page-shortcode-example-code">
										<code>[kaya_qrcode content="https://example.com"]</code>
										<span>
											<?php esc_html_e('Encodes the specified text, URL or other content.', 'kaya-qr-code-generator'); ?>
										</span>
									</div>

								</div>

								<div class="ks-wp-dashboard-page-shortcode-example">

									<div class="ks-wp-dashboard-page-shortcode-example-header">
										<h3>
											<?php esc_html_e('Dynamic content', 'kaya-qr-code-generator'); ?>
										</h3>
										<span class="ks-wp-dashboard-page-shortcode-example-tag">
											kaya_qrcode_dynamic
										</span>
									</div>

									<p>
										<?php esc_html_e('Use this shortcode when the QR code content comes from another shortcode. The content between the opening and closing tags is processed before generating the QR code.', 'kaya-qr-code-generator'); ?>
									</p>

									<div class="ks-wp-dashboard-page-shortcode-example-code">
										<code>[kaya_qrcode_dynamic][another_shortcode_content][/kaya_qrcode_dynamic]</code>
										<span>
											<?php esc_html_e('Encodes the content generated by another shortcode.', 'kaya-qr-code-generator'); ?>
										</span>
									</div>

								</div>

							</div>

							<p class="ks-wp-dashboard-page-content-card-note">
								<?php esc_html_e('Additional options can be added to either shortcode. Use the Shortcode generator to create them without having to write the options manually.', 'kaya-qr-code-generator'); ?>
							</p>

						</div>

					</div>

				</div>



				<!-- GENERATOR -->
				<div
					id="wpkqcg-panel-generator"
					class="ks-wp-dashboard-page-tab-panel"
					role="tabpanel"
					aria-labelledby="wpkqcg-tab-generator"
					hidden>

					<div class="ks-wp-dashboard-page-header-intro">

						<h2><?php esc_html_e('Shortcode generator', 'kaya-qr-code-generator'); ?></h2>

						<p>
							<?php esc_html_e('Create a QR code shortcode without manually entering its options.', 'kaya-qr-code-generator'); ?>
						</p>

						<p>
							<?php esc_html_e('Choose the settings you need below. The shortcode and QR code preview will update automatically.', 'kaya-qr-code-generator'); ?>
						</p>

						<div class="ks-wp-dashboard-page-info">
							<p>
								<strong><?php esc_html_e('This is a shortcode creation tool, not a plugin setting.', 'kaya-qr-code-generator'); ?></strong>
								<?php esc_html_e('You can also use the generator directly in supported WordPress editors.', 'kaya-qr-code-generator'); ?>
							</p>
						</div>

					</div>

					<div class="ks-wp-dashboard-page-content-grid">

						<div class="ks-wp-dashboard-page-content-card ks-wp-dashboard-page-content-card-full">

							<h2 class="ks-wp-dashboard-page-content-card-title">
								<?php esc_html_e('QR Code generator', 'kaya-qr-code-generator'); ?>
							</h2>

							<?php
							// get form fields and default values
							$formFieldsHTML = WPKQCG_Forms_QRCode::display_form_fields_options();
							$formFieldsDefaultValues = WPKQCG_Forms_QRCode::get_fields_default_value();

							// shortcode preparation
							$shortcodeGenerated = '[kaya_qrcode]';

							// img preview preparation
							$currentPostID			= false;
							$currentPostPermalink	= '';
							$currentAdminURL		= admin_url('admin.php?page=' . WPKQCG_Admin_Dashboard::$_pageSlug);
							$formFieldsValidated	= WPKQCG_Forms_QRCode::validate_fields($formFieldsDefaultValues);

							?>

							<div class="ks-wp-dashboard-page-settings-preview">
								<div class="ks-wp-dashboard-page-settings-section-header">
									<h3><?php esc_html_e('Generated shortcode', 'kaya-qr-code-generator'); ?></h3>
									<p>
										<?php esc_html_e('Shortcode generated from the current settings.', 'kaya-qr-code-generator'); ?>
									</p>
								</div>

								<input type="hidden" id="wpkqcg_shortcode_generator_sc_name" value="kaya_qrcode" />
								<input type="hidden" id="wpkqcg_shortcode_generator_sc_name_dynamic" value="kaya_qrcode_dynamic" />
								<input type="hidden" id="wpkqcg_shortcode_generator_fields_default" value="<?php echo esc_attr(wp_json_encode($formFieldsDefaultValues)); ?>" />

								<div class="ks-wp-dashboard-page-generated-shortcode">
									<code id="wpkqcg_shortcode_generator_display"><?php echo esc_html($shortcodeGenerated); ?></code>
									<button
										type="button"
										class="ks-wp-dashboard-page-generated-shortcode-copy"
										id="wpkqcg_shortcode_generator_copy"
										data-copy-text="<?php esc_attr_e('Copy', 'kaya-qr-code-generator'); ?>"
										data-copied-text="<?php esc_attr_e('Copied', 'kaya-qr-code-generator'); ?>"
										aria-label="<?php esc_attr_e('Copy shortcode', 'kaya-qr-code-generator'); ?>">
										<?php esc_html_e('Copy', 'kaya-qr-code-generator'); ?>
									</button>
								</div>

								<script>
									document.addEventListener('DOMContentLoaded', function() {
										const copyButton = document.getElementById('wpkqcg_shortcode_generator_copy');
										const shortcodeDisplay = document.getElementById('wpkqcg_shortcode_generator_display');

										if (!copyButton || !shortcodeDisplay) {
											return;
										}

										copyButton.addEventListener('click', function() {
											const shortcode = shortcodeDisplay.textContent;
											const copyText = copyButton.getAttribute('data-copy-text');
											const copiedText = copyButton.getAttribute('data-copied-text');

											if (!shortcode) {
												return;
											}

											navigator.clipboard.writeText(shortcode).then(function() {
												copyButton.textContent = copiedText;

												window.setTimeout(function() {
													copyButton.textContent = copyText;
												}, 1500);
											});
										});
									});
								</script>
							</div>

							<div class="ks-wp-dashboard-page-settings-preview">
								<div class="ks-wp-dashboard-page-settings-section-header">
									<h3><?php esc_html_e('QR code preview', 'kaya-qr-code-generator'); ?></h3>
									<p>
										<?php esc_html_e('Preview generated from the current settings.', 'kaya-qr-code-generator'); ?>
									</p>
								</div>

								<input type="hidden" id="wpkqcg_shortcode_generator_content_post_id" value="<?php echo esc_attr((string) $currentPostID); ?>" />
								<input type="hidden" id="wpkqcg_shortcode_generator_content_url_admin" value="<?php echo esc_url($currentAdminURL); ?>" />
								<input type="hidden" id="wpkqcg_shortcode_generator_content_url_default" value="<?php echo esc_url($currentPostPermalink); ?>" />

								<div id="wpkqcg_shortcode_generator_preview_img">
									<div>
										<?php

										// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- QR code markup is escaped internally during generation.
										echo wpkqcg_doDisplayQRCode($formFieldsValidated);

										?>
									</div>
									<div>
										<button type="button" onclick="wpkqcg_qrcode_preview_download();" id="wpkqcg_shortcode_generator_preview_open" class="button button-secondary is-button is-default is-large">
											<?php esc_html_e('Download QR code', 'kaya-qr-code-generator'); ?>
										</button>
									</div>
								</div>

								<div id="wpkqcg_shortcode_generator_preview_permalink_alert" class="ks-wp-dashboard-page-generator-alert" style="display:none;">
									<?php esc_html_e('The QR code preview is not available on the plugin settings page when using the permalink as content.', 'kaya-qr-code-generator'); ?>
								</div>

								<div id="wpkqcg_shortcode_generator_preview_dynamic_alert" class="ks-wp-dashboard-page-generator-alert" style="display:none;">
									<?php esc_html_e('The QR code preview is not available with dynamic content.', 'kaya-qr-code-generator'); ?>
								</div>
							</div>

							<div class="ks-wp-dashboard-page-settings-section-header ks-wp-dashboard-page-settings-section-header-spaced">
								<h3><?php esc_html_e('Generator settings', 'kaya-qr-code-generator'); ?></h3>
								<p>
									<?php esc_html_e('Configure the options used to generate the shortcode.', 'kaya-qr-code-generator'); ?>
								</p>
							</div>

							<div class="ks-wp-dashboard-page-settings-fields">
								<?php

								// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Form fields and inline handlers are built and escaped in WPKQCG_Forms_QRCode::display_form_fields_options().
								echo $formFieldsHTML;

								?>
							</div>

						</div>


					</div>

				</div>


				<!-- SETTINGS -->
				<div
					id="wpkqcg-panel-settings"
					class="ks-wp-dashboard-page-tab-panel"
					role="tabpanel"
					aria-labelledby="wpkqcg-tab-settings"
					hidden>

					<div class="ks-wp-dashboard-page-header-intro">

						<h2><?php esc_html_e('QR Code Generator settings', 'kaya-qr-code-generator'); ?></h2>

						<p>
							<?php esc_html_e('Configure where the shortcode generator is available and set the default QR code colors.', 'kaya-qr-code-generator'); ?>
						</p>

					</div>

					<div class="ks-wp-dashboard-page-content-grid">

						<div class="ks-wp-dashboard-page-content-card ks-wp-dashboard-page-content-card-full">

							<h2 class="ks-wp-dashboard-page-content-card-title">
								<?php esc_html_e('Settings', 'kaya-qr-code-generator'); ?>
							</h2>

							<?php

							// include the WPKQCG_qrcode_generator class
							require_once(WPKQCG_PLUGIN_PATH . 'lib/class.crud_qrcode_generator.php');
							// init WPKQCG_qrcode_generator object
							$kayaQRCodeGenerator = new WPKQCG_qrcode_generator();

							// QR Code Generator variables texts
							$wpkqcg_textSave			= __('Save Changes', 'kaya-qr-code-generator');
							$wpkqcg_textReset			= __('Reset settings', 'kaya-qr-code-generator');
							$wpkqcg_textResetConfirm	= __('Do you want to delete the current settings?', 'kaya-qr-code-generator');

							?>

							<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

								<div class="ks-wp-dashboard-page-settings-section-header">
									<h3><?php esc_html_e('Shortcode generator availability', 'kaya-qr-code-generator'); ?></h3>
									<p>
										<?php esc_html_e('Configure where the shortcode generator is available in the WordPress administration.', 'kaya-qr-code-generator'); ?>
									</p>
								</div>

								<div class="ks-wp-dashboard-page-settings-fields">

									<h4><?php esc_html_e('Generator display', 'kaya-qr-code-generator'); ?></h4>

									<label><strong><?php esc_html_e('Display the shortcode generator for these user roles', 'kaya-qr-code-generator'); ?></strong></label>
									<div class="ks-wp-dashboard-page-roles">
										<?php
										$wpkqcg_customRoles = wpkqcg_admin_getUsersRoles();
										foreach ($wpkqcg_customRoles as $i_role) :
											$roleKey = sanitize_key($i_role['id']);
										?>
											<label for="wpkqcg_shortcode_assistant_to_<?php echo esc_attr($roleKey); ?>">
												<input
													id="wpkqcg_shortcode_assistant_to_<?php echo esc_attr($roleKey); ?>"
													name="wpkqcg[data][_shortcode_assistant_to_<?php echo esc_attr($roleKey); ?>]"
													value="1"
													type="checkbox"
													<?php checked(!empty($kayaQRCodeGenerator->data->{'_shortcode_assistant_to_' . $roleKey}), true); ?> />
												<?php echo esc_html(translate_user_role($i_role['name'])); ?>
											</label>
										<?php endforeach; ?>
									</div>

									<label><strong><?php esc_html_e('Display the shortcode generator for these post types', 'kaya-qr-code-generator'); ?></strong></label>
									<div class="ks-wp-dashboard-page-posts">
										<?php
										$wpkqcg_postTypes = wpkqcg_admin_getAllPostTypesAsList();
										unset($wpkqcg_postTypes['wpkqcg_admin_dashboard']);
										foreach ($wpkqcg_postTypes as $i_postTypeKey => $i_postTypeValue) :
											$postType_key = sanitize_key($i_postTypeKey);
											$postTypeObj  = get_post_type_object($postType_key);
											if (!$postTypeObj)
											{
												continue;
											}
										?>
											<label for="wpkqcg_shortcode_assistant_in_<?php echo esc_attr($postType_key); ?>">
												<input
													id="wpkqcg_shortcode_assistant_in_<?php echo esc_attr($postType_key); ?>"
													name="wpkqcg[data][_shortcode_assistant_in_<?php echo esc_attr($postType_key); ?>]"
													value="1"
													type="checkbox"
													<?php checked(!empty($kayaQRCodeGenerator->data->{'_shortcode_assistant_in_' . $postType_key}), true); ?> />
												<?php echo esc_html($postTypeObj->label); ?>
											</label>
										<?php endforeach; ?>
									</div>

									<label><strong><?php esc_html_e('Collapsed shortcode generator in editor', 'kaya-qr-code-generator'); ?></strong></label>
									<label for="wpkqcg_shortcode_assistant_light">
										<input
											id="wpkqcg_shortcode_assistant_light"
											name="wpkqcg[data][_shortcode_assistant_light]"
											value="1"
											type="checkbox"
											<?php checked(!empty($kayaQRCodeGenerator->data->{'_shortcode_assistant_light'}), true); ?> />
										<?php esc_html_e('Activate', 'kaya-qr-code-generator'); ?>
									</label>
									<p class="description">
										<?php esc_html_e('Display only the generated shortcode and QR code preview by default. The full generator can be shown or hidden with the toggle button.', 'kaya-qr-code-generator'); ?>
									</p>

									<h4><?php esc_html_e('Generator meta box', 'kaya-qr-code-generator'); ?></h4>

									<?php

									$current_context  = isset($kayaQRCodeGenerator->data->{'_shortcode_assistant_metabox_context'})
										? $kayaQRCodeGenerator->data->{'_shortcode_assistant_metabox_context'}
										: 'normal';

									$current_priority = isset($kayaQRCodeGenerator->data->{'_shortcode_assistant_metabox_priority'})
										? $kayaQRCodeGenerator->data->{'_shortcode_assistant_metabox_priority'}
										: 'high';

									?>

									<label for="wpkqcg_shortcode_assistant_metabox_context"><strong><?php esc_html_e('Meta box location', 'kaya-qr-code-generator'); ?></strong></label>
									<select id="wpkqcg_shortcode_assistant_metabox_context" name="wpkqcg[data][_shortcode_assistant_metabox_context]">
										<option value="normal" <?php selected($current_context, 'normal'); ?>><?php esc_html_e('Normal location', 'kaya-qr-code-generator'); ?></option>
										<option value="advanced" <?php selected($current_context, 'advanced'); ?>><?php esc_html_e('Advanced location', 'kaya-qr-code-generator'); ?></option>
									</select>
									<p class="description"><?php esc_html_e('Choose where the generator meta box is displayed in the editor.', 'kaya-qr-code-generator'); ?></p>

									<label for="wpkqcg_shortcode_assistant_metabox_priority"><strong><?php esc_html_e('Meta box priority', 'kaya-qr-code-generator'); ?></strong></label>
									<select id="wpkqcg_shortcode_assistant_metabox_priority" name="wpkqcg[data][_shortcode_assistant_metabox_priority]">
										<option value="high" <?php selected($current_priority, 'high'); ?>><?php esc_html_e('High priority', 'kaya-qr-code-generator'); ?></option>
										<option value="core" <?php selected($current_priority, 'core'); ?>><?php esc_html_e('Core priority', 'kaya-qr-code-generator'); ?></option>
										<option value="default" <?php selected($current_priority, 'default'); ?>><?php esc_html_e('Default priority', 'kaya-qr-code-generator'); ?></option>
										<option value="low" <?php selected($current_priority, 'low'); ?>><?php esc_html_e('Low priority', 'kaya-qr-code-generator'); ?></option>
									</select>
									<p class="description"><?php esc_html_e('Choose the display priority of the generator meta box in the editor.', 'kaya-qr-code-generator'); ?></p>

								</div>

								<div class="ks-wp-dashboard-page-settings-section-header ks-wp-dashboard-page-settings-section-header-spaced">
									<h3><?php esc_html_e('QR Code defaults', 'kaya-qr-code-generator'); ?></h3>
									<p>
										<?php esc_html_e('Set the default colors used when no colors are specified in a shortcode, block or widget.', 'kaya-qr-code-generator'); ?>
									</p>
								</div>

								<div class="ks-wp-dashboard-page-settings-fields">

									<h4><?php esc_html_e('Default colors', 'kaya-qr-code-generator'); ?></h4>

									<?php

									$default_color    = isset($kayaQRCodeGenerator->data->{'_shortcode_assistant_image_defaultColor'})
										? $kayaQRCodeGenerator->data->{'_shortcode_assistant_image_defaultColor'}
										: '#000000';

									$default_bg_color = isset($kayaQRCodeGenerator->data->{'_shortcode_assistant_image_defaultBGColor'})
										? $kayaQRCodeGenerator->data->{'_shortcode_assistant_image_defaultBGColor'}
										: '#FFFFFF';

									?>

									<label for="wpkqcg_shortcode_assistant_image_defaultColor"><strong><?php esc_html_e('Default QR Code color', 'kaya-qr-code-generator'); ?></strong></label>
									<input id="wpkqcg_shortcode_assistant_image_defaultColor" name="wpkqcg[data][_shortcode_assistant_image_defaultColor]" type="text" class="wp-kqcg-color-picker" value="<?php echo esc_attr($default_color); ?>" />
									<p class="description"><?php esc_html_e('Used when no QR Code color is specified in a shortcode, block or widget.', 'kaya-qr-code-generator'); ?></p>

									<label for="wpkqcg_shortcode_assistant_image_defaultBGColor"><strong><?php esc_html_e('Default background color', 'kaya-qr-code-generator'); ?></strong></label>
									<input id="wpkqcg_shortcode_assistant_image_defaultBGColor" name="wpkqcg[data][_shortcode_assistant_image_defaultBGColor]" type="text" class="wp-kqcg-color-picker" value="<?php echo esc_attr($default_bg_color); ?>" />
									<p class="description"><?php esc_html_e('Used when no background color is specified in a shortcode, block or widget.', 'kaya-qr-code-generator'); ?></p>

								</div>

								<?php

								wp_nonce_field(
									'wpkqcg_nonce_' . get_current_user_id(),
									'wpkqcg_nonce_edit_settings',
									true,
									true
								);

								?>

								<input type="hidden" name="action" value="wpkqcg_edit_settings">
								<input type="hidden" name="wpkqcg[id]" value="<?php echo esc_attr($kayaQRCodeGenerator->id); ?>" />

								<div class="ks-wp-dashboard-page-form-actions">

									<input
										class="ks-wp-dashboard-page-btn ks-wp-dashboard-page-btn-primary"
										type="submit"
										name="save_qr_code_generator"
										value="<?php echo esc_attr($wpkqcg_textSave); ?>" />

								</div>

							</form>

							<div class="ks-wp-dashboard-page-settings-danger">

								<div class="ks-wp-dashboard-page-settings-section-header">

									<h3>
										<?php esc_html_e('Reset settings', 'kaya-qr-code-generator'); ?>
									</h3>

									<p>
										<?php esc_html_e('Delete the current saved settings and restore the default configuration.', 'kaya-qr-code-generator'); ?>
									</p>

								</div>

								<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

									<?php

									wp_nonce_field(
										'wpkqcg_nonce_' . get_current_user_id(),
										'wpkqcg_nonce_delete_settings',
										true,
										true
									);

									?>

									<input type="hidden" name="action" value="wpkqcg_delete_settings">
									<input type="hidden" name="wpkqcg[id]" value="<?php echo esc_attr($kayaQRCodeGenerator->id); ?>" />

									<div class="ks-wp-dashboard-page-form-actions">

										<input
											class="ks-wp-dashboard-page-btn ks-wp-dashboard-page-btn-warning"
											type="submit"
											name="delete_qr_code_generator"
											value="<?php echo esc_attr($wpkqcg_textReset); ?>"
											onclick="return confirm('<?php echo esc_js($wpkqcg_textResetConfirm); ?>');" />
									</div>

								</form>

							</div>

						</div>
					</div>


				</div>

			</div>

			<div class="ks-wp-dashboard-page-sidebar">
				<?php
				if (is_file(plugin_dir_path(__FILE__) . 'wpkqcg-admin-page-sidebar.php'))
				{
					include_once plugin_dir_path(__FILE__) . 'wpkqcg-admin-page-sidebar.php';
					wpkqcg_admin_doPageSidebar();
				}
				if (is_file(plugin_dir_path(__FILE__) . 'kayastudio-admin-page-sidebar.php'))
				{
					include_once plugin_dir_path(__FILE__) . 'kayastudio-admin-page-sidebar.php';
					kayastudio_plugins_admin_doMainPageSidebar();
				}
				?>
			</div>

			<div class="ks-wp-dashboard-page-footer">
				<div class="ks-wp-dashboard-page-footer-version">
					<p><?php echo esc_html($wpkqcg_footer); ?></p>
				</div>
			</div>


		</div>
	</div>

<?php
}
