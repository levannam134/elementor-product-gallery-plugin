<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Elementor header Banner Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class Elementor_Header_Banner_Widget extends \Elementor\Widget_Base
{

    /**
     * Get widget name.
     *
     * Retrieve header Banner widget name.
     *
     * @since 1.0.0
     * @access public
     * @return string Widget name.
     */
    public function get_name(): string
    {
        return 'headerBanner';
    }

    /**
     * Get widget title.
     *
     * Retrieve header Banner widget title.
     *
     * @since 1.0.0
     * @access public
     * @return string Widget title.
     */
    public function get_title(): string
    {
        return esc_html__('header Banner', 'init-child-theme');
    }

    /**
     * Get widget icon.
     *
     * Retrieve headerBanner widget icon.
     *
     * @since 1.0.0
     * @access public
     * @return string Widget icon.
     */
    public function get_icon(): string
    {
        return 'eicon-site-title';
    }

    /**
     * Get widget categories.
     *
     * Retrieve the list of categories the headerBanner widget belongs to.
     *
     * @since 1.0.0
     * @access public
     * @return array Widget categories.
     */
    public function get_categories(): array
    {
        return ['general'];
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the header Banner widget belongs to.
     *
     * @since 1.0.0
     * @access public
     * @return array Widget keywords.
     */
    public function get_keywords(): array
    {
        return ['header_banner', 'layout', 'title', 'title_size', 'desc', 'btn_title', 'btn_link'];
    }

    /**
     * Get custom help URL.
     *
     * Retrieve a URL where the user can get more information about the widget.
     *
     * @since 1.0.0
     * @access public
     * @return string Widget help URL.
     */
    public function get_custom_help_url(): string
    {
        return 'https://developers.elementor.com/docs/widgets/';
    }

    /**
     * Whether the widget requires inner wrapper.
     *
     * Determine whether to optimize the DOM size.
     *
     * @since 1.0.0
     * @access public
     * @return bool Whether to optimize the DOM size.
     */
    public function has_widget_inner_wrapper(): bool
    {
        return false;
    }

    /**
     * Whether the element returns dynamic content.
     *
     * Determine whether to cache the element output or not.
     *
     * @since 1.0.0
     * @access protected
     * @return bool Whether to cache the element output.
     */
    protected function is_dynamic_content(): bool
    {
        return false;
    }

    /**
     * Register header Banner widget controls.
     *
     * Add input fields to allow the user to customize the widget settings.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function register_controls(): void
    {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'init-child-theme'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout',
            [
                'label' => esc_html__('Layout', 'child-theme'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'full' => 'Full Width',
                    'boxed' => 'Boxed',
                ],
                'default' => 'full',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'init-child-theme'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'input_type' => 'text',
                'placeholder' => esc_html__('Title', 'init-child-theme'),
            ]
        );

        $this->add_control(
            'title_size',
            [
                'label' => esc_html__('Title HTML Tag', 'elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                ],
                'default' => 'h2',
            ]
        );

        $this->add_control(
            'desc',
            [
                'label' => esc_html__('Description', 'init-child-theme'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'input_type' => 'text',
                'placeholder' => esc_html__('Description', 'init-child-theme'),
            ]
        );

        $this->add_control(
            'btn_title',
            [
                'label' => esc_html__('CTA Title', 'init-child-theme'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'input_type' => 'text',
                'placeholder' => esc_html__('Button', 'init-child-theme'),
            ]
        );

        $this->add_control(
            'btn_link',
            [
                'label' => esc_html__('CTA Link', 'init-child-theme'),
                'type' => \Elementor\Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->end_controls_section();

    }

    /**
     * Render header Banner widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $layout = '';
        $heading_classes = '';
        if ($settings['layout'] === 'boxed') {
            $layout = 'bg-secondary p-6 lg:p-8 rounded-[12px]';
            $heading_classes = 'heading-lv-2';
        }
        if ($settings['layout'] === 'full') {
            $layout = 'bg-linear-to-r from-secondary to-primary p-6 lg:p-8 lg:p-16';
            $heading_classes = 'heading-lv-1';
        }


        ?>
        <div class="header-banner-elementor-widget text-white text-center shadow-lg mb-6 <?php echo esc_attr($layout); ?>">

            <?php if (!empty($settings['title'])): ?>
                <?php
                $title = $settings['title'];
                $this->add_render_attribute('title', 'class', 'mb-2 ' . esc_attr($heading_classes));
                $title_html = sprintf('<%1$s %2$s>%3$s</%1$s>', \Elementor\Utils::validate_html_tag($settings['title_size']), $this->get_render_attribute_string('title'), esc_html($title));
                ?>
                <?php echo $title_html; ?>
            <?php endif; ?>

            <?php if (!empty($settings['desc'])): ?>
                <p class="header-banner-desc font-medium mb-6"><?php echo esc_html($settings['desc']); ?></p>
            <?php endif; ?>

            <?php if (!empty($settings['btn_title'])): ?>
                <a href="<?php echo esc_html($settings['btn_link']['url'] ? $settings['btn_link']['url'] : '#') ?>"
                    target="<?php echo esc_attr($settings['btn_link']['is_external'] ? '_blank' : '_self'); ?>"
                    rel="<?php echo esc_attr($settings['btn_link']['nofollow'] ? 'nofollow' : ''); ?>" class="custom-btn">
                    <?php echo esc_html($settings['btn_title']); ?>
                </a>
            <?php endif; ?>
        </div>
        <?php
    }

}