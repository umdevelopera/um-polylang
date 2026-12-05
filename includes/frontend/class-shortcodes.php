<?php
/**
 * Class um_ext\um_polylang\frontend\Shortcodes
 *
 * @package um_ext\um_polylang\frontend
 */

namespace um_ext\um_polylang\frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Add shortcodes.
 *
 * Get an instance this way: UM()->Polylang()->frontend()->shortcodes()
 *
 * @package um_ext\um_polylang\frontend
 */
class Shortcodes {

	const DEFAULTS = array(
		'layout'                 => 'horizontal',
		'show_flags'             => 1,
		'show_labels'            => 'names',
		'hide_current'           => 0,
		'hide_if_no_translation' => 0,
	);

	/**
	 * Class constructor.
	 */
	public function __construct() {
		add_shortcode( 'um_pll_switcher', array( $this, 'um_pll_switcher' ) );
	}

	/**
	 * Displays a language switcher.
	 *
	 * Shortcode: [um_pll_switcher]
	 *
	 * @since 1.3.4 The legacy `PLL_Switcher` class has been replaced with the `pll_the_languages` function.
	 *
	 * @link https://polylang.pro/documentation/support/developers/function-reference/#pll_the_languages
	 *
	 * @param array $atts {
	 *     Optional switcher settings.
	 *
	 *     @type string $layout                 Layout of the switcher. Possible values are `horizontal`, `vertical`,
	 *                                           `dropdown` and `select`. Default is `vertical`.
	 *     @type bool   $show_flags             Display the flags or not. Default is `false`.
	 *     @type string $show_labels            Display the labels. Possible values are an empty string (no labels),
	 *                                           `names` (language names), `codes` (languages codes). Default is `names`.
	 *     @type bool   $hide_current           Hide the current language. Default is `false`.
	 *     @type bool   $hide_if_no_translation Hide languages that don't have translations. Default is `false`.
	 * }
	 * @return string The html markup of the language switcher.
	 */
	public function um_pll_switcher( $atts, $output = '' ) {
		$args = shortcode_atts( self::DEFAULTS, $atts );

		$args['echo'] = false;
		$args['raw']  = false;

		// fix for compatibility with old attributes.
		if ( empty( $atts['layout'] ) ) {
			if ( ! empty( $atts['dropdown'] ) ) {
				$args['layout'] = 'dropdown';
			} elseif ( ! empty( $atts['item_display'] ) ) {
				$args['layout'] = 'inline' === $atts['item_display'] ? 'horizontal' : 'vertical';
			}
		}
		if ( empty( $atts['show_labels'] ) ) {
			if ( isset( $atts['show_names'] ) && empty( $atts['show_names'] ) ) {
				$args['show_labels'] = '';
			} elseif ( ! empty( $atts['display_names_as'] ) ) {
				$args['show_labels'] = 'slug' === $atts['display_names_as'] ? 'codes' : 'names';
			}
		}

		if ( function_exists( 'pll_enqueue_style' ) ) {
			pll_enqueue_style( 'language-switcher' );
			pll_enqueue_script( 'language-switcher', array(), array( 'in_footer' => true ) );
		}

		if ( function_exists( 'pll_the_languages' ) ) {
			$output = '<div class="um-pll-switcher">' . pll_the_languages( $args ) . '</div>';
		}
		return $output;
	}
}
