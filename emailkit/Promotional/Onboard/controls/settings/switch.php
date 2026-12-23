<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>
<div class="attr-input attr-input-switch <?php echo esc_attr($class); ?>">
<?php
    // note:
    // $options['large_img'] $options['icon'] $options['small_img'] self::strify($name) $label $value
    // $options['checked'] true / false
    $emailkit_no_demo = [
        'sticky-content',
        'nav-menu',
        'header-info',
        'elementskit-icon-pack',
        'back-to-top',
        'image-swap',
        'facebook-messenger',
        'advanced-tooltip',
        'fluent-forms',
        'zoom',
        'trustpilot'
    ];
?>
    <div class="emailkit-admin-input-switch emailkit-admin-card-shadow attr-card-body">
        <input <?php echo esc_attr($options['checked'] === true ? 'checked' : ''); ?> 
            type="checkbox" value="<?php echo esc_attr($value); ?>" 
            class="emailkit-admin-control-input" 
            name="<?php echo esc_attr($name); ?>" 
            id="emailkit-admin-switch__<?php echo esc_attr(self::strify($name) . $value); ?>"

            <?php 
            if(isset($attr)){
                foreach($attr as $emailkit_attr_key => $emailkit_attr_val){
                    echo esc_attr( $emailkit_attr_key ) . "='" . esc_attr( $emailkit_attr_val ) . "' ";
                }
            }
            ?>
        >

        <label class="emailkit-admin-control-label"  for="emailkit-admin-switch__<?php echo esc_attr(self::strify($name) . $value); ?>">
            <span class="emailkit-admin-control-label-text"><?php echo esc_html($label); ?></span>
            <span class="emailkit-admin-control-label-switch" data-active="ON" data-inactive="OFF"></span>
        </label>

       
    </div>
    <?php 
    $emailkit_slug = 'elementskit/';
    if( !in_array($value, $emailkit_no_demo) ) :
        // Demo pages for the parallax widget live under the "effects" slug.
        $emailkit_demo_slug = ($value === 'parallax') ? 'effects' : $value;
    ?>
        <a target="_blank" href="https://wpmet.com/plugin/<?php echo esc_attr($emailkit_slug) . esc_attr($emailkit_demo_slug); ?>/" class="emailkit-admin-demo-tooltip"><i class="fa fa-laptop"></i><?php esc_html_e('View Demo', 'emailkit'); ?></a>
    <?php endif; ?>
</div>