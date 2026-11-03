<?php
namespace EmailKit\Admin\EmailKitEditor;

use EmailKit\Admin\MetaField\StyleLoad;

defined('ABSPATH') || exit('No direct script access allowed!');

/**
 * EmailKitEditorInit
 *
 * @since 1.0.0
 */

class EmailKitEditorInit
{

    public function __construct()
    {
        if(!current_user_can( 'manage_options' )){
            return;
        }

        $post_id = isset($_GET['post']) ? sanitize_text_field(wp_unslash($_GET['post'])) : ''; //phpcs:ignore WordPress.Security.NonceVerification -- Nonce can't be added in CPT edit page URL
        $action  = isset($_GET['action']) ? sanitize_text_field(wp_unslash($_GET['action'])) : ''; //phpcs:ignore WordPress.Security.NonceVerification -- Nonce can't be added in CPT edit page URL
        $post_type = get_post_type($post_id);

        if (empty($post_id) || $action != 'emailkit-builder' || $post_type != 'emailkit') {
            return;
        }
        add_action('init', function () use($post_id) {
            $dep = \EmailKit\Admin\Dependency::check(get_post_meta($post_id,'emailkit_email_type', true));
          
            if(true !== $dep){
                wp_die(
                    sprintf(
                        /* translators: 1: dependency action label, e.g. "Install WooCommerce". 2: "Check here" link to the plugin page. */
                        esc_html__( 'Need to %1$s %2$s', 'emailkit' ),
                        esc_html( $dep['label'] ?? '' ),
                        "<a href='" . esc_url( $dep['url'] ?? '' ) . "'>" . esc_html__( 'Check here', 'emailkit' ) . "</a>"
                    ),
                    esc_html__( 'Need to activate plugin', 'emailkit' )
                );
            }
        });

        new StyleLoad();
        add_action('wp_loaded', [$this, 'add_editor_template']);
    }

    
    public function add_editor_template()
    {

        if(is_plugin_active('uafrica-shipping/uafrica-shipping.php') || ( get_template() == 'entry' )){
         // Check if WooCommerce is active and initialize session if needed
            if (class_exists('WooCommerce') && function_exists('WC')) {
                if (is_null(WC()->session) && !headers_sent()) {
                    WC()->session = new \WC_Session_Handler();
                    WC()->session->init();
                }
            }
        }

        // Remove Blocksy theme/plugin hooks that conflict with the EmailKit editor
        if ( get_template() == 'blocksy' ) {
            // Remove WordPress custom CSS and global styles that Blocksy overrides with its own typography
            remove_action( 'wp_head', 'wp_custom_css_cb', 101 );
            remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
            remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
            if ( function_exists( 'blocksy_manager' ) ) {
                remove_action( 'wp_enqueue_scripts', [ blocksy_manager(), 'enqueue_scripts' ], 10 );
            }

            // Remove Blocksy closures from wp_head and wp_footer to prevent inline CSS/JS output
            global $wp_filter;
            foreach ( [ 'wp_head', 'wp_footer', 'wp_enqueue_scripts', 'wp_print_scripts', 'wp_print_styles' ] as $hook_name ) {
                if ( ! isset( $wp_filter[ $hook_name ] ) ) {
                    continue;
                }
                foreach ( $wp_filter[ $hook_name ]->callbacks as $priority => $callbacks ) {
                    foreach ( $callbacks as $key => $callback ) {
                        $func = $callback['function'];
                        $is_blocksy = false;

                        if ( is_array( $func ) && is_object( $func[0] ) ) {
                            $class_name = get_class( $func[0] );
                            if ( strpos( $class_name, 'Blocksy' ) !== false || strpos( $class_name, 'blocksy' ) !== false ) {
                                $is_blocksy = true;
                            }
                        }
                        if ( ! $is_blocksy && $func instanceof \Closure ) {
                            try {
                                $ref = new \ReflectionFunction( $func );
                                $file = $ref->getFileName();
                                if ( $file && strpos( $file, 'blocksy' ) !== false ) {
                                    $is_blocksy = true;
                                }
                            } catch ( \Exception $e ) {
                                // skip
                            }
                        }

                        if ( $is_blocksy ) {
                            unset( $wp_filter[ $hook_name ]->callbacks[ $priority ][ $key ] );
                        }
                    }
                }
            }
        }

        ?>
        <!DOCTYPE html>
        <html>
        <head>
        <?php wp_head(); ?>
        <meta charSet="utf-8" />
        <meta name="viewport" content="width=device-width" />
        <meta name="next-head-count" content="2" />
        </head>

        <body class="<?php
            // Temporarily remove all body_class filters so third-party plugins that call
            // admin-only functions (e.g. get_current_screen) cannot cause fatal errors
            // in this custom editor context. WordPress core classes are still applied.
            global $wp_filter;
            $saved_body_class_filter = isset( $wp_filter['body_class'] ) ? clone $wp_filter['body_class'] : null;
            remove_all_filters( 'body_class' );
            body_class( [ 'post-' . get_the_ID() ] );
            if ( $saved_body_class_filter !== null ) {
                $wp_filter['body_class'] = $saved_body_class_filter;
            }
        ?>">

        <?php 
            require_once EMAILKIT_PATH . '/dist/editor.php'; 
            wp_footer();
            ?>

        </body>
        </html>
        <?php
        exit();
    }
}
