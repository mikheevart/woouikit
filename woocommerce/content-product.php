<?php
defined( 'ABSPATH' ) || exit;
global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}
?>
<div>
    <div <?php wc_product_class( 'uk-card uk-card-default uk-card-hover uk-flex uk-flex-column uk-height-1-1', $product ); ?>>
        
        <!-- Изображение, бейдж скидки и кнопка Quick View -->
        <div class="uk-card-media-top uk-position-relative uk-visible-toggle uk-text-center uk-padding-small">
            <?php if ( $product->is_on_sale() ) : ?>
                <span class="uk-card-badge uk-label uk-label-danger uk-position-top-left uk-position-small">Скидка</span>
            <?php endif; ?>

            <!-- Кнопка быстрого просмотра -->
            <button type="button" 
                    class="uk-button uk-button-default uk-button-small uk-position-top-right uk-position-small uk-hidden-hover js-quick-view" 
                    data-id="<?php echo esc_attr( $product->get_id() ); ?>" 
                    uk-tooltip="Быстрый просмотр"
                    style="padding: 0 8px; background: rgba(255,255,255,0.9);">
                <span uk-icon="eye"></span>
            </button>
            
            <a href="<?php the_permalink(); ?>">
                <?php echo $product->get_image( 'woocommerce_thumbnail' ); ?>
            </a>
        </div>

        <!-- Тело карточки -->
        <div class="uk-card-body uk-padding-small uk-flex-1">
            <h3 class="uk-card-title uk-text-bold uk-text-default uk-margin-small-bottom">
                <a class="uk-link-reset" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>
            
            <!-- Краткое описание -->
            <?php if ( $product->get_short_description() ) : ?>
                <div class="uk-text-small uk-text-muted uk-margin-small-bottom">
                    <?php echo wp_trim_words( $product->get_short_description(), 12, '...' ); ?>
                </div>
            <?php endif; ?>

            <!-- Цена -->
            <div class="uk-text-large uk-text-bold uk-text-primary">
                <?php echo $product->get_price_html(); ?>
            </div>
        </div>

        <!-- Подвал карточки с кнопками -->
        <div class="uk-card-footer uk-padding-remove">
            <div class="uk-button-group uk-width-1-1">
                <?php
                echo sprintf(
                    '<a href="%s" data-quantity="1" class="uk-button uk-button-primary uk-width-expand %s" %s><span uk-icon="cart"></span> %s</a>',
                    esc_url( $product->add_to_cart_url() ),
                    esc_attr( implode( ' ', array_filter( array(
                        'button',
                        'product_type_' . $product->get_type(),
                        $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                        $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                    ) ) ) ),
                    wc_implode_html_attributes( array(
                        'data-product_id'  => $product->get_id(),
                        'data-product_sku' => $product->get_sku(),
                    ) ),
                    esc_html( $product->add_to_cart_text() )
                );
                ?>
                <button type="button" class="uk-button uk-button-default uk-padding-small js-toggle-wc-list" data-type="wishlist" data-id="<?php echo esc_attr( $product->get_id() ); ?>" uk-tooltip="В закладки">
                    <span uk-icon="heart"></span>
                </button>
                <button type="button" class="uk-button uk-button-default uk-padding-small js-toggle-wc-list" data-type="compare" data-id="<?php echo esc_attr( $product->get_id() ); ?>" uk-tooltip="В сравнение">
                    <span uk-icon="settings"></span>
                </button>
            </div>
        </div>

    </div>
</div>
