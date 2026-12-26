<?php
defined( 'ABSPATH' ) || exit;

global $product;
if ( ! is_a( $product, 'WC_Product' ) ) {
    $product = wc_get_product( get_the_ID() );
}
if ( empty( $product ) ) {
    return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'uk-container uk-margin-top uk-margin-large-bottom', $product ); ?>>

    <!-- Уведомления WooCommerce (например, при добавлении в корзину) -->
    <div class="woocommerce-notices-wrapper">
        <?php wc_print_notices(); ?>
    </div>

    <!-- Хлебные крошки -->
    <div class="uk-margin-small-bottom uk-text-small">
        <?php
        woocommerce_breadcrumb( array(
            'delimiter'   => ' / ',
            'wrap_before' => '<nav class="uk-breadcrumb">',
            'wrap_after'  => '</nav>',
        ) );
        ?>
    </div>
    
    <div class="uk-grid-large" uk-grid>
        <!-- Левая колонка: Галерея изображений -->
        <div class="uk-width-1-2@m">
            <div class="uk-card uk-card-default uk-padding-small" uk-lightbox="animation: slide">
                <?php
                $main_image_id = $product->get_image_id();
                if ( $main_image_id ) {
                    $full_url = wp_get_attachment_image_url( $main_image_id, 'full' );
                    echo '<a href="' . esc_url( $full_url ) . '">' . wp_get_attachment_image( $main_image_id, 'large', false, array( 'class' => 'uk-width-1-1' ) ) . '</a>';
                } else {
                    echo '<img src="' . esc_url( wc_placeholder_img_src() ) . '" alt="Нет фото" class="uk-width-1-1">';
                }
                
                // Миниатюры галереи
                $attachment_ids = $product->get_gallery_image_ids();
                if ( ! empty( $attachment_ids ) ) : ?>
                    <div class="uk-grid-small uk-child-width-1-4 uk-margin-small-top" uk-grid>
                        <?php foreach ( $attachment_ids as $attachment_id ) : 
                            $thumb_url = wp_get_attachment_image_url( $attachment_id, 'full' );
                        ?>
                            <div>
                                <a class="uk-inline" href="<?php echo esc_url( $thumb_url ); ?>">
                                    <?php echo wp_get_attachment_image( $attachment_id, 'thumbnail' ); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Правая колонка: Информация о товаре -->
        <div class="uk-width-1-2@m">
			<div class="uk-button-group uk-margin-small-bottom">
    <button type="button" class="uk-button uk-button-default uk-button-small js-toggle-wc-list" data-type="wishlist" data-id="<?php echo $product->get_id(); ?>" uk-tooltip="Добавить в закладки">
        <span uk-icon="heart"></span> В закладки
    </button>
    <button type="button" class="uk-button uk-button-default uk-button-small js-toggle-wc-list" data-type="compare" data-id="<?php echo $product->get_id(); ?>" uk-tooltip="Добавить к сравнению">
        <span uk-icon="settings"></span> Сравнить
    </button>
</div>

            <h1 class="uk-h2 uk-margin-small-bottom"><?php the_title(); ?></h1>
            
            <!-- Блок мета-данных (как в OpenCart) -->
            <ul class="uk-list uk-list-divider uk-text-small uk-text-muted">
                <?php if ( wc_product_sku_enabled() && $product->get_sku() ) : ?>
                    <li><strong>Код товара:</strong> <?php echo esc_html( $product->get_sku() ); ?></li>
                <?php endif; ?>
                <li>
                    <strong>Наличие:</strong> 
                    <?php echo $product->is_in_stock() ? '<span class="uk-text-success">В наличии</span>' : '<span class="uk-text-danger">Нет в наличии</span>'; ?>
                </li>
            </ul>

            <hr>

            <!-- Цена -->
            <div class="uk-text-lead uk-text-bold uk-margin-bottom">
                <?php echo $product->get_price_html(); ?>
            </div>

            <!-- Форма добавления в корзину (выбор количества и вариаций) -->
            <div class="uk-margin-medium-bottom">
                <?php woocommerce_template_single_add_to_cart(); ?>
            </div>

            <!-- Краткое описание -->
            <?php if ( $product->get_short_description() ) : ?>
                <div class="uk-text-small uk-text-muted">
                    <?php echo wpautop( $product->get_short_description() ); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Вкладки (Табы) внизу страницы -->
    <div class="uk-margin-large-top">
        <ul uk-tab>
            <li><a href="#">Описание</a></li>
            <li><a href="#">Характеристики</a></li>
            <li><a href="#">Отзывы (<?php echo esc_html( $product->get_review_count() ); ?>)</a></li>
        </ul>

        <ul class="uk-switcher uk-margin uk-card uk-card-default uk-card-body">
            <!-- Вкладка 1: Описание -->
            <li>
                <?php the_content(); ?>
            </li>

            <!-- Вкладка 2: Характеристики (Атрибуты WooCommerce) -->
            <li>
                <?php do_action( 'woocommerce_product_additional_information', $product ); ?>
            </li>

            <!-- Вкладка 3: Отзывы -->
            <li>
                <?php comments_template(); ?>
            </li>
        </ul>
    </div>

</div>
