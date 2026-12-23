<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>
<!-- onboard_steps nav begins -->
<?php

$emailkit_onboard_steps = [
    'step-01' => [
        'title'     => esc_html__('Tutorial', 'emailkit'),
        'sub-title' => esc_html__('Tutorial info', 'emailkit'),
        'icon'      => esc_attr('xs-onboard-youtube')

    ],
    'step-02' => [
        'title'     => esc_html__('Sign Up', 'emailkit'),
        'sub-title' => esc_html__('Sign Up info', 'emailkit'),
        'icon'      => esc_attr('xs-onboard-user')
    ],
    'step-03' => [
        'title'     => esc_html__('Website Powerup', 'emailkit'),
        'sub-title' => esc_html__('Website Powerup info', 'emailkit'),
        'icon'      => esc_attr('xs-onboard-layout')
    ],
    // 'step-05' => [
    //     'title'     => esc_html__('Surprise', 'emailkit'),
    //     'sub-title' => esc_html__('Surprise info', 'emailkit'),
    //     'icon'      => esc_attr('xs-onboard-gift')
    // ],
    'step-06' => [
        'title'     => esc_html__('Finalizing', 'emailkit'),
        'sub-title' => esc_html__('Finalizing info', 'emailkit'),
        'icon'      => esc_attr('xs-onboard-smile')
    ]
];

// if(\MetForm\Plugin::instance()->package_type() != 'free'){
//     unset($emailkit_onboard_steps['step-05']);
// }

$emailkit_onboard_steps = apply_filters('emailkit/admin/onboard_steps/list', $emailkit_onboard_steps);

echo wp_kses( '<ul class="emailkit-onboard-nav"><div class="emailkit-onboard-progressbar"></div>', array( 'ul' => array( 'class' => array() ), 'div' => array( 'class' => array() ) ) );

$emailkit_count     = 1;
foreach ( $emailkit_onboard_steps as $emailkit_step_key => $emailkit_step ):
	$emailkit_icon = ! empty( $emailkit_step['icon'] ) ? $emailkit_step['icon'] : '';
	$emailkit_title = ! empty( $emailkit_step['title'] ) ? $emailkit_step['title'] : '';
	?>
    <li data-step_key="<?php echo esc_attr( $emailkit_step_key ); ?>"
        class="emailkit-onboard-nav-item <?php echo esc_attr($emailkit_count === 1 ? 'active' : '');
	    echo esc_attr($emailkit_count === count( $emailkit_onboard_steps ) ? 'last' : ''); ?>">
		<?php if ( ! empty( $emailkit_icon ) ) : ?>
            <i class="emailkit-onboard-nav-icon <?php echo esc_attr( $emailkit_icon ); ?>"></i>
		<?php endif; ?>
		<?php if ( ! empty( $emailkit_title ) ) : ?>
            <span class="emailkit-onboard-nav-text"><?php echo esc_html( $emailkit_title ); ?></span>
		<?php endif; ?>
    </li>
	<?php $emailkit_count ++; endforeach;
echo wp_kses('</ul>', array('ul' => array( 'class' => array() )));
?>
<!-- onboard_steps nav ends -->

<!-- onboard_steps content begins -->
<?php foreach ( $emailkit_onboard_steps as $emailkit_step_key => $emailkit_step ): ?>

    <!-- includes view file for this step -->
	<?php
	$emailkit_path = isset( $emailkit_step['view_path'] )
		? $emailkit_step['view_path']
		: self::get_dir() . 'views/onboard-steps/' . $emailkit_step_key . '.php';

	if ( file_exists( $emailkit_path ) ) {
		echo '<div class="emailkit-onboard-step-wrapper emailkit-onboard-' . esc_attr( $emailkit_step_key ) . '">';
		include( $emailkit_path );
		echo '</div>';
	} ?>

<?php endforeach; ?>
<!-- onboard_steps content ends -->