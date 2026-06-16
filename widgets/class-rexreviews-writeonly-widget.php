<?php
/*
Plugin Name: Rexreviews Write Only Widget
Description: Elementor widgets for WooCommerce product reviews & ratings, with variation support and Google-friendly schema.
Author: Jeremy with ChatGPT
Author URI: https://www.menslaveai.com/
*/
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Icons_Manager;

if (!class_exists('Rexreviews_Write_Review_Widget')):

class Rexreviews_Write_Review_Widget extends Widget_Base {
    public function get_name() { return 'rexreviews-writeonly'; }
    public function get_title() { return 'Rexreviews: Write Review & Rating'; }
    public function get_icon() { return 'eicon-pencil'; }
    public function get_categories() { return ['woocommerce-elements']; }

    protected function register_controls() {
        // Layout Panel
        $this->start_controls_section(
            'rexreviews_write_layout_section',
            [
                'label' => __('Layout', 'rexreviews'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'rexreviews_write_review_layout',
            [
                'label' => __('Layout', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'default' => 'rating_content',
                'options' => [
                    'rating_content' => __('Rating | Content', 'rexreviews'),
                    'content_rating' => __('Content | Rating', 'rexreviews'),
                ],
            ]
        );
        $this->end_controls_section();

        // Content Section
        $this->start_controls_section(
            'rexreviews_write_content_section',
            [
                'label' => __('Content', 'rexreviews'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'rexreviews_write_title_text',
            [
                'label' => __('Review Header', 'rexreviews'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Write a Review', 'rexreviews'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'rexreviews_write_subtitle_text',
            [
                'label' => __('Review Subtitle', 'rexreviews'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Your review', 'rexreviews'),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();

        // Style Section - Heading Style
        $this->start_controls_section(
            'rexreviews_write_style_heading_section',
            [
                'label' => __('Heading Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'rexreviews_write_title_typography',
                'label' => __('Title Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .comment-form .comment-reply-title',
            ]
        );
        $this->add_control(
            'rexreviews_write_title_color',
            [
                'label' => __('Title Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form .comment-reply-title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_title_margin',
            [
                'label' => __('Title Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form .comment-reply-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_title_padding',
            [
                'label' => __('Title Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form .comment-reply-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'rexreviews_write_title_background',
                'label' => __('Title Background', 'rexreviews'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .comment-form .comment-reply-title',
            ]
        );
        $this->end_controls_section();

        // Style Section - Subtitle Style
        $this->start_controls_section(
            'rexreviews_write_style_subtitle_section',
            [
                'label' => __('Review Label Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'rexreviews_write_subtitle_typography',
                'label' => __('Review Label Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .comment-form-comment label, {{WRAPPER}} .comment-form-rating label',
            ]
        );
        $this->add_control(
            'rexreviews_write_subtitle_color',
            [
                'label' => __('Review Label Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form-comment label' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_subtitle_margin',
            [
                'label' => __('Review Label Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form-comment label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_subtitle_padding',
            [
                'label' => __('Review Label Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form-comment label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'rexreviews_write_subtitle_background',
                'label' => __('Subtitle Background', 'rexreviews'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .comment-form-comment label',
            ]
        );
        $this->end_controls_section();

        // Rating Label
        $this->start_controls_section(
            'rexreviews_write_style_rating_label_section',
            [
                'label' => __('Rating Label Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'rexreviews_write_rating_label_typography',
                'label' => __('Rating Label Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .comment-form-rating label',
            ]
        );
        $this->add_control(
            'rexreviews_write_rating_label_color',
            [
                'label' => __('Rating Label Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form-rating label' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_rating_label_padding',
            [
                'label' => __('Rating Label Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form-rating label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_rating_label_margin',
            [
                'label' => __('Rating Label Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form-rating label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'rexreviews_write_rating_label_background',
                'label' => __('Rating Label Background', 'rexreviews'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .comment-form-rating label',
            ]
        );
        $this->end_controls_section();

        // Textarea Style Section - With Tabs!
        $this->start_controls_section(
            'rexreviews_write_style_textarea_section',
            [
                'label' => __('Textarea Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'rexreviews_write_textarea_typography',
                'label' => __('Textarea Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .comment-form textarea',
            ]
        );

        $this->start_controls_tabs('rexreviews_write_textarea_tabs');

        // Normal Tab
        $this->start_controls_tab(
            'rexreviews_write_textarea_tab_normal',
            [ 'label' => __('Normal', 'rexreviews') ]
        );
        $this->add_control(
            'rexreviews_write_textarea_color',
            [
                'label' => __('Textarea Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form textarea' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_textarea_background',
            [
                'label' => __('Textarea Background', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form textarea' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Hover Tab
        $this->start_controls_tab(
            'rexreviews_write_textarea_tab_hover',
            [ 'label' => __('Hover', 'rexreviews') ]
        );
        $this->add_control(
            'rexreviews_write_textarea_color_hover',
            [
                'label' => __('Textarea Font Color (Hover)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form textarea:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_textarea_background_hover',
            [
                'label' => __('Textarea Background (Hover)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form textarea:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Active Tab
        $this->start_controls_tab(
            'rexreviews_write_textarea_tab_active',
            [ 'label' => __('Active', 'rexreviews') ]
        );
        $this->add_control(
            'rexreviews_write_textarea_color_active',
            [
                'label' => __('Textarea Font Color (Active)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form textarea:focus' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_textarea_background_active',
            [
                'label' => __('Textarea Background (Active)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .comment-form textarea:focus' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();
        $this->end_controls_section();

        // Button Style
        $this->start_controls_section(
            'rexreviews_write_style_button_section',
            [
                'label' => __('Button Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_button_align',
            [
                'label' => __('Alignment', 'rexreviews'),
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
                    '{{WRAPPER}} .form-submit' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_button_border_width',
            [
                'label' => __('Border Width', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_button_border_style',
            [
                'label' => __('Border Style', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => __('None', 'rexreviews'),
                    'solid' => __('Solid', 'rexreviews'),
                    'dashed' => __('Dashed', 'rexreviews'),
                    'dotted' => __('Dotted', 'rexreviews'),
                    'double' => __('Double', 'rexreviews'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'border-style: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_button_border_radius',
            [
                'label' => __('Border Radius', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_button_border_color',
            [
                'label' => __('Border Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_button_padding',
            [
                'label' => __('Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_button_margin',
            [
                'label' => __('Margin', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => __('None', 'rexreviews'),
                    'solid' => __('Solid', 'rexreviews'),
                    'dashed' => __('Dashed', 'rexreviews'),
                    'dotted' => __('Dotted', 'rexreviews'),
                    'double' => __('Double', 'rexreviews'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'border-style: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'rexreviews_write_button_typography',
                'label' => __('Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .form-submit input#submit',
            ]
        );
        $this->add_control(
            'rexreviews_write_button_color',
            [
                'label' => __('Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .form-submit input#submit' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'rexreviews_write_button_background',
                'label' => __('Button Background', 'rexreviews'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .form-submit input#submit',
            ]
        );
        $this->end_controls_section();

        // Rating Star Style (icon library)
        $this->start_controls_section(
            'rexreviews_write_style_rating_section',
            [
                'label' => __('Rating Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'rexreviews_write_star_icon',
            [
                'label' => __('Star Icon', 'rexreviews'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_gap',
            [
                'label' => __('Star Gap', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 32],
                ],
                'default' => ['size' => 8, 'unit' => 'px'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('rexreviews_write_star_tabs');

        // Normal Tab
        $this->start_controls_tab(
            'rexreviews_write_star_tab_normal',
            [ 'label' => __('Normal', 'rexreviews') ]
        );
        $this->add_control(
            'rexreviews_write_star_color',
            [
                'label' => __('Filled Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFC107',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star.filled svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_star_empty_color',
            [
                'label' => __('Empty Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#EEE',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star:not(.filled) svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_size',
            [
                'label' => __('Star Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 12, 'max' => 64],
                ],
                'default' => ['size' => 24, 'unit' => 'px'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .rexreviews-rating .rr-star svg' => 'width: 100%; height: 100%;',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_section_margin',
            [
                'label' => __('Star Section Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Hover Tab
        $this->start_controls_tab(
            'rexreviews_write_star_tab_hover',
            [ 'label' => __('Hover', 'rexreviews') ]
        );
        $this->add_control(
            'rexreviews_write_star_color_hover',
            [
                'label' => __('Filled Color (Hover)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star.filled:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_star_empty_color_hover',
            [
                'label' => __('Empty Star Color (Hover)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star:not(.filled):hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_size_hover',
            [
                'label' => __('Star Size (Hover)', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 12, 'max' => 64],
                ],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star:hover' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .rexreviews-rating .rr-star:hover svg' => 'width: 100%; height: 100%;',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_section_margin_hover',
            [
                'label' => __('Star Section Margin (Hover)', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating:hover' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Active Tab
        $this->start_controls_tab(
            'rexreviews_write_star_tab_active',
            [ 'label' => __('Active', 'rexreviews') ]
        );
        $this->add_control(
            'rexreviews_write_star_color_active',
            [
                'label' => __('Filled Color (Active)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star.filled:focus svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'rexreviews_write_star_empty_color_active',
            [
                'label' => __('Empty Star Color (Active)', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star:not(.filled):focus svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_size_active',
            [
                'label' => __('Star Size (Active)', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 12, 'max' => 64],
                ],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating .rr-star:focus' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .rexreviews-rating .rr-star:focus svg' => 'width: 100%; height: 100%;',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_star_section_margin_active',
            [
                'label' => __('Star Section Margin (Active)', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-rating:focus-within' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();
        $this->end_controls_section();

        // ----------- NEW AREA STYLE SECTION -----------
        $this->start_controls_section(
            'rexreviews_write_area_style',
            [
                'label' => __('Area Style', 'rexreviews'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_area_max_width',
            [
                'label' => __('Max Width', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 100, 'max' => 1200],
                    '%' => ['min' => 1, 'max' => 100],
                    'em' => ['min' => 10, 'max' => 80],
                    'rem' => ['min' => 10, 'max' => 80],
                ],
                'default' => ['size' => 600, 'unit' => 'px'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_area_width',
            [
                'label' => __('Width', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 100, 'max' => 1200],
                    '%' => ['min' => 1, 'max' => 100],
                    'em' => ['min' => 10, 'max' => 80],
                    'rem' => ['min' => 10, 'max' => 80],
                ],
                'default' => ['size' => 100, 'unit' => '%'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_area_margin',
            [
                'label' => __('Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'rexreviews_write_area_padding',
            [
                'label' => __('Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .comment-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'rexreviews_write_area_background',
                'label' => __('Background', 'rexreviews'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .comment-form',
            ]
        );
        $this->end_controls_section();
        // --------------- END NEW AREA STYLE ---------------
    }

    public function render() {
        global $product;
        if (!$product) return;
        if (!class_exists('Rexreviews')) return;
        if (!Rexreviews::reviews_enabled($product)) {
            echo '<div>Reviews are disabled for this product.</div>';
            return;
        }
        if (!is_user_logged_in()) {
            echo '<div class="rexreviews-login-msg">You must <a href="' . esc_url(wp_registration_url()) . '">register</a> to write a review.</div>';
            return;
        }

        // Prevent multiple renderings by tracking widget instance
        static $rendered = false;
        if ($rendered) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('Rexreviews Write Only Widget rendered multiple times on product ID: ' . $product->get_id());
            }
            return;
        }
        $rendered = true;

        // Suppress WooCommerce default review form
        remove_action('woocommerce_review_before_comment_meta', 'woocommerce_review_display_rating', 10);
        remove_action('comment_form_top', 'woocommerce_comment_form_rating', 10);
        add_filter('comment_form_fields', function($fields) {
            if (isset($fields['rating'])) {
                unset($fields['rating']);
            }
            return $fields;
        }, 100);
        add_filter('woocommerce_product_review_comment_form_args', function($args) {
            if (isset($args['fields']['rating'])) {
                unset($args['fields']['rating']);
            }
            return $args;
        }, 100);

        $settings = $this->get_settings_for_display();
        $layout = isset($settings['rexreviews_write_review_layout']) ? $settings['rexreviews_write_review_layout'] : 'rating_content';
        $title = esc_html($settings['rexreviews_write_title_text']);
        $subtitle = esc_html($settings['rexreviews_write_subtitle_text']);

        // Star icon via icon library
        $icon = (isset($settings['rexreviews_write_star_icon']) && !empty($settings['rexreviews_write_star_icon']['value']))
            ? $settings['rexreviews_write_star_icon']
            : [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ];
        ob_start();
        ?>
        <div class="comment-form-wrapper" id="rexreviews-writeonly-form-<?php echo esc_attr($product->get_id()); ?>">
            <form action="<?php echo site_url('/wp-comments-post.php'); ?>" method="post" class="comment-form rexreviews-form" novalidate>
                <h3 class="comment-reply-title"><?php echo $title; ?></h3>
                <?php if ($layout == 'rating_content'): ?>
                    <div class="comment-form-rating">
                        <label for="rating"><?php _e('Your rating', 'rexreviews'); ?></label>
                        <div class="rexreviews-rating" role="radiogroup" aria-label="<?php esc_attr_e('Your rating', 'rexreviews'); ?>">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo '<span class="rr-star" data-value="'.$i.'" tabindex="0" role="radio" aria-label="' . $i . ' star" aria-checked="false">';
                                Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']);
                                echo '</span>';
                            }
                            ?>
                            <input type="hidden" name="rating" id="rating" value="0" required />
                        </div>
                    </div>
                <?php endif; ?>
                <p class="comment-form-comment">
                    <label for="comment"><?php echo $subtitle; ?></label>
                    <textarea id="comment" name="comment" cols="45" rows="8" required></textarea>
                </p>
                <?php if ($layout == 'content_rating'): ?>
                    <div class="comment-form-rating">
                        <label for="rating"><?php _e('Your rating', 'rexreviews'); ?></label>
                        <div class="rexreviews-rating" role="radiogroup" aria-label="<?php esc_attr_e('Your rating', 'rexreviews'); ?>">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo '<span class="rr-star" data-value="'.$i.'" tabindex="0" role="radio" aria-label="' . $i . ' star" aria-checked="false">';
                                Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']);
                                echo '</span>';
                            }
                            ?>
                            <input type="hidden" name="rating" id="rating" value="0" required />
                        </div>
                    </div>
                <?php endif; ?>
                <p class="form-submit">
                    <input type="submit" name="submit" id="submit" class="submit" value="<?php esc_attr_e('Submit Review', 'rexreviews'); ?>" />
                </p>
                <input type="hidden" name="comment_post_ID" value="<?php echo esc_attr($product->get_id()); ?>" id="comment_post_ID" />
                <?php comment_id_fields($product->get_id()); ?>
                <?php do_action('comment_form', $product->get_id()); ?>
            </form>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('.rexreviews-form');
            forms.forEach(form => {
                const stars = form.querySelectorAll('.rexreviews-rating .rr-star');
                const ratingInput = form.querySelector('.rexreviews-rating input[name="rating"]');

                function updateStars(selectedValue) {
                    stars.forEach((star, index) => {
                        const value = parseInt(star.getAttribute('data-value'));
                        if (value <= selectedValue) {
                            star.classList.add('filled');
                            star.setAttribute('aria-checked', 'true');
                        } else {
                            star.classList.remove('filled');
                            star.setAttribute('aria-checked', 'false');
                        }
                    });
                    ratingInput.value = selectedValue;
                }

                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const value = parseInt(this.getAttribute('data-value'));
                        updateStars(value);
                    });

                    star.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
                            const value = parseInt(this.getAttribute('data-value'));
                            updateStars(value);
                            e.preventDefault();
                        }
                    });
                });

                // Reset stars on form reset
                form.addEventListener('reset', function() {
                    updateStars(0);
                });
            });
        });
        </script>
        <style>
			.comment-form-wrapper { display:flex;}
			/* Hide any default or rogue rating fields */
			.comment-form-rating:not(.rexreviews-form .comment-form-rating),
			.comment-form-rating-label,
			.star-rating,
			.woocommerce .stars {
				display: none !important;
			}
			.rexreviews-rating {
				display: flex;
				align-items: center;
				position: relative;
				z-index: 10;
			}
			.rexreviews-rating .rr-star {
				display: inline-flex;
				cursor: pointer;
				transition: transform 0.12s, width 0.12s, height 0.12s;
				outline: none;
			}
			.rexreviews-rating .rr-star:focus {
				transform: scale(1.13);
				outline: 2px solid #33f;
			}
			.rexreviews-rating svg {
				display: block;
				width: 100%;
				height: 100%;
				pointer-events: none;
			}
        </style>
        <?php
        echo ob_get_clean();
    }
}
endif;
?>
