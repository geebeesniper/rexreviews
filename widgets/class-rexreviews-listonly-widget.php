<?php
/*
Plugin Name: Rexreviews List Only Widget
Description: Elementor widgets for WooCommerce product reviews & ratings, with variation support and Google-friendly schema.
Author: Jeremy with ChatGPT
Author URI: https://www.menslaveai.com/ 
*/
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

if (!class_exists('Rexreviews_Review_List_Widget')):

class Rexreviews_Review_List_Widget extends Widget_Base {

    public function get_name() { return 'rexreviews-listonly'; }
    public function get_title() { return 'Rexreviews: Review List'; }
    public function get_icon() { return 'eicon-comments'; }
    public function get_categories() { return ['woocommerce-elements']; }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            ['label' => __('Content', 'rexreviews')]
        );
        $this->add_control('review_layout', [
            'label' => __('Show Review Layout', 'rexreviews'),
            'type' => Controls_Manager::SELECT,
            'default' => 'option1',
            'options' => [
                'option1' => __('Name | Date <br> Rating Star <br> Comments', 'rexreviews'),
                'option2' => __('Name | Date <br> Comments <br> Rating Star', 'rexreviews'),
                'option3' => __('Comments <br> Rating Star <br> Name | Date', 'rexreviews'),
                'option4' => __('Comments <br> Name | Date <br> Rating Star', 'rexreviews'),
            ],
            'label_block' => true,
            'description' => __('Choose the order/layout of review elements.', 'rexreviews'),
        ]);
        $this->add_responsive_control('show_verified_icon', [
            'label' => __('Show Verified Customer Icon', 'rexreviews'),
            'type' => Controls_Manager::SWITCHER,
            'default' => '',
        ]);
        $this->add_responsive_control('show_comments', [
            'label' => __('Show Comments', 'rexreviews'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        $this->add_responsive_control('show_rating', [
            'label' => __('Show Rating Stars', 'rexreviews'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        $this->add_responsive_control('show_date', [
            'label' => __('Show Review Dates', 'rexreviews'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        $this->add_responsive_control('show_varieties', [
            'label' => __('Show Varieties (Attributes)', 'rexreviews'),
            'type' => Controls_Manager::SWITCHER,
            'default' => '',
        ]);
        $this->end_controls_section();

        // Content Style
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => __('Content Style', 'rexreviews'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_responsive_control(
            'review_content_maxwidth',
            [
                'label' => __('Review Max Width', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 100, 'unit' => '%'],
                'range' => [
                    'px' => ['min' => 200, 'max' => 1200],
                    '%'  => ['min' => 10, 'max' => 100],
                    'vw' => ['min' => 10, 'max' => 100],
                ],
                'size_units' => ['px', '%', 'vw'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-filter-sort' => 'max-width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} #rexreviews-list-container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
                'show_label' => true,
            ]
        );
        $this->add_responsive_control(
            'review_content_width',
            [
                'label' => __('Review Width', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 100, 'unit' => '%'],
                'range' => [
                    'px' => ['min' => 200, 'max' => 1200],
                    '%'  => ['min' => 10, 'max' => 100],
                    'vw' => ['min' => 10, 'max' => 100],
                ],
                'size_units' => ['px', '%', 'vw'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-filter-sort' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} #rexreviews-list-container' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'show_label' => true,
            ]
        );
        $this->add_responsive_control(
            'review_pagination',
            [
                'label' => __('Reviews Per Page', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 10],
                'range' => [
                    'px' => ['min' => 5, 'max' => 15, 'step' => 1],
                ],
                'show_label' => true,
            ]
        );
        $this->add_control(
            'ajax_review',
            [
                'label' => __('Ajax Review', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'default' => 'button',
                'options' => [
                    'button' => __('Button', 'rexreviews'),
                    'auto'   => __('Auto', 'rexreviews'),
                ],
                'description' => __('Choose how additional reviews are loaded.', 'rexreviews'),
            ]
        );
        $this->add_control(
            'loading_style',
            [
                'label' => __('Loading Style', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon_text',
                'options' => [
                    'icon' => __('Icon', 'rexreviews'),
                    'text' => __('Text', 'rexreviews'),
                    'icon_text' => __('Icon & Text', 'rexreviews'),
                ],
                'description' => __('Choose the style for the loading indicator.', 'rexreviews'),
            ]
        );
        $this->add_control(
            'loading_text',
            [
                'label' => __('Loading Text', 'rexreviews'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Loading...', 'rexreviews'),
                'condition' => [
                    'loading_style' => ['text', 'icon_text'],
                ],
            ]
        );
        $this->end_controls_section();

        // Rating Style
        $this->start_controls_section(
            'section_style_rating',
            ['label' => __('Rating Style', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->add_control(
            'star_shape',
            [
                'label' => __('Rating Icon', 'rexreviews'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'star',
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
                'description' => __('Choose the SVG shape for rating. Applies to all rating displays.', 'rexreviews')
            ]
        );
        $this->add_control(
            'star_color',
            [
                'label' => __('Rated Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFD700',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-stars .rated, {{WRAPPER}} .rexreviews-ddstar.rated' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'star_empty_color',
            [
                'label' => __('Empty Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#DDD',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-stars .empty, {{WRAPPER}} .rexreviews-ddstar.empty' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'star_size',
            [
                'label' => __('Star Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 20, 'unit' => 'px'],
                'range' => [
                    'px' => ['min' => 8, 'max' => 64],
                    'em' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                ],
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-stars span, {{WRAPPER}} .rexreviews-ddstar' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'star_space',
            [
                'label' => __('Space Between Stars', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 2, 'unit' => 'px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 16],
                    'em' => ['min' => 0, 'max' => 2, 'step' => 0.1],
                ],
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-stars span:not(:last-child), {{WRAPPER}} .rexreviews-ddstar:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Comments Style
        $this->start_controls_section(
            'section_style_comments',
            ['label' => __('Comments Style', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->add_control(
            'comments_color',
            [
                'label' => __('Comments Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-content' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'comments_typography',
                'selector' => '{{WRAPPER}} .rexreviews-content',
                'responsive' => true,
            ]
        );
        $this->add_responsive_control(
            'comment_content_padding',
            [
                'label' => __('Comment Content Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} #rexreviews-list-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'comment_content_margin',
            [
                'label' => __('Comment Content Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} #rexreviews-list-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Name + Date/Varieties Style
        $this->start_controls_section(
            'section_style_namedatevariety',
            ['label' => __('Name, Date & Varieties Style', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->add_control(
            'name_color',
            [
                'label' => __('Name Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#222222',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-name' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'name_typography',
                'label' => __('Name Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-name',
                'responsive' => true,
            ]
        );
        $this->add_control(
            'dates_color',
            [
                'label' => __('Review Date Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#777777',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-date' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'dates_typography',
                'label' => __('Review Date Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-date',
                'responsive' => true,
            ]
        );
        $this->add_control(
            'varieties_color',
            [
                'label' => __('Varieties Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#777777',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-varieties' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'varieties_typography',
                'label' => __('Varieties Typography', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-varieties',
                'responsive' => true,
            ]
        );
        $this->end_controls_section();

        // Filter Style (background only)
        $this->start_controls_section(
            'section_style_filter',
            ['label' => __('Filter Area Background', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->add_control(
            'filter_bg_color',
            [
                'label' => __('Filter Background Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#f7f7f7',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-filter-sort' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'list_container_bg_color',
            [
                'label' => __('List Container Background Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} #rexreviews-list-container' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Filter Title Style
        $this->start_controls_section(
            'section_style_filter_sorttitle',
            ['label' => __('Filter Title Style', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->add_control(
            'filter_sorttitle_color',
            [
                'label' => __('Filter Title Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#444',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-filter-sort .label_filter, {{WRAPPER}} .rexreviews-filter-sort .label_sortby' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'filter_sorttitle_typography',
                'label' => __('Filter Title Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-filter-sort .label_filter, {{WRAPPER}} .rexreviews-filter-sort .label_sortby',
                'responsive' => true,
            ]
        );
        $this->add_responsive_control(
            'filter_sorttitle_paddings',
            [
                'label' => __('Filter Title Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-filter-sort' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'filter_sorttitle_margin',
            [
                'label' => __('Filter Title Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-filter-sort' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Selection Style (Current Selected)
        $this->start_controls_section(
            'section_style_selection',
            ['label' => __('Selection Style (Current Selected)', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->add_control(
            'filter_select_selection_bg_color',
            [
                'label' => __('Selection Background Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_selection_color',
            [
                'label' => __('Selection Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#111',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'filter_select_selection_typography',
                'label' => __('Selection Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected',
                'responsive' => true,
            ]
        );
        $this->add_responsive_control(
            'filter_select_selection_padding',
            [
                'label' => __('Selection Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'filter_select_selection_border_radius',
            [
                'label' => __('Selection Border Radius', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'filter_select_selection_border_width',
            [
                'label' => __('Selection Border Width', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'border-style: solid;',
                ],
            ]
        );
        $this->add_control(
            'filter_select_selection_border_style',
            [
                'label' => __('Selection Border Style', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid'  => __('Solid', 'rexreviews'),
                    'dashed' => __('Dashed', 'rexreviews'),
                    'dotted' => __('Dotted', 'rexreviews'),
                    'double' => __('Double', 'rexreviews'),
                    'none'   => __('None', 'rexreviews'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'border-style: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_selection_border_color',
            [
                'label' => __('Selection Border Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#bbb',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_selection_star_color',
            [
                'label' => __('Rated Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFD700',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected .rexreviews-ddstar.rated' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_selection_star_empty_color',
            [
                'label' => __('Empty Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#DDD',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-selected .rexreviews-ddstar.empty' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Dropdown Options Style
        $this->start_controls_section(
            'section_style_dropdown',
            ['label' => __('Dropdown Options Style', 'rexreviews'), 'tab' => Controls_Manager::TAB_STYLE]
        );
        $this->start_controls_tabs('dropdown_option_style_tabs');

        // Normal tab
        $this->start_controls_tab(
            'dropdown_option_style_normal',
            [
                'label' => __('Normal', 'rexreviews'),
            ]
        );
        $this->add_control(
            'filter_select_dropdown_bg_color',
            [
                'label' => __('Dropdown BG Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_color',
            [
                'label' => __('Dropdown Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#111',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'filter_select_dropdown_typography',
                'label' => __('Dropdown Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div',
                'responsive' => true,
            ]
        );
        $this->add_responsive_control(
            'filter_select_dropdown_star_size',
            [
                'label' => __('Rate Star Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 16, 'unit' => 'px'],
                'range' => [
                    'px' => ['min' => 8, 'max' => 64],
                    'em' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                ],
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options .rexreviews-ddstar' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab(
            'dropdown_option_style_hover',
            [
                'label' => __('Hover', 'rexreviews'),
            ]
        );
        $this->add_control(
            'filter_select_dropdown_bg_color_hover',
            [
                'label' => __('Hover BG Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#eee',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_color_hover',
            [
                'label' => __('Hover Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'filter_select_dropdown_typography_hover',
                'label' => __('Hover Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div:hover',
                'responsive' => true,
            ]
        );
        $this->add_responsive_control(
            'filter_select_dropdown_star_size_hover',
            [
                'label' => __('Rate Star Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 16, 'unit' => 'px'],
                'range' => [
                    'px' => ['min' => 8, 'max' => 64],
                    'em' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                ],
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div:hover .rexreviews-ddstar' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();

        // Active tab
        $this->start_controls_tab(
            'dropdown_option_style_active',
            [
                'label' => __('Active', 'rexreviews'),
            ]
        );
        $this->add_control(
            'filter_select_dropdown_bg_color_active',
            [
                'label' => __('Active BG Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#e5e5e5',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div.selected' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_color_active',
            [
                'label' => __('Active Font Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div.selected' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'filter_select_dropdown_typography_active',
                'label' => __('Active Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div.selected',
                'responsive' => true,
            ]
        );
        $this->add_responsive_control(
            'filter_select_dropdown_star_size_active',
            [
                'label' => __('Rate Star Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 16, 'unit' => 'px'],
                'range' => [
                    'px' => ['min' => 8, 'max' => 64],
                    'em' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                ],
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div.selected .rexreviews-ddstar' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'filter_select_dropdown_padding',
            [
                'label' => __('Dropdown Option Row Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options div' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'filter_select_dropdown_border_radius',
            [
                'label' => __('Dropdown Border Radius', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'filter_select_dropdown_border_width',
            [
                'label' => __('Dropdown Border Width', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_border_style',
            [
                'label' => __('Dropdown Border Style', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid'  => __('Solid', 'rexreviews'),
                    'dashed' => __('Dashed', 'rexreviews'),
                    'dotted' => __('Dotted', 'rexreviews'),
                    'double' => __('Double', 'rexreviews'),
                    'none'   => __('None', 'rexreviews'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options' => 'border-style: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_border_color',
            [
                'label' => __('Dropdown Border Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#bbb',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_star_color',
            [
                'label' => __('Rated Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FFD700',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options .rexreviews-ddstar.rated' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'filter_select_dropdown_star_empty_color',
            [
                'label' => __('Empty Star Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#DDD',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-custom-dropdown .rexreviews-dropdown-options .rexreviews-ddstar.empty' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Loading Style
        $this->start_controls_section(
            'section_style_loading',
            [
                'label' => __('Loading Style', 'rexreviews'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'ajax_button_align',
            [
                'label' => __('Button Alignment', 'rexreviews'),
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
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'display: block; margin-left: {{VALUE}}; margin-right: {{VALUE}};',
                    '{{WRAPPER}} .rexreviews-load-more-container' => 'text-align: {{VALUE}};',
                ],
                'prefix_class' => 'rexreviews-load-more-align-',
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_responsive_control(
            'ajax_button_padding',
            [
                'label' => __('Button Padding', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_responsive_control(
            'ajax_button_margin',
            [
                'label' => __('Button Margin', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_responsive_control(
            'ajax_button_border_radius',
            [
                'label' => __('Button Border Radius', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'ajax_button_typography',
                'label' => __('Button Text Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-load-more',
                'responsive' => true,
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_control(
            'ajax_button_text_color',
            [
                'label' => __('Button Text Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_responsive_control(
            'ajax_button_border_width',
            [
                'label' => __('Button Border Width', 'rexreviews'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_control(
            'ajax_button_border_style',
            [
                'label' => __('Button Border Style', 'rexreviews'),
                'type' => Controls_Manager::SELECT,
                'default' => 'solid',
                'options' => [
                    'solid'  => __('Solid', 'rexreviews'),
                    'dashed' => __('Dashed', 'rexreviews'),
                    'dotted' => __('Dotted', 'rexreviews'),
                    'double' => __('Double', 'rexreviews'),
                    'none'   => __('None', 'rexreviews'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'border-style: {{VALUE}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_control(
            'ajax_button_background_color',
            [
                'label' => __('Button Background Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#f7f7f7',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-load-more' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'ajax_review' => 'button',
                ],
            ]
        );
        $this->add_control(
            'loading_icon',
            [
                'label' => __('Loading Icon', 'rexreviews'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'default' => [
                    'value' => 'fas fa-spinner fa-spin',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'loading_style' => ['icon', 'icon_text'],
                ],
            ]
        );
        $this->add_control(
            'loading_icon_color',
            [
                'label' => __('Loading Icon Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-loading-indicator i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .rexreviews-loading-indicator img' => 'filter: brightness(0) invert(1) sepia(100%) saturate(10000%) hue-rotate(calc(360deg * ({{VALUE}} / #ffffff)));',
                ],
                'condition' => [
                    'loading_style' => ['icon', 'icon_text'],
                ],
            ]
        );
        $this->add_responsive_control(
            'loading_icon_size',
            [
                'label' => __('Loading Icon Size', 'rexreviews'),
                'type' => Controls_Manager::SLIDER,
                'default' => ['size' => 16, 'unit' => 'px'],
                'range' => [
                    'px' => ['min' => 8, 'max' => 64],
                    'em' => ['min' => 0.5, 'max' => 4, 'step' => 0.1],
                ],
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-loading-indicator i, {{WRAPPER}} .rexreviews-loading-indicator img' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'loading_style' => ['icon', 'icon_text'],
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'loading_text_typography',
                'label' => __('Loading Text Font', 'rexreviews'),
                'selector' => '{{WRAPPER}} .rexreviews-loading-indicator span',
                'responsive' => true,
                'condition' => [
                    'loading_style' => ['text', 'icon_text'],
                ],
            ]
        );
        $this->add_control(
            'loading_text_color',
            [
                'label' => __('Loading Text Color', 'rexreviews'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .rexreviews-loading-indicator span' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'loading_style' => ['text', 'icon_text'],
                ],
            ]
        );
        $this->end_controls_section();
    }

    // Render rating stars
    protected function render_stars($rating = 0) {
        $settings = $this->get_settings_for_display();
        $output = '<span class="rexreviews-stars" aria-label="' . esc_attr($rating . ' star rating') . '">';
        $icon = isset($settings['star_shape']) ? $settings['star_shape'] : [];
        $svg_rated = $svg_empty = '';
        if (!empty($icon['value'])) {
            $svg = '';
            if (isset($icon['library']) && $icon['library'] === 'svg' && !empty($icon['value'])) {
                ob_start();
                Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']);
                $svg = ob_get_clean();
            } else {
                $svg = '<i class="' . esc_attr($icon['value']) . '"></i>';
            }
            $svg_rated = '<span class="rated rexreviews-star-svg">'.$svg.'</span>';
            $svg_empty = '<span class="empty rexreviews-star-svg">'.$svg.'</span>';
        } else {
            $svg_rated = '<span class="rated">★</span>';
            $svg_empty = '<span class="empty">☆</span>';
        }
        for ($i = 1; $i <= 5; $i++) {
            $output .= ($i <= $rating) ? $svg_rated : $svg_empty;
        }
        $output .= '</span>';
        return $output;
    }

    // Render filter stars
    protected function render_filter_stars($value, $with_all_text = false) {
        $settings = $this->get_settings_for_display();
        $icon = isset($settings['star_shape']) ? $settings['star_shape'] : [];
        $svg_rated = $svg_empty = '';
        if (!empty($icon['value'])) {
            $svg = '';
            if (isset($icon['library']) && $icon['library'] === 'svg' && !empty($icon['value'])) {
                ob_start();
                Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']);
                $svg = ob_get_clean();
            } else {
                $svg = '<i class="' . esc_attr($icon['value']) . '"></i>';
            }
            $svg_rated = '<span class="rexreviews-ddstar rated">'.$svg.'</span>';
            $svg_empty = '<span class="rexreviews-ddstar empty">'.$svg.'</span>';
        } else {
            $svg_rated = '<span class="rexreviews-ddstar rated">★</span>';
            $svg_empty = '<span class="rexreviews-ddstar empty">☆</span>';
        }

        if ($value === 'all') {
            return $with_all_text ? '<span class="rexreviews-ddall">'.__('All', 'rexreviews').'</span>' : '';
        }
        $value = intval($value);
        if ($value < 1 || $value > 5) return '';

        $s = '';
        for ($i = 1; $i <= 5; $i++) {
            $s .= ($i <= $value) ? $svg_rated : $svg_empty;
        }
        return $s;
    }

    // Render custom dropdown
    protected function render_custom_dropdown($name, $options, $selected = '', $stars = false) {
        $uid = uniqid('rexreviews_dd_');
        $out = '<div class="rexreviews-custom-dropdown" data-name="' . esc_attr($name) . '" tabindex="0">';
        $current = isset($options[$selected]) ? $selected : array_key_first($options);

        if ($stars) {
            $out .= '<div class="rexreviews-dropdown-selected" data-value="'.esc_attr($current).'">' .
                ($current === 'all'
                    ? '<span class="rexreviews-ddall">'.__('All', 'rexreviews').'</span>'
                    : $this->render_filter_stars($current)
                ) . '</div>';
        } else {
            $out .= '<div class="rexreviews-dropdown-selected" data-value="'.esc_attr($current).'">' .
                esc_html($options[$current]) .
                '</div>';
        }

        $out .= '<div class="rexreviews-dropdown-options" style="display:none;">';
        foreach ($options as $key => $label) {
            $selected_class = $key == $selected ? ' selected' : '';
            if ($stars) {
                $option_html = $key === 'all'
                    ? '<span class="rexreviews-ddall">'.__('All', 'rexreviews').'</span>'
                    : $this->render_filter_stars($key);
                $out .= '<div data-value="'.esc_attr($key).'" tabindex="0" class="rexreviews-dropdown-option'.$selected_class.'">'.$option_html.'</div>';
            } else {
                $out .= '<div data-value="'.esc_attr($key).'" tabindex="0" class="rexreviews-dropdown-option'.$selected_class.'">'.esc_html($label).'</div>';
            }
        }
        $out .= '</div>';
        $out .= '</div>';
        return $out;
    }

    // Get total review count
    protected function get_total_reviews($product_id, $filter = 'all') {
        $args = [
            'post_id' => $product_id,
            'status'  => 'approve',
            'count'   => true,
        ];
        $total = get_comments($args);

        if ($filter !== 'all' && in_array($filter, ['1', '2', '3', '4', '5'])) {
            $args['meta_query'] = [
                [
                    'key' => 'rating',
                    'value' => intval($filter),
                    'compare' => '=',
                ],
            ];
            $total = get_comments($args);
        }

        return $total;
    }

    // Get reviews data
    protected function get_reviews_data($product_id, $settings, $offset = 0, $limit = 10) {
        $args = [
            'post_id' => $product_id,
            'status'  => 'approve',
            'number'  => $limit,
            'offset'  => $offset,
        ];
        $comments = get_comments($args);

        $reviews = [];
        foreach ($comments as $c) {
            $rating = get_comment_meta($c->comment_ID, 'rating', true);
            $rating = $rating ? intval($rating) : 0; // Ensure rating is an integer
            $date = date_i18n(get_option('date_format'), strtotime($c->comment_date));
            $is_verified = get_comment_meta($c->comment_ID, 'woocommerce_verified_purchase', true) === 'yes';
            $varieties = [];

            if (!empty($settings['show_varieties'])) {
                $review_product = wc_get_product($c->comment_post_ID);
                if ($review_product && $review_product->is_type('variation')) {
                    foreach ($review_product->get_attributes() as $attr_name => $value) {
                        $label = wc_attribute_label($attr_name);
                        $varieties[] = esc_html("{$label}: {$value}");
                    }
                }
            }

            $reviews[] = [
                'comment_id' => $c->comment_ID,
                'author' => esc_html($c->comment_author),
                'content' => esc_html($c->comment_content),
                'rating' => $rating,
                'date' => $date,
                'timestamp' => strtotime($c->comment_date),
                'is_verified' => $is_verified,
                'varieties' => $varieties,
            ];
        }
        return $reviews;
    }

    // Render reviews HTML
    protected function get_reviews_html($reviews, $settings) {
        if (empty($reviews)) {
            return '<div class="rexreviews-content">' . __('No reviews yet.', 'rexreviews') . '</div>';
        }

        $out = '<ul class="rexreviews-list">';
        foreach ($reviews as $review) {
            $verified_icon = (!empty($settings['show_verified_icon']) && $review['is_verified']) ? ' <span class="rexreviews-verified-icon" title="Verified Customer" aria-label="Verified Customer">✔️</span>' : '';
            $varieties_html = '';
            if (!empty($settings['show_varieties']) && !empty($review['varieties'])) {
                $varieties_html = '<div class="rexreviews-varieties">' . implode(', ', $review['varieties']) . '</div>';
            }
            $name_date_html = '<span class="rexreviews-name">' . $review['author'] . '</span>';
            $name_date_html .= $verified_icon;
            if (!empty($settings['show_date'])) {
                $name_date_html .= ' <span class="rexreviews-date">| ' . $review['date'] . '</span>';
            }
            $comments_html = '';
            if (!empty($settings['show_comments'])) {
                $comments_html = '<span class="rexreviews-content">' . $review['content'] . '</span>';
            }
            $rating_html = '';
            if (!empty($settings['show_rating']) && $review['rating']) {
                $rating_html = $this->render_stars($review['rating']);
            }
            $out .= '<li class="rexreviews-item">';
            switch ($settings['review_layout']) {
                case 'option1':
                    $out .= '<div>' . $name_date_html . '</div>';
                    $out .= $rating_html ? '<div>' . $rating_html . '</div>' : '';
                    $out .= $comments_html ? '<div>' . $comments_html . '</div>' : '';
                    break;
                case 'option2':
                    $out .= '<div>' . $name_date_html . '</div>';
                    $out .= $comments_html ? '<div>' . $comments_html . '</div>' : '';
                    $out .= $rating_html ? '<div>' . $rating_html . '</div>' : '';
                    break;
                case 'option3':
                    $out .= $comments_html ? '<div>' . $comments_html . '</div>' : '';
                    $out .= $rating_html ? '<div>' . $rating_html . '</div>' : '';
                    $out .= '<div>' . $name_date_html . '</div>';
                    break;
                case 'option4':
                    $out .= $comments_html ? '<div>' . $comments_html . '</div>' : '';
                    $out .= '<div>' . $name_date_html . '</div>';
                    $out .= $rating_html ? '<div>' . $rating_html . '</div>' : '';
                    break;
            }
            $out .= $varieties_html;
            $out .= '</li>';
        }
        $out .= '</ul>';
        return $out;
    }

    public function render() {
        global $product;
        if (!$product) return;
        $settings = $this->get_settings_for_display();
        $product_id = $product->get_id();
        $limit = isset($settings['review_pagination']['size']) ? intval($settings['review_pagination']['size']) : 10;
        $total_reviews = $this->get_total_reviews($product_id);
        $initial_reviews = $this->get_reviews_data($product_id, $settings, 0, 100); // Load first 100 reviews
        $display_reviews = array_slice($initial_reviews, 0, $limit); // Show first page

        $filter_options = [
            'all' => __('All', 'rexreviews'),
            '5'   => 5,
            '4'   => 4,
            '3'   => 3,
            '2'   => 2,
            '1'   => 1
        ];
        $sort_options = [
            'newest' => __('Newest', 'rexreviews'),
            'oldest' => __('Oldest', 'rexreviews'),
            'highest' => __('Highest Rating', 'rexreviews'),
            'lowest'  => __('Lowest Rating', 'rexreviews'),
        ];

        ?>
        <style>
            .rexreviews-custom-dropdown { position:relative; min-width:120px; user-select:none; }
            .rexreviews-custom-dropdown .rexreviews-dropdown-selected {
                border: 1px solid #bbb;
                padding: 8px 24px 8px 12px;
                border-radius: 4px;
                cursor: pointer;
                background: #fff;
                position: relative;
            }
            .rexreviews-custom-dropdown .rexreviews-dropdown-selected:after {
                content: "";
                position: absolute; right: 10px; top: 50%; 
                border: 6px solid transparent;
                border-top: 7px solid #999;
            }
            .rexreviews-custom-dropdown .rexreviews-dropdown-options {
                position:absolute; left:0; top:calc(100% + 3px); width:100%;
                background:#fff; z-index:99; box-shadow:0 2px 12px rgba(0,0,0,0.1);
                border:1px solid #bbb; border-radius:4px; overflow:hidden;
            }
            .rexreviews-custom-dropdown .rexreviews-dropdown-options div {
                cursor:pointer; padding:8px 12px; transition:background 0.1s;
            }
            .rexreviews-custom-dropdown .rexreviews-dropdown-options div:hover,
            .rexreviews-custom-dropdown .rexreviews-dropdown-options div.selected {
                background:#eee;
            }
            .rexreviews-list { list-style: none; padding-left: 0; }
            .rexreviews-load-more {
                cursor: pointer;
                text-align: center;
                max-width: 200px;
            }
            .rexreviews-load-more:hover {
                opacity: 0.8;
            }
            .rexreviews-load-more.loading {
                opacity: 0.6;
                cursor: not-allowed;
            }
            .rexreviews-load-more-container {
                margin-top: 20px;
            }
            .rexreviews-loading-indicator {
                display: none;
                align-items: center;
                justify-content: center;
                gap: 8px;
                margin-top: 20px;
            }
            .rexreviews-loading-indicator.loading {
                display: flex;
            }
        </style>
        <div class="rexreviews-filter-sort" style="display:flex;gap:16px;flex-wrap:wrap;align-items:center">
            <div>
                <div class="label_filter"><?php _e('Filter by rating:', 'rexreviews'); ?></div>
                <?php echo $this->render_custom_dropdown('rating', $filter_options, 'all', true); ?>
            </div>
            <div>
                <div class="label_sortby"><?php _e('Sort by:', 'rexreviews'); ?></div>
                <?php echo $this->render_custom_dropdown('sort', $sort_options, 'newest'); ?>
            </div>
        </div>
        <div id="rexreviews-list-container" data-settings="<?php echo esc_attr(json_encode($settings)); ?>" 
             data-product-id="<?php echo esc_attr($product_id); ?>" 
             data-limit="<?php echo esc_attr($limit); ?>" 
             data-total-reviews="<?php echo esc_attr($total_reviews); ?>">
            <?php echo $this->get_reviews_html($display_reviews, $settings); ?>
        </div>
        <?php if ($settings['ajax_review'] === 'button' && count($initial_reviews) < $total_reviews) : ?>
            <div class="rexreviews-load-more-container">
                <button class="rexreviews-load-more"><?php _e('Load More', 'rexreviews'); ?></button>
            </div>
        <?php endif; ?>
        <div class="rexreviews-loading-indicator">
            <?php if ($settings['loading_style'] === 'icon' || $settings['loading_style'] === 'icon_text') : ?>
                <?php Icons_Manager::render_icon($settings['loading_icon'], ['aria-hidden' => 'true']); ?>
            <?php endif; ?>
            <?php if ($settings['loading_style'] === 'text' || $settings['loading_style'] === 'icon_text') : ?>
                <span><?php echo esc_html($settings['loading_text']); ?></span>
            <?php endif; ?>
        </div>
        <script>
        (function(){
            var settings = <?php echo json_encode($settings); ?>;
            var productId = <?php echo json_encode($product_id); ?>;
            var limit = <?php echo json_encode($limit); ?>;
            var totalReviews = <?php echo json_encode($total_reviews); ?>;
            var reviewArray = <?php echo json_encode($initial_reviews); ?>;
            var offset = 100; // Initial offset after loading first 100
            var isLoading = false;
            var ajaxMode = '<?php echo esc_js($settings['ajax_review']); ?>';

            function closeDropdowns(except) {
                document.querySelectorAll('.rexreviews-custom-dropdown .rexreviews-dropdown-options').forEach(function(opt){
                    if (!except || except !== opt) opt.style.display = 'none';
                });
            }
            document.addEventListener('click', function(e){
                if (!e.target.closest('.rexreviews-custom-dropdown')) closeDropdowns();
            });

            document.querySelectorAll('.rexreviews-custom-dropdown').forEach(function(dd){
                var sel = dd.querySelector('.rexreviews-dropdown-selected');
                var opts = dd.querySelector('.rexreviews-dropdown-options');
                sel && sel.addEventListener('click', function(e){
                    e.stopPropagation();
                    var display = opts.style.display === 'block' ? 'none' : 'block';
                    closeDropdowns(display === 'block' ? opts : null);
                    opts.style.display = display;
                });
                opts && opts.querySelectorAll('div').forEach(function(opt){
                    opt.addEventListener('click', function(){
                        sel.innerHTML = opt.innerHTML;
                        sel.dataset.value = opt.dataset.value;
                        opts.querySelectorAll('div').forEach(function(o){o.classList.remove('selected');});
                        opt.classList.add('selected');
                        opts.style.display = 'none';
                        dd.dispatchEvent(new CustomEvent('rexreviews:change', {detail:opt.dataset.value}));
                        refreshReviews();
                    });
                });
            });

            function getDropdownValue(name) {
                var dd = document.querySelector('.rexreviews-custom-dropdown[data-name="'+name+'"]');
                if (!dd) return '';
                var sel = dd.querySelector('.rexreviews-dropdown-selected');
                if (sel && sel.dataset.value) return sel.dataset.value;
                var opt = dd.querySelector('.rexreviews-dropdown-options .selected');
                return opt ? opt.dataset.value : '';
            }

            function applyFilterAndSort(reviews) {
                var filter = getDropdownValue('rating');
                var sort = getDropdownValue('sort');
                
                // Apply filter
                var filteredReviews = reviews;
                if (filter !== 'all') {
                    var filterValue = parseInt(filter); // Ensure filter is an integer
                    filteredReviews = reviews.filter(function(review) {
                        return review.rating === filterValue; // Strict comparison with integer
                    });
                }

                // Apply sort
                filteredReviews.sort(function(a, b) {
                    if (sort === 'newest') return b.timestamp - a.timestamp;
                    if (sort === 'oldest') return a.timestamp - b.timestamp;
                    if (sort === 'highest') return b.rating - a.rating;
                    if (sort === 'lowest') return a.rating - b.rating;
                    return 0;
                });

                return filteredReviews;
            }

            function refreshReviews() {
                var container = document.getElementById('rexreviews-list-container');
                var filteredReviews = applyFilterAndSort(reviewArray);
                var displayReviews = filteredReviews.slice(0, limit);
                
                // Update total reviews for filtered view
                getTotalReviews(function(total) {
                    container.dataset.totalReviews = total;
                    container.innerHTML = renderReviewsHTML(displayReviews);
                    
                    // Update load more button visibility
                    var loadMoreContainer = document.querySelector('.rexreviews-load-more-container');
                    if (ajaxMode === 'button' && reviewArray.length < total) {
                        if (!loadMoreContainer) {
                            loadMoreContainer = document.createElement('div');
                            loadMoreContainer.className = 'rexreviews-load-more-container';
                            var btn = document.createElement('button');
                            btn.className = 'rexreviews-load-more';
                            btn.textContent = '<?php _e('Load More', 'rexreviews'); ?>';
                            loadMoreContainer.appendChild(btn);
                            container.parentNode.appendChild(loadMoreContainer);
                            btn.addEventListener('click', function() { loadReviews(); });
                        }
                    } else if (loadMoreContainer && (reviewArray.length >= total)) {
                        loadMoreContainer.remove();
                    }
                });
            }

            function renderReviewsHTML(reviews) {
                if (!reviews.length) {
                    return '<div class="rexreviews-content"><?php _e('No reviews yet.', 'rexreviews'); ?></div>';
                }

                var html = '<ul class="rexreviews-list">';
                reviews.forEach(function(review) {
                    var verifiedIcon = <?php echo json_encode(!empty($settings['show_verified_icon'])); ?> && review.is_verified 
                        ? ' <span class="rexreviews-verified-icon" title="Verified Customer" aria-label="Verified Customer">✔️</span>' 
                        : '';
                    var varietiesHtml = '';
                    if (<?php echo json_encode(!empty($settings['show_varieties'])); ?> && review.varieties.length) {
                        varietiesHtml = '<div class="rexreviews-varieties">' + review.varieties.join(', ') + '</div>';
                    }
                    var nameDateHtml = '<span class="rexreviews-name">' + review.author + '</span>' + verifiedIcon;
                    if (<?php echo json_encode(!empty($settings['show_date'])); ?>) {
                        nameDateHtml += ' <span class="rexreviews-date">| ' + review.date + '</span>';
                    }
                    var commentsHtml = <?php echo json_encode(!empty($settings['show_comments'])); ?>
                        ? '<span class="rexreviews-content">' + review.content + '</span>'
                        : '';
                    var ratingHtml = <?php echo json_encode(!empty($settings['show_rating'])); ?> && review.rating
                        ? renderStars(review.rating)
                        : '';

                    html += '<li class="rexreviews-item">';
                    switch (settings.review_layout) {
                        case 'option1':
                            html += '<div>' + nameDateHtml + '</div>';
                            html += ratingHtml ? '<div>' + ratingHtml + '</div>' : '';
                            html += commentsHtml ? '<div>' + commentsHtml + '</div>' : '';
                            break;
                        case 'option2':
                            html += '<div>' + nameDateHtml + '</div>';
                            html += commentsHtml ? '<div>' + commentsHtml + '</div>' : '';
                            html += ratingHtml ? '<div>' + ratingHtml + '</div>' : '';
                            break;
                        case 'option3':
                            html += commentsHtml ? '<div>' + commentsHtml + '</div>' : '';
                            html += ratingHtml ? '<div>' + ratingHtml + '</div>' : '';
                            html += '<div>' + nameDateHtml + '</div>';
                            break;
                        case 'option4':
                            html += commentsHtml ? '<div>' + commentsHtml + '</div>' : '';
                            html += '<div>' + nameDateHtml + '</div>';
                            html += ratingHtml ? '<div>' + ratingHtml + '</div>' : '';
                            break;
                    }
                    html += varietiesHtml;
                    html += '</li>';
                });
                html += '</ul>';
                return html;
            }

            function getTotalReviews(callback) {
                var filter = getDropdownValue('rating');
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 400) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            callback(response.data.total);
                        }
                    }
                };
                xhr.send('action=rexreviews_get_total_reviews&product_id=' + encodeURIComponent(productId) + '&filter=' + encodeURIComponent(filter));
            }

            function loadReviews() {
                if (isLoading) return;
                var currentTotal = parseInt(document.getElementById('rexreviews-list-container').dataset.totalReviews) || totalReviews;
                if (reviewArray.length >= currentTotal) {
                    var loadMoreBtn = document.querySelector('.rexreviews-load-more');
                    if (loadMoreBtn) loadMoreBtn.parentNode.remove();
                    return;
                }

                isLoading = true;
                var loadMoreBtn = document.querySelector('.rexreviews-load-more');
                var loadingIndicator = document.querySelector('.rexreviews-loading-indicator');
                if (loadMoreBtn) loadMoreBtn.classList.add('loading');
                if (loadingIndicator) loadingIndicator.classList.add('loading');

                var xhr = new XMLHttpRequest();
                xhr.open('POST', '<?php echo admin_url('admin-ajax.php'); ?>', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 400) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            reviewArray = reviewArray.concat(response.data.reviews);
                            offset += response.data.reviews.length;
                            refreshReviews();
                        }
                    }
                    isLoading = false;
                    if (loadMoreBtn) loadMoreBtn.classList.remove('loading');
                    if (loadingIndicator) loadingIndicator.classList.remove('loading');
                };
                xhr.onerror = function() {
                    isLoading = false;
                    if (loadMoreBtn) loadMoreBtn.classList.remove('loading');
                    if (loadingIndicator) loadingIndicator.classList.remove('loading');
                };

                var data = 'action=rexreviews_load_more_reviews' +
                    '&product_id=' + encodeURIComponent(productId) +
                    '&offset=' + encodeURIComponent(offset) +
                    '&limit=100' +
                    '&settings=' + encodeURIComponent(JSON.stringify(settings));
                xhr.send(data);
            }

            function renderStars(rating) {
                var icon = <?php echo json_encode(isset($settings['star_shape']) ? $settings['star_shape'] : []); ?>;
                var svgRated = '<span class="rated">★</span>';
                var svgEmpty = '<span class="empty">☆</span>';
                if (icon.value) {
                    var svg = icon.library === 'svg' ? '<img src="' + icon.value + '" aria-hidden="true" style="width:1em;height:1em;"/>' : '<i class="' + icon.value + '"></i>';
                    svgRated = '<span class="rated rexreviews-star-svg">' + svg + '</span>';
                    svgEmpty = '<span class="empty rexreviews-star-svg">' + svg + '</span>';
                }
                var out = '<span class="rexreviews-stars" aria-label="' + rating + ' star rating">';
                for (var i = 1; i <= 5; i++) {
                    out += (i <= rating) ? svgRated : svgEmpty;
                }
                out += '</span>';
                return out;
            }

            // Handle button-based loading
            var loadMoreBtn = document.querySelector('.rexreviews-load-more');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() { loadReviews(); });
            }

            // Handle auto-loading
            if (ajaxMode === 'auto') {
                window.addEventListener('scroll', function() {
                    var container = document.getElementById('rexreviews-list-container');
                    if (!container) return;
                    var rect = container.getBoundingClientRect();
                    var isAtBottom = rect.bottom <= window.innerHeight + 100;
                    if (isAtBottom && !isLoading) {
                        loadReviews();
                    }
                });
            }
        })();
        </script>
        <?php
    }
}

// AJAX handler for loading more reviews
add_action('wp_ajax_rexreviews_load_more_reviews', 'rexreviews_load_more_reviews');
add_action('wp_ajax_nopriv_rexreviews_load_more_reviews', 'rexreviews_load_more_reviews');

function rexreviews_load_more_reviews() {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 100;
    $settings = isset($_POST['settings']) ? json_decode(stripslashes($_POST['settings']), true) : [];

    if (!$product_id) {
        wp_send_json_error();
        return;
    }

    $args = [
        'post_id' => $product_id,
        'status'  => 'approve',
        'number'  => $limit,
        'offset'  => $offset,
    ];
    $comments = get_comments($args);

    $reviews = [];
    foreach ($comments as $c) {
        $rating = get_comment_meta($c->comment_ID, 'rating', true);
        $rating = $rating ? intval($rating) : 0; // Ensure rating is an integer
        $date = date_i18n(get_option('date_format'), strtotime($c->comment_date));
        $is_verified = get_comment_meta($c->comment_ID, 'woocommerce_verified_purchase', true) === 'yes';
        $varieties = [];

        if (!empty($settings['show_varieties'])) {
            $review_product = wc_get_product($c->comment_post_ID);
            if ($review_product && $review_product->is_type('variation')) {
                foreach ($review_product->get_attributes() as $attr_name => $value) {
                    $label = wc_attribute_label($attr_name);
                    $varieties[] = esc_html("{$label}: {$value}");
                }
            }
        }

        $reviews[] = [
            'comment_id' => $c->comment_ID,
            'author' => esc_html($c->comment_author),
            'content' => esc_html($c->comment_content),
            'rating' => $rating,
            'date' => $date,
            'timestamp' => strtotime($c->comment_date),
            'is_verified' => $is_verified,
            'varieties' => $varieties,
        ];
    }

    wp_send_json_success([
        'reviews' => $reviews,
        'has_more' => count($reviews) >= $limit
    ]);
}

// AJAX handler for getting total reviews
add_action('wp_ajax_rexreviews_get_total_reviews', 'rexreviews_get_total_reviews');
add_action('wp_ajax_nopriv_rexreviews_get_total_reviews', 'rexreviews_get_total_reviews');

function rexreviews_get_total_reviews() {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $filter = isset($_POST['filter']) ? sanitize_text_field($_POST['filter']) : 'all';

    if (!$product_id) {
        wp_send_json_error();
        return;
    }

    $args = [
        'post_id' => $product_id,
        'status'  => 'approve',
        'count'   => true,
    ];

    if ($filter !== 'all' && in_array($filter, ['1', '2', '3', '4', '5'])) {
        $args['meta_query'] = [
            [
                'key' => 'rating',
                'value' => intval($filter),
                'compare' => '=',
            ],
        ];
    }

    $total = get_comments($args);
    wp_send_json_success(['total' => $total]);
}

function render_stars_for_ajax($rating, $settings) {
    $output = '<span class="rexreviews-stars" aria-label="' . esc_attr($rating . ' star rating') . '">';
    $icon = isset($settings['star_shape']) ? $settings['star_shape'] : [];
    $svg_rated = $svg_empty = '';
    if (!empty($icon['value'])) {
        $svg = $icon['library'] === 'svg' ? '<img src="' . esc_url($icon['value']) . '" aria-hidden="true" style="width:1em;height:1em;"/>' : '<i class="' . esc_attr($icon['value']) . '"></i>';
        $svg_rated = '<span class="rated rexreviews-star-svg">' . $svg . '</span>';
        $svg_empty = '<span class="empty rexreviews-star-svg">' . $svg . '</span>';
    } else {
        $svg_rated = '<span class="rated">★</span>';
        $svg_empty = '<span class="empty">☆</span>';
    }
    for ($i = 1; $i <= 5; $i++) {
        $output .= ($i <= $rating) ? $svg_rated : $svg_empty;
    }
    $output .= '</span>';
    return $output;
}

endif;
?>