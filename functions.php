<?php
/**
 * Theme functions and definitions
 *
 * @package HelloMoonBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_MOONBUILDER_VERSION', '1.0.1' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_moonbuilder_setup' ) ) {
	/**
	 * Set up theme support.
	 */
	function hello_moonbuilder_setup() {
		load_theme_textdomain( 'hello-moonbuilder', get_template_directory() . '/languages' );

		if ( is_admin() ) {
			hello_moonbuilder_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_moonbuilder_register_menus', true ) ) {
			register_nav_menus(
				[
					'menu-1' => esc_html__( 'Header', 'hello-moonbuilder' ),
					'menu-2' => esc_html__( 'Footer', 'hello-moonbuilder' ),
				]
			);
		}

		if ( apply_filters( 'hello_moonbuilder_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_moonbuilder_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );
			add_theme_support( 'wp-block-styles' );
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/theme.css' );
			add_theme_support(
				'custom-header',
				[
					'width'       => 1200,
					'height'      => 400,
					'flex-height' => true,
					'flex-width'  => true,
					'header-text' => false,
				]
			);
			add_theme_support(
				'custom-background',
				[
					'default-color' => 'ffffff',
				]
			);

			// WooCommerce support.
			if ( apply_filters( 'hello_moonbuilder_add_woocommerce_support', true ) ) {
				add_theme_support( 'woocommerce' );
				add_theme_support( 'wc-product-gallery-zoom' );
				add_theme_support( 'wc-product-gallery-lightbox' );
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_moonbuilder_setup' );

if ( ! function_exists( 'hello_moonbuilder_widgets_init' ) ) {
	/**
	 * Register widget area.
	 */
	function hello_moonbuilder_widgets_init() {
		register_sidebar(
			[
				'name'          => esc_html__( 'Footer Widgets', 'hello-moonbuilder' ),
				'id'            => 'sidebar-1',
				'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'hello-moonbuilder' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			]
		);
	}
}
add_action( 'widgets_init', 'hello_moonbuilder_widgets_init' );

if ( ! function_exists( 'hello_moonbuilder_register_block_features' ) ) {
	/**
	 * Register block styles and patterns.
	 */
	function hello_moonbuilder_register_block_features() {
		if ( function_exists( 'register_block_style' ) ) {
			register_block_style(
				'core/group',
				[
					'name'  => 'hello-moonbuilder-card',
					'label' => esc_html__( 'Card', 'hello-moonbuilder' ),
				]
			);
		}

		if ( function_exists( 'register_block_pattern' ) ) {
			register_block_pattern(
				'hello-moonbuilder/hero-banner',
				[
					'title'       => esc_html__( 'Hero Banner', 'hello-moonbuilder' ),
					'description' => esc_html__( 'A clean hero section with heading, text, and call-to-action button.', 'hello-moonbuilder' ),
					'categories'  => [ 'featured' ],
					'content'     => '<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"2rem","right":"2rem"}}},"layout":{"type":"constrained"}} --><div class="wp-block-group alignwide" style="padding-top:3rem;padding-right:2rem;padding-bottom:3rem;padding-left:2rem"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">' . esc_html__( 'Build Faster with MoonBuilder', 'hello-moonbuilder' ) . '</h1><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Create clean, responsive pages visually with zero bloat.', 'hello-moonbuilder' ) . '</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Get Started', 'hello-moonbuilder' ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->',
				]
			);
		}
	}
}
add_action( 'init', 'hello_moonbuilder_register_block_features' );

/**
 * Persist theme version in database for upgrade checks.
 */
function hello_moonbuilder_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_moonbuilder_theme_version';
	$theme_version_db          = get_option( $theme_version_option_name );

	if ( ! $theme_version_db || version_compare( $theme_version_db, HELLO_MOONBUILDER_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_MOONBUILDER_VERSION );
	}
}

if ( ! function_exists( 'hello_moonbuilder_scripts_styles' ) ) {
	/**
	 * Enqueue Theme Scripts & Styles.
	 */
	function hello_moonbuilder_scripts_styles() {
		if ( apply_filters( 'hello_moonbuilder_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-moonbuilder',
				get_template_directory_uri() . '/style.css',
				[],
				HELLO_MOONBUILDER_VERSION
			);
		}

		if ( apply_filters( 'hello_moonbuilder_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-moonbuilder-theme-style',
				get_template_directory_uri() . '/assets/css/theme.css',
				[ 'hello-moonbuilder' ],
				HELLO_MOONBUILDER_VERSION
			);
		}

		wp_enqueue_script(
			'hello-moonbuilder-navigation',
			get_template_directory_uri() . '/assets/js/navigation.js',
			[],
			HELLO_MOONBUILDER_VERSION,
			true
		);

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_moonbuilder_scripts_styles' );

if ( ! function_exists( 'hello_moonbuilder_content_width' ) ) {
	/**
	 * Set default content width.
	 */
	function hello_moonbuilder_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_moonbuilder_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_moonbuilder_content_width', 0 );

if ( ! function_exists( 'hello_moonbuilder_body_classes' ) ) {
	/**
	 * Add clean body classes for MoonBuilder compatibility.
	 */
	function hello_moonbuilder_body_classes( $classes ) {
		if ( is_singular() && class_exists( '\\MoonBuilder\\Admin\\BuilderScreen' ) ) {
			if ( \MoonBuilder\Admin\BuilderScreen::isBuiltWithMoonBuilder( get_the_ID() ) ) {
				$classes[] = 'moonbuilder-page';
			}
		}
		return $classes;
	}
}
add_filter( 'body_class', 'hello_moonbuilder_body_classes' );

if ( ! function_exists( 'hello_moonbuilder_display_header_footer' ) ) {
	/**
	 * Determine whether the default theme header/footer should render.
	 */
	function hello_moonbuilder_display_header_footer() {
		return (bool) apply_filters( 'hello_moonbuilder_header_footer', true );
	}
}

if ( ! function_exists( 'hello_moonbuilder_has_moonbuilder_header' ) ) {
	/**
	 * Check if MoonBuilder Theme Builder has an active header for this request.
	 */
	function hello_moonbuilder_has_moonbuilder_header() {
		if ( class_exists( '\\MoonBuilder\\Renderer\\ThemeTemplates' ) ) {
			return ! empty( \MoonBuilder\Renderer\ThemeTemplates::$active_header_id ) || ! empty( \MoonBuilder\Renderer\ThemeTemplates::$header_rendered );
		}
		return false;
	}
}

if ( ! function_exists( 'hello_moonbuilder_has_moonbuilder_footer' ) ) {
	/**
	 * Check if MoonBuilder Theme Builder has an active footer for this request.
	 */
	function hello_moonbuilder_has_moonbuilder_footer() {
		if ( class_exists( '\\MoonBuilder\\Renderer\\ThemeTemplates' ) ) {
			return ! empty( \MoonBuilder\Renderer\ThemeTemplates::$active_footer_id ) || ! empty( \MoonBuilder\Renderer\ThemeTemplates::$footer_rendered );
		}
		return false;
	}
}

if ( ! function_exists( 'hello_moonbuilder_show_page_title' ) ) {
	/**
	 * Check whether the default page title should be displayed.
	 */
	function hello_moonbuilder_show_page_title() {
		$show = true;
		if ( is_singular() ) {
			$post_id = get_the_ID();
			$hide    = get_post_meta( $post_id, '_moonbuilder_hide_title', true );
			if ( $hide === 'yes' || $hide === '1' ) {
				$show = false;
			}
		}
		return (bool) apply_filters( 'hello_moonbuilder_page_title', $show );
	}
}

if ( ! function_exists( 'hello_moonbuilder_get_installed_plugin_file' ) ) {
	/**
	 * Locate the MoonBuilder plugin file if already installed.
	 */
	function hello_moonbuilder_get_installed_plugin_file() {
		$candidates = [
			'moonbuilder/moonbuilder.php',
			'moonbuilder-standalone/moonbuilder.php',
		];

		foreach ( $candidates as $plugin_file ) {
			if ( file_exists( WP_PLUGIN_DIR . '/' . $plugin_file ) ) {
				return $plugin_file;
			}
		}

		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugins = get_plugins();
		foreach ( $all_plugins as $plugin_file => $plugin_data ) {
			if ( isset( $plugin_data['TextDomain'] ) && $plugin_data['TextDomain'] === 'moonbuilder' ) {
				return $plugin_file;
			}
		}

		return '';
	}
}

if ( ! function_exists( 'hello_moonbuilder_handle_dismiss_plugin_notice' ) ) {
	/**
	 * Handle dismissing the MoonBuilder plugin recommendation notice.
	 */
	function hello_moonbuilder_handle_dismiss_plugin_notice() {
		if ( ! isset( $_GET['hello_moonbuilder_dismiss_notice'] ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_theme_options' ) && ! current_user_can( 'install_plugins' ) && ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		check_admin_referer( 'hello_moonbuilder_dismiss_notice' );

		update_user_meta( get_current_user_id(), 'hello_moonbuilder_dismissed_plugin_notice', '1' );

		wp_safe_redirect( remove_query_arg( [ 'hello_moonbuilder_dismiss_notice', '_wpnonce' ] ) );
		exit;
	}
}
add_action( 'admin_init', 'hello_moonbuilder_handle_dismiss_plugin_notice' );

if ( ! function_exists( 'hello_moonbuilder_reset_plugin_notice_on_switch' ) ) {
	/**
	 * Reset the plugin notice dismissal when Hello MoonBuilder is activated.
	 */
	function hello_moonbuilder_reset_plugin_notice_on_switch() {
		delete_user_meta( get_current_user_id(), 'hello_moonbuilder_dismissed_plugin_notice' );
	}
}
add_action( 'after_switch_theme', 'hello_moonbuilder_reset_plugin_notice_on_switch' );

if ( ! function_exists( 'hello_moonbuilder_plugin_install_notice' ) ) {
	/**
	 * Show an admin notice recommending MoonBuilder plugin installation/activation.
	 */
	function hello_moonbuilder_plugin_install_notice() {
		if ( defined( 'MOONBUILDER_VERSION' ) || class_exists( '\\MoonBuilder\\Core\\Plugin' ) ) {
			return;
		}

		if ( ! current_user_can( 'install_plugins' ) && ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		if ( get_user_meta( get_current_user_id(), 'hello_moonbuilder_dismissed_plugin_notice', true ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! in_array( $screen->id, [ 'themes', 'dashboard' ], true ) ) {
			return;
		}

		$installed_plugin = hello_moonbuilder_get_installed_plugin_file();
		$dismiss_url      = wp_nonce_url(
			add_query_arg( 'hello_moonbuilder_dismiss_notice', '1' ),
			'hello_moonbuilder_dismiss_notice'
		);

		if ( $installed_plugin ) {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}
			$action_url   = wp_nonce_url(
				admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $installed_plugin ) ),
				'activate-plugin_' . $installed_plugin
			);
			$button_label = __( 'Activate MoonBuilder', 'hello-moonbuilder' );
			$message      = __( 'Hello MoonBuilder theme works best with the MoonBuilder Page Builder plugin. Activate MoonBuilder now to start designing your site visually.', 'hello-moonbuilder' );
		} else {
			if ( ! current_user_can( 'install_plugins' ) ) {
				return;
			}
			$action_url   = admin_url( 'plugin-install.php?s=moonbuilder&tab=search&type=term' );
			$button_label = __( 'Install MoonBuilder', 'hello-moonbuilder' );
			$message      = __( 'Thanks for installing Hello MoonBuilder! Please install and activate the MoonBuilder Page Builder plugin to unlock visual page building, headers, footers, and templates.', 'hello-moonbuilder' );
		}
		?>
		<div class="notice notice-info hello-moonbuilder-plugin-notice" style="padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
			<div style="flex: 1 1 320px;">
				<p style="margin: 0 0 6px; font-weight: 600; font-size: 14px;">
					<?php echo esc_html__( 'MoonBuilder Page Builder Recommended', 'hello-moonbuilder' ); ?>
				</p>
				<p style="margin: 0;">
					<?php echo esc_html( $message ); ?>
				</p>
			</div>
			<div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
				<a href="<?php echo esc_url( $action_url ); ?>" class="button button-primary">
					<?php echo esc_html( $button_label ); ?>
				</a>
				<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button button-secondary">
					<?php echo esc_html__( 'Dismiss', 'hello-moonbuilder' ); ?>
				</a>
			</div>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'hello_moonbuilder_plugin_install_notice' );
