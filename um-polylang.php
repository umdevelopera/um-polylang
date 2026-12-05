<?php
/**
 * Plugin Name: Ultimate Member - Polylang
 * Plugin URI:  https://github.com/umdevelopera/um-polylang
 * Description: Integrates Ultimate Member with Polylang.
 * Author:      umdevelopera
 * Author URI:  https://github.com/umdevelopera
 * License:     GPLv3
 * License URI: http://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: um-polylang
 * Domain Path: /languages
 *
 * Requires Plugins: ultimate-member
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * UM version: 2.14.0
 * Version: 1.3.4
 *
 * @package um_ext\um_polylang
 */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/plugin.php';

$plugin_data = get_plugin_data( __FILE__, true, false );

define( 'UM_POLYLANG_URL', plugin_dir_url( __FILE__ ) );
define( 'UM_POLYLANG_PATH', plugin_dir_path( __FILE__ ) );
define( 'UM_POLYLANG_PLUGIN', plugin_basename( __FILE__ ) );
define( 'UM_POLYLANG_EXTENSION', $plugin_data['Name'] );
define( 'UM_POLYLANG_VERSION', $plugin_data['Version'] );
define( 'UM_POLYLANG_TEXTDOMAIN', 'um-polylang' );


// Activation script.
register_activation_hook(
	UM_POLYLANG_PLUGIN,
	function () {
		if ( function_exists( 'UM' ) && function_exists( 'pll_languages_list' ) ) {
			require_once 'includes/admin/class-pll.php';
			require_once 'includes/common/class-setup.php';
			if ( class_exists( 'um_ext\um_polylang\common\Setup' ) ) {
				$setup = new um_ext\um_polylang\common\Setup();
				$setup->run();
			}
		}
	}
);

// Check dependencies.
add_action(
	'init',
	function () {
		if ( ! function_exists( 'UM' ) || ! UM()->dependencies()->ultimatemember_active_check() ) {
			// Ultimate Member is not active.
			add_action(
				'admin_notices',
				function () {
					// translators: %s - plugin name.
					echo '<div class="error"><p>' . wp_kses_post( sprintf( __( 'The <strong>%s</strong> extension requires the Ultimate Member plugin to be activated to work properly. You can download it <a href="https://wordpress.org/plugins/ultimate-member">here</a>', 'um-polylang' ), UM_POLYLANG_EXTENSION ) ) . '</p></div>';
				}
			);
		} elseif ( ! defined( 'POLYLANG_VERSION' ) ) {
			// Polylang is not active.
			add_action(
				'admin_notices',
				function () {
					// translators: %s - plugin name.
					echo '<div class="error"><p>' . wp_kses_post( sprintf( __( 'The <strong>%s</strong> extension requires the Polylang plugin to be activated to work properly. You can download it <a href="https://wordpress.org/plugins/polylang/">here</a>', 'um-polylang' ), UM_POLYLANG_EXTENSION ) ) . '</p></div>';
				}
			);
		} else {
			require_once 'includes/class-um-polylang.php';
			UM()->set_class( 'Polylang', true );
		}
	},
	1
);
