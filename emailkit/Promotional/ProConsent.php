<?php 
namespace EmailKit\Promotional;
defined('ABSPATH') || exit;
class ProConsent{
  public function get_consent_form(){
    if ( ! function_exists( 'is_plugin_active' ) ) {
        include_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $emailkit_pro_active = is_plugin_active( 'emailkit-pro/emailkit-pro.php' );
    ?>
        <style>
        .emailkit-user-consent-for-banner{
            margin: 0 0 15px 0!important;
            width: 842px;
            max-width: 1350px;
        }
        .emailkit-success-notice {
            position: fixed;
            top: 50px;
            right: 20px;
            background-color: #14c87c;
            color: white;
            padding: 10px;
            border-radius: 5px;
            display: none;
        }
        .emailkit-pro-upsell-card {
            margin-top: 20px;
            padding: 15px 20px;
            background: #fff;
            border: 1px solid #e4e7ef;
            border-radius: 10px;
            max-width: 350px;
            min-width: 300px;
            height: auto;
            min-height: 56px;
            position: relative;
            box-shadow: 0 2px 8px 0 rgba(44,62,80,.04);
            display: flex;
            align-items: center;
            text-decoration: none;
            color: inherit;
        }
        .emailkit-pro-upsell-card .emailkit-pro-upsell-label {
            font-size: 16px;
            font-weight: 500;
            flex: 1;
            margin-right: 16px;
            color: #1d2327;
        }
        .emailkit-pro-upsell-card .emailkit-pro-badge {
            position: absolute;
            top: -10px;
            right: 12px;
            background: #ff5e8a;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 2px 14px 2px 14px;
            border-radius: 16px;
            box-shadow: 0 2px 8px 0 rgba(44,62,80,.08);
            z-index: 10;
            letter-spacing: 1px;
        }
        .emailkit-pro-upsell-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 28px;
            margin: 0 0 0 auto;
            vertical-align: middle;
            flex-shrink: 0;
            background-color: #f3f4f6;
            border: 1.5px solid #e4e7ef;
            border-radius: 999px;
            box-sizing: border-box;
        }
        .emailkit-pro-upsell-switch:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            top: 2px;
            background-color: #fff;
            border-radius: 50%;
            z-index: 2;
            box-shadow: 0 2px 8px 0 rgba(44,62,80,.08);
        }
        .emailkit-pro-upsell-switch .emailkit-pro-upsell-switch-text {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            font-size: 12px;
            text-align: center;
            user-select: none;
            z-index: 1;
            font-weight: 600;
            letter-spacing: 0.5px;
            width: 22px;
            color: #b0b7c3;
        }
        /* Pro Modal Styles */
        .emailkit-pro-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .emailkit-pro-modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 40px;
            border-radius: 20px;
            width: 500px;
            max-width: 90%;
            text-align: center;
            position: relative;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .emailkit-pro-modal-close {
            position: absolute;
            top: 20px;
            right: 25px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .emailkit-pro-modal-close:hover {
            color: #000;
        }
        .emailkit-pro-modal-icon {
            width: 80px;
            height: 80px;
            background: #e8f2ff;
            border-radius: 50%;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #2563eb;
        }
        .emailkit-pro-modal-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        .emailkit-pro-modal-text {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .emailkit-pro-modal-link {
            color: #2563eb;
            text-decoration: underline;
            font-weight: 600;
        }
        </style>
        <script>
        jQuery(document).ready(function ($) {
            "use strict";
            $('#emailkit-admin-switch__emailkit-user-consent-for-banner').on('change', function(){
                let val = ($(this).prop("checked") ? $(this).val() : 'no');
                let data = {
                    'settings' : {
                        'emailkit_user_consent_for_banner' : val, 
                    }, 
                    'nonce': "<?php echo esc_html(wp_create_nonce( 'ajax-nonce' )); ?>"
                };
                $.post( ajaxurl + '?action=emailkit_admin_action', data, function( data ) {
                    $('#success-notice').fadeIn().delay(1000).slideUp(); 
                });
            });

        }); // end ready function
        </script>

        <div id="success-notice" class="emailkit-success-notice"><?php esc_html_e( 'Success! Your action was completed.', 'emailkit' ); ?></div>
        <div class="emailkit-user-consent-for-banner notice notice-error">
        <p>
            <input type="checkbox" <?php echo esc_attr( \EmailKit\Promotional\Util::get_settings( 'emailkit_user_consent_for_banner', 'yes' ) == 'yes' ? 'checked' : '' ); ?>  value="yes" class="emailkit-admin-control-input" name="emailkit-user-consent-for-banner" id="emailkit-admin-switch__emailkit-user-consent-for-banner">
            <label for="emailkit-admin-switch__emailkit-user-consent-for-banner"><?php esc_html_e( 'Show update & fix related important messages, essential tutorials and promotional images on WP Dashboard', 'emailkit' ); ?></label>
        </p>
        </div>

        <?php
        /**
         * Promotional only: advertises a feature that the separate EmailKit
         * Pro plugin adds. This is a link to the product page, not a form
         * control, and no feature of this plugin is withheld behind it.
         */
        if ( ! $emailkit_pro_active ) :
        ?>
        <div class="emailkit-pro-upsell-card" id="emailkit-pro-upsell-card">
            <span class="emailkit-pro-badge"><?php esc_html_e( 'PRO', 'emailkit' ); ?></span>
            <span class="emailkit-pro-upsell-label"><?php esc_html_e( 'Enable Copy Paste', 'emailkit' ); ?></span>
            <span class="emailkit-pro-upsell-switch"><span class="emailkit-pro-upsell-switch-text"><?php esc_html_e( 'OFF', 'emailkit' ); ?></span></span>
        </div>

        <!-- Pro Modal -->
        <div id="emailkit-pro-modal" class="emailkit-pro-modal">
            <div class="emailkit-pro-modal-content">
                <span class="emailkit-pro-modal-close">&times;</span>
                <div class="emailkit-pro-modal-icon">
                    <i style="font-style: normal; font-weight: bold;">i</i>
                </div>
                <h2 class="emailkit-pro-modal-title"><?php esc_html_e( 'Go Premium', 'emailkit' ); ?></h2>
                <p class="emailkit-pro-modal-text">
                    <?php
                    printf(
                        /* translators: %s: "pro version" link to the EmailKit pricing page. */
                        esc_html__( 'Purchase our %s to unlock these premium features!', 'emailkit' ),
                        '<a href="' . esc_url( 'https://wpmet.com/plugin/emailkit/pricing/' ) . '" target="_blank" class="emailkit-pro-modal-link">' . esc_html__( 'pro version', 'emailkit' ) . '</a>'
                    );
                    ?>
                </p>
            </div>
        </div>

        <script>
        jQuery(document).ready(function ($) {
            "use strict";
            $('#emailkit-pro-upsell-card').on('click', function (e) {
                e.preventDefault();
                $('#emailkit-pro-modal').show();
            });
            $('.emailkit-pro-modal-close, #emailkit-pro-modal').on('click', function (e) {
                if (e.target === this) {
                    $('#emailkit-pro-modal').hide();
                }
            });
        });
        </script>
        <?php endif; ?>

    <?php
    }
}
