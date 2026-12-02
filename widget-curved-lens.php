<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LM_Elementor_Curved_Lens_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'lm_curved_lens_carousel';
	}

	public function get_title() {
		return esc_html__( '3D Curved Lens Carousel', 'lm-curved-lens' );
	}

	public function get_icon() {
		return 'eicon-slider-3d';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_script_depends() {
		return [ 'lm-curved-lens-js' ];
	}

	public function get_style_depends() {
		return [ 'lm-curved-lens-css' ];
	}

	protected function register_controls() {

		// --- SECTION 1: SLIDES (UNLIMITED REPEATER) ---
		$this->start_controls_section(
			'section_slides',
			[
				'label' => esc_html__( 'Carousel Slides', 'lm-curved-lens' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'slide_image',
			[
				'label'   => esc_html__( 'Image (4:5 Portrait recommended)', 'lm-curved-lens' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'slide_title',
			[
				'label'       => esc_html__( 'Title (Optional)', 'lm-curved-lens' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Project One', 'lm-curved-lens' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'slide_kicker',
			[
				'label'       => esc_html__( 'Subtitle / Category (Optional)', 'lm-curved-lens' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Case Study', 'lm-curved-lens' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'slide_link',
			[
				'label'       => esc_html__( 'Individual Slide Link', 'lm-curved-lens' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'lm-curved-lens' ),
				'options'     => [ 'url', 'is_external', 'nofollow' ],
				'default'     => [
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'slides_list',
			[
				'label'       => esc_html__( 'Slides', 'lm-curved-lens' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [
					[ 'slide_title' => 'Slide 01', 'slide_kicker' => 'Web Design' ],
					[ 'slide_title' => 'Slide 02', 'slide_kicker' => 'Development' ],
					[ 'slide_title' => 'Slide 03', 'slide_kicker' => 'Branding' ],
					[ 'slide_title' => 'Slide 04', 'slide_kicker' => 'UI/UX' ],
				],
				'title_field' => '{{{ slide_title }}}',
			]
		);

		$this->end_controls_section();

		// --- SECTION 2: LINK SETTINGS ---
		$this->start_controls_section(
			'section_links',
			[
				'label' => esc_html__( 'Link Settings', 'lm-curved-lens' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'link_mode',
			[
				'label'   => esc_html__( 'Click Link Mode', 'lm-curved-lens' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'per_slide',
				'options' => [
					'per_slide'     => esc_html__( 'Individual Link per Image', 'lm-curved-lens' ),
					'global_widget' => esc_html__( 'Single Link on Entire Widget', 'lm-curved-lens' ),
					'none'          => esc_html__( 'No Link (Drag Only)', 'lm-curved-lens' ),
				],
			]
		);

		$this->add_control(
			'global_widget_link',
			[
				'label'       => esc_html__( 'Whole Widget URL', 'lm-curved-lens' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-portfolio.com', 'lm-curved-lens' ),
				'condition'   => [
					'link_mode' => 'global_widget',
				],
			]
		);

		$this->end_controls_section();

		// --- SECTION 3: CLEAN UI TOGGLES ---
		$this->start_controls_section(
			'section_ui_toggles',
			[
				'label' => esc_html__( 'Controls & Labels Visibility', 'lm-curved-lens' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_arrows',
			[
				'label'        => esc_html__( 'Show Prev/Next Buttons', 'lm-curved-lens' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'lm-curved-lens' ),
				'label_off'    => esc_html__( 'Hide', 'lm-curved-lens' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'show_counter',
			[
				'label'        => esc_html__( 'Show Slide Counter & Progress Bar', 'lm-curved-lens' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'lm-curved-lens' ),
				'label_off'    => esc_html__( 'Hide', 'lm-curved-lens' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'show_slide_text',
			[
				'label'        => esc_html__( 'Show Slide Title & Subtitle', 'lm-curved-lens' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'lm-curved-lens' ),
				'label_off'    => esc_html__( 'Hide', 'lm-curved-lens' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->end_controls_section();

		// --- SECTION 4: STAGE HEIGHT & 3D LENS PHYSICS ---
		$this->start_controls_section(
			'section_lens_physics',
			[
				'label' => esc_html__( 'Stage Height & 3D Lens Physics', 'lm-curved-lens' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'stage_height',
			[
				'label'          => esc_html__( 'Stage Height (Compact on Mobile)', 'lm-curved-lens' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => [ 'px', 'vh' ],
				'range'          => [
					'px' => [ 'min' => 240, 'max' => 1100 ],
					'vh' => [ 'min' => 25, 'max' => 100 ],
				],
				'default'        => [ 'unit' => 'px', 'size' => 540 ],
				'tablet_default' => [ 'unit' => 'px', 'size' => 440 ],
				'mobile_default' => [ 'unit' => 'px', 'size' => 340 ],
				'selectors'      => [
					'{{WRAPPER}} .lm-clc-root' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_width_ratio',
			[
				'label'          => esc_html__( 'Card Width Scale (% of stage width)', 'lm-curved-lens' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'range'          => [
					'px' => [ 'min' => 15, 'max' => 85 ],
				],
				'default'        => [ 'size' => 32 ],
				'tablet_default' => [ 'size' => 42 ],
				'mobile_default' => [ 'size' => 56 ],
			]
		);

		$this->add_control(
			'card_aspect_ratio',
			[
				'label'   => esc_html__( 'Card Aspect Ratio (Height / Width)', 'lm-curved-lens' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '1.25',
				'options' => [
					'1.25'  => '4:5 Portrait (Default)',
					'1.0'   => '1:1 Square',
					'0.75'  => '4:3 Landscape',
					'0.625' => '16:10 Widescreen',
				],
			]
		);

		$this->add_responsive_control(
			'lens_bend',
			[
				'label'          => esc_html__( '3D Lens Bend Strength', 'lm-curved-lens' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'range'          => [
					'px' => [ 'min' => 0, 'max' => 1.5, 'step' => 0.05 ],
				],
				'default'        => [ 'size' => 0.55 ],
				'tablet_default' => [ 'size' => 0.45 ],
				'mobile_default' => [ 'size' => 0.30 ],
			]
		);

		$this->add_control(
			'card_radius',
			[
				'label'   => esc_html__( 'Card Corner Radius (px)', 'lm-curved-lens' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => [
					'px' => [ 'min' => 0, 'max' => 48 ],
				],
				'default' => [ 'size' => 14 ],
			]
		);

		$this->add_control(
			'card_gap',
			[
				'label'   => esc_html__( 'Gap Between Cards (ratio)', 'lm-curved-lens' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => [
					'px' => [ 'min' => 0.02, 'max' => 0.5, 'step' => 0.02 ],
				],
				'default' => [ 'size' => 0.14 ],
			]
		);

		$this->add_control(
			'chromatic_aberration',
			[
				'label'        => esc_html__( 'Edge RGB Split Effect', 'lm-curved-lens' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'lm-curved-lens' ),
				'label_off'    => esc_html__( 'Off', 'lm-curved-lens' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'autoplay_speed',
			[
				'label'   => esc_html__( 'Auto-Advance Interval (seconds, 0 = off)', 'lm-curved-lens' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 30,
				'step'    => 1,
				'default' => 0,
			]
		);

		$this->end_controls_section();

		// --- SECTION 5: STYLE TAB ---
		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Background, Glow & Controls Style', 'lm-curved-lens' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name'           => 'stage_background',
				'label'          => esc_html__( 'Stage Background (Color / Gradient / Image)', 'lm-curved-lens' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .lm-clc-root',
				'fields_options' => [
					'background' => [ 'default' => 'classic' ],
					'color'      => [ 'default' => 'transparent' ],
				],
			]
		);

		$this->add_control(
			'show_ambient_glow',
			[
				'label'        => esc_html__( 'Show Center Ambient Glow', 'lm-curved-lens' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'lm-curved-lens' ),
				'label_off'    => esc_html__( 'No', 'lm-curved-lens' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'glow_color',
			[
				'label'     => esc_html__( 'Ambient Glow Color', 'lm-curved-lens' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255, 240, 220, 0.12)',
				'condition' => [ 'show_ambient_glow' => 'yes' ],
				'selectors' => [
					'{{WRAPPER}} .lm-clc-glow' => 'background: radial-gradient(50% 45% at 50% 50%, {{VALUE}}, transparent 70%);',
				],
			]
		);

		$this->add_control(
			'show_grain',
			[
				'label'        => esc_html__( 'Show Film Grain Overlay', 'lm-curved-lens' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'lm-curved-lens' ),
				'label_off'    => esc_html__( 'No', 'lm-curved-lens' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'ink_color',
			[
				'label'     => esc_html__( 'Text & Counter Color', 'lm-curved-lens' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [
					'{{WRAPPER}} .lm-clc-root' => '--clc-ink: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Arrow Button Background', 'lm-curved-lens' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255, 255, 255, 0.12)',
				'selectors' => [
					'{{WRAPPER}} .lm-clc-btn' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_hover_bg_color',
			[
				'label'     => esc_html__( 'Arrow Button Hover Background', 'lm-curved-lens' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255, 255, 255, 0.24)',
				'selectors' => [
					'{{WRAPPER}} .lm-clc-btn:hover' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_icon_color',
			[
				'label'     => esc_html__( 'Arrow Icon Color', 'lm-curved-lens' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [
					'{{WRAPPER}} .lm-clc-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'btn_border_color',
			[
				'label'     => esc_html__( 'Arrow Button Border Color', 'lm-curved-lens' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255, 255, 255, 0.18)',
				'selectors' => [
					'{{WRAPPER}} .lm-clc-btn' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'stage_border_radius',
			[
				'label'      => esc_html__( 'Container Border Radius', 'lm-curved-lens' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .lm-clc-root' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Slide Title Typography', 'lm-curved-lens' ),
				'selector' => '{{WRAPPER}} .lm-clc-title',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$slides   = $settings['slides_list'];

		if ( empty( $slides ) ) {
			return;
		}

		$prepared_slides = [];
		foreach ( $slides as $s ) {
			$prepared_slides[] = [
				'title'    => $s['slide_title'] ?? '',
				'kicker'   => $s['slide_kicker'] ?? '',
				'image'    => ! empty( $s['slide_image']['url'] ) ? esc_url( $s['slide_image']['url'] ) : \Elementor\Utils::get_placeholder_image_src(),
				'url'      => ! empty( $s['slide_link']['url'] ) ? esc_url( $s['slide_link']['url'] ) : '',
				'external' => ! empty( $s['slide_link']['is_external'] ) ? '1' : '0',
			];
		}

		$bend_desktop = isset( $settings['lens_bend']['size'] ) && $settings['lens_bend']['size'] !== '' ? floatval( $settings['lens_bend']['size'] ) : 0.55;
		$bend_tablet  = isset( $settings['lens_bend_tablet']['size'] ) && $settings['lens_bend_tablet']['size'] !== '' ? floatval( $settings['lens_bend_tablet']['size'] ) : $bend_desktop;
		$bend_mobile  = isset( $settings['lens_bend_mobile']['size'] ) && $settings['lens_bend_mobile']['size'] !== '' ? floatval( $settings['lens_bend_mobile']['size'] ) : $bend_tablet;

		$config = [
			'slides'        => $prepared_slides,
			'linkMode'      => $settings['link_mode'],
			'globalUrl'     => ! empty( $settings['global_widget_link']['url'] ) ? esc_url( $settings['global_widget_link']['url'] ) : '',
			'globalExt'     => ! empty( $settings['global_widget_link']['is_external'] ) ? '1' : '0',
			'bendDesktop'   => $bend_desktop,
			'bendTablet'    => $bend_tablet,
			'bendMobile'    => $bend_mobile,
			'radius'        => floatval( $settings['card_radius']['size'] ?? 14 ),
			'gap'           => floatval( $settings['card_gap']['size'] ?? 0.14 ),
			'aspectRatio'   => floatval( $settings['card_aspect_ratio'] ?: 1.25 ),
			'widthDesktop'  => floatval( $settings['card_width_ratio']['size'] ?? 32 ) / 100,
			'widthTablet'   => floatval( $settings['card_width_ratio_tablet']['size'] ?? 42 ) / 100,
			'widthMobile'   => floatval( $settings['card_width_ratio_mobile']['size'] ?? 56 ) / 100,
			'caEnabled'     => ( 'yes' === $settings['chromatic_aberration'] ) ? 1.0 : 0.0,
			'autoplay'      => intval( $settings['autoplay_speed'] ?? 0 ),
			'showSlideText' => ( 'yes' === $settings['show_slide_text'] ),
			'showCounter'   => ( 'yes' === $settings['show_counter'] ),
		];

		$total_pad = count( $prepared_slides ) < 10 ? '0' . count( $prepared_slides ) : count( $prepared_slides );
		?>
		<div class="lm-clc-root" tabindex="0" role="region" aria-roledescription="carousel" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<?php if ( 'yes' === $settings['show_ambient_glow'] ) : ?>
				<div class="lm-clc-glow" aria-hidden="true"></div>
			<?php endif; ?>

			<canvas class="lm-clc-canvas" aria-hidden="true"></canvas>
			<img class="lm-clc-fallback" src="<?php echo esc_url( $prepared_slides[0]['image'] ); ?>" alt="" style="display:none;" />

			<?php if ( 'yes' === $settings['show_grain'] ) : ?>
				<div class="lm-clc-grain" aria-hidden="true"></div>
			<?php endif; ?>

			<?php if ( 'yes' === $settings['show_slide_text'] ) : ?>
				<div class="lm-clc-copy" aria-live="polite">
					<span class="lm-clc-kicker"><?php echo esc_html( $prepared_slides[0]['kicker'] ); ?></span>
					<h3 class="lm-clc-title"><?php echo esc_html( $prepared_slides[0]['title'] ); ?></h3>
				</div>
			<?php endif; ?>

			<?php if ( 'yes' === $settings['show_counter'] || 'yes' === $settings['show_arrows'] ) : ?>
				<div class="lm-clc-ctl">
					<?php if ( 'yes' === $settings['show_counter'] ) : ?>
						<div class="lm-clc-meta">
							<span class="lm-clc-count"><span class="lm-clc-cur">01</span> <i>/ <?php echo esc_html( $total_pad ); ?></i></span>
							<span class="lm-clc-bar" aria-hidden="true">
								<span class="lm-clc-bar-fill" style="transform: scaleX(<?php echo 1 / max( 1, count( $prepared_slides ) ); ?>);"></span>
							</span>
						</div>
					<?php endif; ?>

					<?php if ( 'yes' === $settings['show_arrows'] ) : ?>
						<div class="lm-clc-btns">
							<button type="button" class="lm-clc-btn lm-clc-prev" aria-label="Previous slide">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7" /></svg>
							</button>
							<button type="button" class="lm-clc-btn lm-clc-next" aria-label="Next slide">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7" /></svg>
							</button>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
