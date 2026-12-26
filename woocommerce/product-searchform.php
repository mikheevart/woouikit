<?php
defined( 'ABSPATH' ) || exit;
?>
<form role="search" method="get" class="woocommerce-product-search uk-flex uk-width-1-1" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="search" 
           id="woocommerce-product-search-field-<?php echo isset( $index ) ? absint( $index ) : 0; ?>" 
           class="uk-input uk-width-expand" 
           placeholder="Поиск по каталогу..." 
           value="<?php echo get_search_query(); ?>" 
           name="s" />
    
    <button type="submit" class="uk-button uk-button-default" aria-label="Поиск">
        <span uk-icon="search"></span>
    </button>
    
    <input type="hidden" name="post_type" value="product" />
</form>
