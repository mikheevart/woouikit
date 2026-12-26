<?php
function oc_uikit_scripts(){
    // Подключение UIkit CSS
    wp_enqueue_style( 'uikit-css', get_template_directory_uri() . '/assets/css/uikit.min.css', array(), '3.x' );
    
    // ИСПРАВЛЕНО: Добавляем time() вместо '1.0', чтобы сбрасывать кэш при каждом обновлении страницы
    wp_enqueue_style( 'main-style', get_stylesheet_uri(), array('uikit-css'), time() );

    // Подключение UIkit JS
    wp_enqueue_script( 'uikit-js', get_template_directory_uri() . '/assets/js/uikit.min.js', array(), '3.x', true );
    wp_enqueue_script( 'uikit-icons-js', get_template_directory_uri() . '/assets/js/uikit-icons.min.js', array('uikit-js'), '3.x', true );
}
add_action( 'wp_enqueue_scripts', 'oc_uikit_scripts' );

function oc_uikit_setup() {
    // Поддержка заголовков, миниатюр, меню и WooCommerce
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    
    register_nav_menus(array(
        'primary_categories' => 'Главное меню категорий (как в OpenCart)',
        'top_links'          => 'Верхняя панель (Личный кабинет, Закладки)'
    ));
}
add_action('after_setup_theme', 'oc_uikit_setup');

function oc_uikit_customize_slider( $wp_customize ) {
    $wp_customize->add_section( 'home_slider_section', array(
        'title'    => 'Слайдер на главной',
        'priority' => 30,
    ) );

    for ( $i = 1; $i <= 3; $i++ ) {
        // 1. Картинка
        $wp_customize->add_setting( "home_slide_img_$i", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "home_slide_img_$i", array(
            'label'    => "Слайд №$i — Изображение",
            'section'  => 'home_slider_section',
            'settings' => "home_slide_img_$i",
        ) ) );

        // 2. Заголовок
        $wp_customize->add_setting( "home_slide_title_$i", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( "home_slide_title_$i", array(
            'label'   => "Слайд №$i — Заголовок",
            'section' => 'home_slider_section',
            'type'    => 'text',
        ) );

        // 3. Описание
        $wp_customize->add_setting( "home_slide_desc_$i", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ) );
        $wp_customize->add_control( "home_slide_desc_$i", array(
            'label'   => "Слайд №$i — Текст описания",
            'section' => 'home_slider_section',
            'type'    => 'textarea',
        ) );

        // 4. Текст кнопки
        $wp_customize->add_setting( "home_slide_btn_text_$i", array(
            'default'           => 'Подробнее',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( "home_slide_btn_text_$i", array(
            'label'   => "Слайд №$i — Текст кнопки",
            'section' => 'home_slider_section',
            'type'    => 'text',
        ) );

        // 5. Ссылка кнопки
        $wp_customize->add_setting( "home_slide_link_$i", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( "home_slide_link_$i", array(
            'label'   => "Слайд №$i — Ссылка кнопки",
            'section' => 'home_slider_section',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'oc_uikit_customize_slider' );


add_filter( 'woocommerce_add_to_cart_fragments', 'uikit_header_add_to_cart_fragment' );
function uikit_header_add_to_cart_fragment( $fragments ) {
    ob_start();
    ?>
    <span id="cart-total-text">
        Товаров: <?php echo WC()->cart->get_cart_contents_count(); ?> (<?php echo WC()->cart->get_cart_total(); ?>)
    </span>
    <?php
    $fragments['#cart-total-text'] = ob_get_clean();
    return $fragments;
}

// Скрываем стандартные браузерные стрелки у input[type=number] и выстраиваем форму в ряд
add_action( 'wp_head', 'uikit_custom_qty_styles' );
function uikit_custom_qty_styles() {
    ?>
    <style>
        .quantity input[type="number"]::-webkit-inner-spin-button,
        .quantity input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .quantity input[type="number"] {
            -moz-appearance: textfield;
        }
        /* Выстраиваем блок количества и кнопку "В корзину" в одну строку */
        form.cart {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
    </style>
    <?php
}

// JS-обработчик кликов по кнопкам + и -
add_action( 'wp_footer', 'uikit_custom_qty_script' );
function uikit_custom_qty_script() {
    ?>
    <script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.qty-btn');
        if (!btn) return;

        const container = btn.closest('.quantity');
        const input = container.querySelector('input.qty');
        if (!input) return;

        let val = parseFloat(input.value) || 0;
        const min = parseFloat(input.getAttribute('min')) || 1;
        const max = parseFloat(input.getAttribute('max'));
        const step = parseFloat(input.getAttribute('step')) || 1;

        if (btn.classList.contains('plus')) {
            if (max && (val + step > max)) {
                input.value = max;
            } else {
                input.value = val + step;
            }
        } else if (btn.classList.contains('minus')) {
            if (val - step < min) {
                input.value = min;
            } else {
                input.value = val - step;
            }
        }

        // Уведомляем WooCommerce об изменении значения (важно для корзины)
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
    </script>
    <?php
}

add_filter( 'woocommerce_product_single_add_to_cart_text', function() {
    return 'Купить';
});

// Добавляем классы UIkit к кнопке отправки формы товара через JS при загрузке
add_action( 'wp_footer', function() {
    ?>
    <script>
        document.querySelectorAll('.single_add_to_cart_button').forEach(btn => {
            btn.classList.add('uk-button', 'uk-button-primary');
        });
    </script>
    <?php
});
// Адаптация меню WordPress под разметку выпадающих списков UIkit 3
class UIkit_Navbar_Walker extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<div class="uk-navbar-dropdown"><ul class="uk-nav uk-navbar-dropdown-nav">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul></div>';
    }
}
function my_uikit_customize_brands( $wp_customize ) {
    $wp_customize->add_section( 'home_brands_section', array(
        'title'    => 'Бренды (Производители)',
        'priority' => 35,
    ) );

    for ( $b = 1; $b <= 8; $b++ ) {
        // Логотип бренда
        $wp_customize->add_setting( "home_brand_img_$b", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "home_brand_img_$b", array(
            'label'    => "Бренд №$b — Логотип",
            'section'  => 'home_brands_section',
            'settings' => "home_brand_img_$b",
        ) ) );

        // Ссылка бренда
        $wp_customize->add_setting( "home_brand_link_$b", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( "home_brand_link_$b", array(
            'label'   => "Бренд №$b — Ссылка (необязательно)",
            'section' => 'home_brands_section',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'my_uikit_customize_brands' );


// Walker для мобильного аккордеон-меню UIkit 3
class UIkit_Mobile_Walker extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="uk-nav-sub">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array( 'menu-item-has-children', $classes );

        if ( $has_children ) {
            $classes[] = 'uk-parent';
        }

        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
        $output .= '<li class="' . esc_attr( $class_names ) . '">';

        $attributes  = ! empty( $item->url ) ? ' href="' . esc_attr( $item->url ) . '"' : '';
        $title = apply_filters( 'the_title', $item->title, $item->ID );

        // Добавляем стрелку раскрытия, если есть подкатегории
        $icon = $has_children ? ' <span uk-nav-parent-icon></span>' : '';
        $output .= '<a' . $attributes . '>' . $title . $icon . '</a>';
    }
}
function oc_uikit_register_footer_widgets() {
    $columns = array(
        'footer-1' => 'Подвал: Колонка 1 (Информация)',
        'footer-2' => 'Подвал: Колонка 2 (Служба поддержки)',
        'footer-3' => 'Подвал: Колонка 3 (Дополнительно)',
        'footer-4' => 'Подвал: Колонка 4 (Личный кабинет)',
    );

    foreach ( $columns as $id => $name ) {
        register_sidebar( array(
            'name'          => $name,
            'id'            => $id,
            'before_widget' => '<div class="uk-margin-small-bottom">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="uk-h5 uk-text-bold uk-margin-small-bottom">',
            'after_title'   => '</h4>',
        ) );
    }
}
add_action( 'widgets_init', 'oc_uikit_register_footer_widgets' );

function oc_uikit_register_shop_sidebar() {
    register_sidebar( array(
        'name'          => 'Сайдбар каталога (Фильтры)',
        'id'            => 'shop-sidebar',
        'before_widget' => '<div class="uk-card uk-card-default uk-card-body uk-card-small uk-margin-bottom">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="uk-h5 uk-text-bold uk-margin-small-bottom">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'oc_uikit_register_shop_sidebar' );


add_filter( 'woocommerce_form_field_args', 'my_uikit_wc_form_field_args', 10, 3 );
function my_uikit_wc_form_field_args( $args, $key, $value ) {
    switch ( $args['type'] ) {
        case 'select':
        case 'country':
        case 'state':
            $args['input_class'][] = 'uk-select';
            break;
        case 'textarea':
            $args['input_class'][] = 'uk-textarea';
            break;
        case 'checkbox':
        case 'radio':
            break;
        default:
            $args['input_class'][] = 'uk-input';
            break;
    }
    $args['label_class'][] = 'uk-form-label uk-text-bold';
    return $args;
}
add_filter( 'https_ssl_verify', '__return_false' );


// 1. JS-скрипт для AJAX-добавления в корзину на странице товара
add_action( 'wp_footer', 'oc_uikit_single_product_ajax_add_to_cart' );
function oc_uikit_single_product_ajax_add_to_cart() {
    if ( ! is_product() ) {
        return;
    }
    $cart_url = esc_url( wc_get_cart_url() );
    ?>
    <script>
    jQuery(function($) {
        $('form.cart').on('submit', function(e) {
            // Пропускаем внешние/партнерские товары
            if ($(this).closest('.product-type-external').length) {
                return;
            }

            e.preventDefault();

            const $form = $(this);
            const $button = $form.find('.single_add_to_cart_button');

            // Блокируем кнопку, если вариация еще не выбрана
            if ($button.hasClass('disabled')) {
                return;
            }

            // Собираем данные формы (ID товара, количество, выбранные атрибуты вариации)
            const formData = new FormData($form[0]);
            const productId = $button.val() || formData.get('product_id') || formData.get('add-to-cart');
            
            if (productId && !formData.has('add-to-cart')) {
                formData.append('add-to-cart', productId);
            }

            // Визуальный индикатор загрузки на кнопке
            const originalText = $button.html();
            $button.prop('disabled', true).html('<span uk-spinner="ratio: 0.6" class="uk-margin-small-right"></span> Добавляем...');

            $.ajax({
                type: 'POST',
                url: wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'),
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $button.prop('disabled', false).html(originalText);

                    if (response.error && response.product_url) {
                        window.location = response.product_url;
                        return;
                    }

                    // Обновляем мини-корзину в шапке (счетчик и сумму)
                    if (response.fragments) {
                        $.each(response.fragments, function(key, value) {
                            $(key).replaceWith(value);
                        });
                    }

                    // Получаем название товара со страницы
                    const productTitle = $('h1').first().text().trim() || 'Товар';

                    // Показываем зеленое уведомление UIkit 3
                    UIkit.notification({
                        message: '<div class="uk-flex uk-flex-middle">' +
                                    '<span uk-icon="icon: check; ratio: 1.2" class="uk-margin-small-right"></span>' +
                                    '<div>Товар <strong>«' + productTitle + '»</strong> добавлен в <a href="<?php echo $cart_url; ?>" class="uk-text-bold uk-text-underline">корзину</a>!</div>' +
                                 '</div>',
                        status: 'success',
                        pos: 'top-right',
                        timeout: 4000
                    });
                },
                error: function() {
                    $button.prop('disabled', false).html(originalText);
                    UIkit.notification({
                        message: 'Ошибка при добавлении товара в корзину.',
                        status: 'danger',
                        pos: 'top-right'
                    });
                }
            });
        });
    });
    </script>
    <?php
}
// Разрешаем передачу variation_id и атрибутов при стандартном AJAX-запросе WooCommerce
add_action( 'wp_loaded', 'oc_uikit_ajax_add_to_cart_handler', 15 );
function oc_uikit_ajax_add_to_cart_handler() {
    if ( isset( $_REQUEST['wc-ajax'] ) && 'add_to_cart' === $_REQUEST['wc-ajax'] && ! empty( $_POST['variation_id'] ) ) {
        $product_id        = apply_filters( 'woocommerce_add_to_cart_product_id', absint( $_POST['product_id'] ) );
        $quantity          = empty( $_POST['quantity'] ) ? 1 : wc_stock_amount( wp_unslash( $_POST['quantity'] ) );
        $variation_id      = absint( $_POST['variation_id'] );
        $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id );

        if ( $passed_validation && false !== WC()->cart->add_to_cart( $product_id, $quantity, $variation_id ) ) {
            do_action( 'woocommerce_ajax_added_to_cart', $product_id );
            WC_AJAX::get_refreshed_fragments();
        } else {
            wp_send_json( array(
                'error'       => true,
                'product_url' => get_permalink( $product_id ),
            ) );
        }
        wp_die();
    }
}
// AJAX-загрузка списков Избранного и Сравнения
add_action( 'wp_ajax_uikit_load_wc_list', 'uikit_load_wc_list_callback' );
add_action( 'wp_ajax_nopriv_uikit_load_wc_list', 'uikit_load_wc_list_callback' );

function uikit_load_wc_list_callback() {
    $type = isset( $_POST['list_type'] ) ? sanitize_text_field( $_POST['list_type'] ) : 'wishlist';
    $ids  = isset( $_POST['ids'] ) ? array_map( 'absint', (array) $_POST['ids'] ) : array();

    if ( empty( $ids ) ) {
        echo '<div class="uk-alert-primary" uk-alert><p>Список пока пуст. Добавьте товары с помощью иконок в каталоге.</p></div>';
        wp_die();
    }

    $products = wc_get_products( array(
        'include' => $ids,
        'limit'   => 20,
    ) );

    if ( empty( $products ) ) {
        echo '<p>Товары не найдены.</p>';
        wp_die();
    }

    if ( $type === 'wishlist' ) {
        // ВЫВОД ИЗБРАННОГО (ТАБЛИЦА)
        echo '<div class="uk-overflow-auto"><table class="uk-table uk-table-divider uk-table-middle">';
        echo '<thead><tr><th>Фото</th><th>Товар</th><th>Цена</th><th>Наличие</th><th></th></tr></thead><tbody>';
        foreach ( $products as $p ) {
            $id = $p->get_id();
            echo '<tr data-row-id="' . $id . '">';
            echo '<td><a href="' . esc_url( $p->get_permalink() ) . '">' . $p->get_image( array( 50, 50 ) ) . '</a></td>';
            echo '<td><a href="' . esc_url( $p->get_permalink() ) . '" class="uk-link-reset uk-text-bold">' . esc_html( $p->get_name() ) . '</a></td>';
            echo '<td class="uk-text-nowrap">' . $p->get_price_html() . '</td>';
            echo '<td>' . ( $p->is_in_stock() ? '<span class="uk-text-success">В наличии</span>' : '<span class="uk-text-danger">Нет</span>' ) . '</td>';
            echo '<td class="uk-text-right uk-text-nowrap">';
            echo '<a href="' . esc_url( $p->add_to_cart_url() ) . '" class="uk-button uk-button-primary uk-button-small uk-margin-small-right">Купить</a>';
            echo '<button type="button" class="uk-button uk-button-danger uk-button-small js-remove-list-item" data-type="wishlist" data-id="' . $id . '"><span uk-icon="trash"></span></button>';
            echo '</td></tr>';
        }
        echo '</tbody></table></div>';
    } else {
        // ВЫВОД СРАВНЕНИЯ ТОВАРОВ (ПО ХАРАКТЕРИСТИКАМ КАК В OPENCART)
        $all_attributes = array();
        foreach ( $products as $p ) {
            foreach ( $p->get_attributes() as $attr ) {
                $name = wc_attribute_label( $attr->get_name() );
                $all_attributes[ $name ] = $name;
            }
        }

        echo '<div class="uk-overflow-auto"><table class="uk-table uk-table-bordered uk-table-striped uk-table-small">';
        echo '<thead><tr><th class="uk-width-small">Характеристика</th>';
        foreach ( $products as $p ) {
            echo '<th class="uk-text-center">' . $p->get_image( array( 70, 70 ) ) . '<br><a href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a></th>';
        }
        echo '</tr></thead><tbody>';

        // Строка Цены
        echo '<tr><td><strong>Цена</strong></td>';
        foreach ( $products as $p ) {
            echo '<td class="uk-text-center uk-text-bold">' . $p->get_price_html() . '</td>';
        }
        echo '</tr>';

        // Строка Наличия
        echo '<tr><td><strong>Наличие</strong></td>';
        foreach ( $products as $p ) {
            echo '<td class="uk-text-center">' . ( $p->is_in_stock() ? 'В наличии' : 'Нет' ) . '</td>';
        }
        echo '</tr>';

        // Строки всех атрибутов товаров
        foreach ( $all_attributes as $attr_label ) {
            echo '<tr><td><strong>' . esc_html( $attr_label ) . '</strong></td>';
            foreach ( $products as $p ) {
                $val = '—';
                foreach ( $p->get_attributes() as $attr ) {
                    if ( wc_attribute_label( $attr->get_name() ) === $attr_label ) {
                        $val = $attr->is_taxonomy()
                            ? implode( ', ', wc_get_product_terms( $p->get_id(), $attr->get_name(), array( 'fields' => 'names' ) ) )
                            : implode( ', ', $attr->get_options() );
                    }
                }
                echo '<td class="uk-text-center">' . esc_html( $val ) . '</td>';
            }
            echo '</tr>';
        }

        // Строка Кнопок удаления и покупки
        echo '<tr><td></td>';
        foreach ( $products as $p ) {
            $id = $p->get_id();
            echo '<td class="uk-text-center">';
            echo '<a href="' . esc_url( $p->add_to_cart_url() ) . '" class="uk-button uk-button-primary uk-button-small uk-width-1-1 uk-margin-small-bottom">Купить</a>';
            echo '<button type="button" class="uk-button uk-button-default uk-button-small uk-width-1-1 js-remove-list-item" data-type="compare" data-id="' . $id . '">Удалить</button>';
            echo '</td>';
        }
        echo '</tr></tbody></table></div>';
    }

    wp_die();
}
// Принудительно направляем архивы и категории товаров на наш шаблон woocommerce/archive-product.php
add_filter( 'template_include', 'oc_uikit_force_wc_templates', 99 );
function oc_uikit_force_wc_templates( $template ) {
    if ( is_shop() || is_product_category() || is_product_tag() ) {
        $custom_archive = get_stylesheet_directory() . '/woocommerce/archive-product.php';
        if ( file_exists( $custom_archive ) ) {
            return $custom_archive;
        }
    }
    return $template;
}
// AJAX-загрузка карточки товара для быстрого просмотра (Quick View)
add_action( 'wp_ajax_uikit_quick_view', 'uikit_quick_view_callback' );
add_action( 'wp_ajax_nopriv_uikit_quick_view', 'uikit_quick_view_callback' );

function uikit_quick_view_callback() {
    $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    if ( ! $product_id ) {
        wp_die();
    }

    global $post, $product;
    $post = get_post( $product_id );
    setup_postdata( $post );
    $product = wc_get_product( $product_id );

    if ( ! $product ) {
        wp_die();
    }
    ?>
    <div class="uk-grid-medium" uk-grid>
        <!-- Левая колонка: Фото -->
        <div class="uk-width-1-2@m uk-text-center">
            <?php echo $product->get_image( 'medium_large', array( 'class' => 'uk-border-rounded' ) ); ?>
        </div>

        <!-- Правая колонка: Информация и покупка -->
        <div class="uk-width-1-2@m">
            <h3 class="uk-h4 uk-margin-small-bottom">
                <a class="uk-link-reset" href="<?php echo esc_url( $product->get_permalink() ); ?>">
                    <?php echo esc_html( $product->get_name() ); ?>
                </a>
            </h3>

            <div class="uk-text-small uk-text-muted uk-margin-small-bottom">
                <?php if ( $product->get_sku() ) : ?>
                    <span class="uk-margin-right"><strong>Код:</strong> <?php echo esc_html( $product->get_sku() ); ?></span>
                <?php endif; ?>
                <span><strong>Наличие:</strong> <?php echo $product->is_in_stock() ? '<span class="uk-text-success">В наличии</span>' : '<span class="uk-text-danger">Нет в наличии</span>'; ?></span>
            </div>

            <div class="uk-text-lead uk-text-bold uk-text-primary uk-margin-small-bottom">
                <?php echo $product->get_price_html(); ?>
            </div>

            <?php if ( $product->get_short_description() ) : ?>
                <div class="uk-text-small uk-margin-bottom">
                    <?php echo wp_trim_words( $product->get_short_description(), 30 ); ?>
                </div>
            <?php endif; ?>

            <!-- Форма добавления в корзину -->
            <div class="uk-margin-bottom">
                <?php woocommerce_template_single_add_to_cart(); ?>
            </div>

            <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="uk-button uk-button-link uk-text-small">
                Перейти на страницу товара <span uk-icon="arrow-right"></span>
            </a>
        </div>
    </div>
    <?php
    wp_reset_postdata();
    wp_die();
}
// 1. Шорткод формы обратной связи [uikit_contact_form]
add_shortcode( 'uikit_contact_form', 'oc_uikit_contact_form_shortcode' );
function oc_uikit_contact_form_shortcode() {
    ob_start();
    ?>
    <div class="uk-grid-large" uk-grid>
        <!-- Левая колонка: Контактная информация (как в OpenCart) -->
        <div class="uk-width-1-3@m">
            <div class="uk-card uk-card-default uk-card-body">
                <h3 class="uk-card-title uk-h4">Наши контакты</h3>
                <ul class="uk-list uk-list-divider uk-text-small">
                    <li>
                        <strong><span uk-icon="location" class="uk-margin-small-right"></span>Адрес:</strong><br>
                        г. Новосибирск, ул. Примерная, д. 1
                    </li>
                    <li>
                        <strong><span uk-icon="receiver" class="uk-margin-small-right"></span>Телефон:</strong><br>
                        <a href="tel:+79990000000">+7 (999) 000-00-00</a>
                    </li>
                    <li>
                        <strong><span uk-icon="clock" class="uk-margin-small-right"></span>Режим работы:</strong><br>
                        Пн–Пт: 09:00 – 18:00
                    </li>
                </ul>
            </div>
        </div>

        <!-- Правая колонка: Форма отправки -->
        <div class="uk-width-2-3@m">
            <form id="uikit-contact-form" class="uk-form-stacked">
                <?php wp_nonce_field( 'uikit_contact_nonce', 'contact_nonce' ); ?>
                <!-- Скрытое поле от спам-ботов -->
                <input type="text" name="website_hp" style="display:none !important;" tabindex="-1" autocomplete="off">

                <div class="uk-grid-small" uk-grid>
                    <div class="uk-width-1-2@s">
                        <label class="uk-form-label uk-text-bold" for="cf-name">Ваше имя <span class="uk-text-danger">*</span></label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="cf-name" name="cf_name" type="text" placeholder="Иван Иванов" required>
                        </div>
                    </div>

                    <div class="uk-width-1-2@s">
                        <label class="uk-form-label uk-text-bold" for="cf-email">E-mail или телефон <span class="uk-text-danger">*</span></label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="cf-email" name="cf_email" type="text" placeholder="mail@example.ru" required>
                        </div>
                    </div>
                </div>

                <div class="uk-margin">
                    <label class="uk-form-label uk-text-bold" for="cf-subject">Тема обращения</label>
                    <div class="uk-form-controls">
                        <input class="uk-input" id="cf-subject" name="cf_subject" type="text" placeholder="Вопрос по заказу или товару">
                    </div>
                </div>

                <div class="uk-margin">
                    <label class="uk-form-label uk-text-bold" for="cf-message">Сообщение <span class="uk-text-danger">*</span></label>
                    <div class="uk-form-controls">
                        <textarea class="uk-textarea" id="cf-message" name="cf_message" rows="5" placeholder="Введите текст вашего вопроса..." required></textarea>
                    </div>
                </div>

                <div class="uk-margin">
                    <button type="submit" id="cf-submit-btn" class="uk-button uk-button-primary">
                        <span uk-icon="mail" class="uk-margin-small-right"></span> Отправить сообщение
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    jQuery(function($) {
        $('#uikit-contact-form').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $('#cf-submit-btn');
            const originalHtml = $btn.html();

            $btn.prop('disabled', true).html('<span uk-spinner="ratio: 0.6" class="uk-margin-small-right"></span> Отправка...');

            $.post('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', $form.serialize() + '&action=uikit_send_contact_form', function(response) {
                $btn.prop('disabled', false).html(originalHtml);

                if (response.success) {
                    UIkit.notification({
                        message: '<span uk-icon="check" class="uk-margin-small-right"></span> ' + response.data,
                        status: 'success',
                        pos: 'top-right',
                        timeout: 4500
                    });
                    $form[0].reset();
                } else {
                    UIkit.notification({
                        message: '<span uk-icon="warning" class="uk-margin-small-right"></span> ' + response.data,
                        status: 'danger',
                        pos: 'top-right',
                        timeout: 4500
                    });
                }
            }).fail(function() {
                $btn.prop('disabled', false).html(originalHtml);
                UIkit.notification({ message: 'Ошибка соединения с сервером.', status: 'danger', pos: 'top-right' });
            });
        });
    });
    </script>
    <?php
    return ob_get_clean();
}

// 2. AJAX-обработчик отправки письма
add_action( 'wp_ajax_uikit_send_contact_form', 'my_uikit_send_contact_form_callback' );
add_action( 'wp_ajax_nopriv_uikit_send_contact_form', 'my_uikit_send_contact_form_callback' );

function oc_uikit_send_contact_form_callback() {
    // Проверка безопасности и спам-ловушки
    if ( ! isset( $_POST['contact_nonce'] ) || ! wp_verify_nonce( $_POST['contact_nonce'], 'uikit_contact_nonce' ) ) {
        wp_send_json_error( 'Ошибка проверки безопасности. Обновите страницу.' );
    }
    if ( ! empty( $_POST['website_hp'] ) ) {
        wp_send_json_error( 'Обнаружен спам.' );
    }

    $name    = isset( $_POST['cf_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_name'] ) ) : '';
    $contact = isset( $_POST['cf_email'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_email'] ) ) : '';
    $subject = isset( $_POST['cf_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['cf_subject'] ) ) : 'Сообщение с сайта';
    $message = isset( $_POST['cf_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cf_message'] ) ) : '';

    if ( empty( $name ) || empty( $contact ) || empty( $message ) ) {
        wp_send_json_error( 'Заполните все обязательные поля.' );
    }

    $to = get_option( 'admin_email' );
    $mail_subject = '[' . get_bloginfo( 'name' ) . '] ' . $subject;
    $body  = "Имя: $name\n";
    $body .= "Контакты: $contact\n";
    $body .= "Тема: $subject\n\n";
    $body .= "Сообщение:\n$message\n";

    $headers = array( 'Content-Type: text/plain; charset=UTF-8' );
    if ( is_email( $contact ) ) {
        $headers[] = "Reply-To: $name <$contact>";
    }

    if ( wp_mail( $to, $mail_subject, $body, $headers ) ) {
        wp_send_json_success( 'Ваше сообщение успешно отправлено!' );
    } else {
        // На локальном сервере LAMPP почтовый сервер может быть не настроен
        wp_send_json_error( 'Не удалось отправить письмо. Проверьте настройки почты на сервере.' );
    }
}
// AJAX-обработчик формы "Заказать обратный звонок"
add_action( 'wp_ajax_uikit_send_callback', 'my_uikit_send_callback_handler' );
add_action( 'wp_ajax_nopriv_uikit_send_callback', 'my_uikit_send_callback_handler' );

function my_uikit_send_callback_handler() {
    if ( ! isset( $_POST['cb_nonce'] ) || ! wp_verify_nonce( $_POST['cb_nonce'], 'uikit_callback_nonce' ) ) {
        wp_send_json_error( 'Ошибка проверки безопасности. Обновите страницу.' );
    }
    if ( ! empty( $_POST['cb_hp'] ) ) {
        wp_send_json_error( 'Спам заблокирован.' );
    }

    $name  = isset( $_POST['cb_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cb_name'] ) ) : 'Не указано';
    $phone = isset( $_POST['cb_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['cb_phone'] ) ) : '';
    $time  = isset( $_POST['cb_time'] ) ? sanitize_text_field( wp_unslash( $_POST['cb_time'] ) ) : 'В ближайшее время';

    if ( empty( $phone ) ) {
        wp_send_json_error( 'Пожалуйста, укажите номер телефона.' );
    }

    $to      = get_option( 'admin_email' );
    $subject = '[' . get_bloginfo( 'name' ) . '] Заказ обратного звонка';
    $body    = "Новая заявка на обратный звонок:\n\n";
    $body   .= "Имя: $name\n";
    $body   .= "Телефон: $phone\n";
    $body   .= "Удобное время: $time\n";
    $body   .= "Страница отправки: " . wp_get_referer() . "\n";

    $headers = array( 'Content-Type: text/plain; charset=UTF-8' );

    if ( wp_mail( $to, $subject, $body, $headers ) ) {
        wp_send_json_success( 'Заявка принята! Мы скоро вам перезвоним.' );
    } else {
        wp_send_json_error( 'Не удалось отправить заявку. Проверьте настройки почты.' );
    }
}
