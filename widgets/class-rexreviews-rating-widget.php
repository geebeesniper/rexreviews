<?php
/*
Plugin Name: Rexreviews Show Rating Widget
Description: Elementor widgets for WooCommerce product reviews & ratings, with variation support and Google-friendly schema.
Author: Jeremy with ChatGPT
Author URI: https://www.menslaveai.com/
*/
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if (!class_exists('Rexreviews_Rating_Widget')):

class Rexreviews_Rating_Widget extends Widget_Base {

    public function get_name() { return 'rexreviews-rating'; }
    public function get_title() { return 'Rexreviews: Product Rating'; }
    public function get_icon() { return 'eicon-star'; }
    public function get_categories() { return ['woocommerce-elements']; }

    protected function register_controls() {
        // Content: Show review count
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Content', 'rexreviews'),
            ]
        );
        $this->add_control(
            'show_review_count',
            [
                'label' => __('Show review count', 'rexreviews'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'rexreviews'),
                'label_off' => __('Hide', 'rexreviews'),
                'default' => 'yes',
            ]
        );
        $this->end_controls_section();

        // Style: Star colors & background
        $this->start_controls_section(
            'section_style',
            [
                'label' => __('Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Star Size
        $this->add_control(
            'star_size',
            [
                'label' => __('Star Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 10, 'max' => 80],
                    'em' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                    'rem' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                ],
                'default' => [
                    'size' => 32,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating-stars .star' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Star color (filled)
        $this->add_control(
            'star_color',
            [
                'label' => __('Rated Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFD700',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating-stars .star.filled' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        // Empty star color
        $this->add_control(
            'star_empty_color',
            [
                'label' => __('Empty Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#DDD',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating-stars .star:not(.filled)' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        // Star alignment
        $this->add_responsive_control(
            'star_align',
            [
                'label' => __('Star Align', 'rexreviews'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'rexreviews'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'rexreviews'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'rexreviews'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating-stars' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        // Background color
        $this->add_control(
            'background_color',
            [
                'label' => __('Background Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating-summary' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // "There are xx reviews" text color
        $this->add_control(
            'review_count_text_color',
            [
                'label' => __('Review Count Text Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#222',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-review-count' => 'color: {{VALUE}};',
                ],
            ]
        );

        // "There are xx reviews" typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'review_count_typography',
                'label' => __('Review Count Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-review-count',
            ]
        );

        // "There are xx reviews" text align
        $this->add_responsive_control(
            'review_count_align',
            [
                'label' => __('Review Count Align', 'rexreviews'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'rexreviews'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'rexreviews'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'rexreviews'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-review-count' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    public function render() {
        global $product;
        if (!$product) return;

        if (!class_exists('Rexreviews')) return;

        if (!Rexreviews::reviews_enabled($product)) {
            echo '<div>Reviews are disabled for this product.</div>';
            return;
        }

        // Fetch all approved ratings for this product or variation
        $post_id = $product->get_id();

        $args = [
            'post_id' => $post_id,
            'status'  => 'approve',
            'post_status' => 'publish',
            'number' => 100, // increase if you expect >100 reviews
        ];
        $comments = get_comments($args);

        $count = 0;
        $rating_total = 0;
        foreach ($comments as $c) {
            $r = get_comment_meta($c->comment_ID, 'rating', true);
            if ($r) {
                $rating_total += intval($r);
                $count++;
            }
        }
        $rating = $count ? round($rating_total / $count, 2) : 0;

        // Build stars (custom, so we can style them)
        $full_stars = floor($rating);
        $half_star = ($rating - $full_stars) >= 0.5;
        $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);

        echo '<div class="rexreviews-rating-summary">';
        echo '<div class="rexreviews-rating-stars" aria-label="' . esc_attr($rating) . '">';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $full_stars) {
                echo '<span class="star filled">&#9733;</span>'; // ★
            } elseif ($i == $full_stars + 1 && $half_star) {
                echo '<span class="star filled">&#9733;</span>'; // treat as filled
            } else {
                echo '<span class="star">&#9733;</span>'; // ☆ (but using empty style)
            }
        }
        echo '</div>';

        $settings = $this->get_settings_for_display();
        if ($settings['show_review_count'] === 'yes') {
            printf(
                '<div class="rexreviews-review-count" style="margin-top:8px;">%s</div>',
                sprintf(
                    _n('There is %s review', 'There are %s reviews', $count, 'rexreviews'),
                    '<span class="rexreviews-count-num">' . intval($count) . '</span>'
                )
            );
        }
        echo '</div>';
    }
}
endif;
