<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- Top Bar -->
<div class="uk-background-muted uk-padding-small uk-text-small">
    <div class="uk-container uk-flex uk-flex-between uk-flex-middle uk-flex-wrap">
        
        <!-- Телефон и компактная кнопка звонка -->
        <div class="uk-flex uk-flex-middle">
            <a href="tel:+79990000000" class="uk-link-reset uk-text-nowrap">
                <span uk-icon="receiver"></span> +7 (999) 000-00-00
            </a>
            <a href="#callback-modal" uk-toggle class="uk-button uk-button-primary uk-button-small uk-margin-small-left uk-text-nowrap" style="line-height: 26px; min-height: 26px; padding: 0 10px; font-size: 11px;">
                Заказать звонок
            </a>
        </div>

        <!-- Ссылки справа (на смартфонах оставляем только иконки со счетчиками) -->
        <div class="uk-flex uk-flex-middle">
            <a href="#wc-list-modal" uk-toggle class="uk-link-muted uk-margin-small-right js-open-wc-list" data-type="wishlist">
                <span uk-icon="heart"></span> <span class="uk-visible@s">Закладки</span> (<span id="wishlist-count">0</span>)
            </a>
            <a href="#wc-list-modal" uk-toggle class="uk-link-muted uk-margin-small-right js-open-wc-list" data-type="compare">
                <span uk-icon="settings"></span> <span class="uk-visible@s">Сравнение</span> (<span id="compare-count">0</span>)
            </a>
            <a href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" class="uk-link-muted uk-margin-small-right uk-visible@m">
                <span uk-icon="user"></span> Личный кабинет
            </a>
            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="uk-link-muted uk-visible@m">
                <span uk-icon="check"></span> Оформление заказа
            </a>
        </div>

    </div>
</div>


<!-- 2. Логотип, Поиск и Корзина -->
<header class="uk-padding-small uk-padding-remove-horizontal">
    <div class="uk-container">
        <div class="uk-grid-medium uk-flex-middle" uk-grid>
            <!-- Логотип -->
            <div class="uk-width-1-4@m">
                <a class="uk-logo" href="<?php echo home_url(); ?>">
                    <?php bloginfo('name'); ?>
                </a>
            </div>
            
            <!-- Поиск по товарам -->
            <div class="uk-width-1-2@m">
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="uk-search uk-search-default uk-width-1-1">
                    <button type="submit" class="uk-search-icon-flip" uk-search-icon></button>
                    <input class="uk-search-input" type="search" placeholder="Поиск товаров..." value="<?php echo get_search_query(); ?>" name="s">
                    <input type="hidden" name="post_type" value="product" />
                </form>
            </div>
            
            <!-- Мини-корзина -->
            <div class="uk-width-1-4@m uk-text-right">
                <div class="uk-inline">
                    <button id="header-cart-btn" class="uk-button uk-button-secondary uk-width-1-1" type="button">
                        <span uk-icon="cart"></span>
                        <span id="cart-total-text">
                            Товаров: <?php echo WC()->cart->get_cart_contents_count(); ?> (<?php echo WC()->cart->get_cart_total(); ?>)
                        </span>
                    </button>
                    <!-- Выпадающий список товаров -->
                    <div uk-dropdown="mode: click; pos: bottom-right" class="uk-width-large">
                        <div class="widget_shopping_cart_content">
                            <?php woocommerce_mini_cart(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Меню категорий (Десктоп + Мобильная кнопка) -->
<div class="uk-container uk-margin">
    <nav class="uk-navbar-container opencart-nav uk-light">
        <div uk-navbar>
            
            <!-- Десктопное меню -->
            <div class="uk-navbar-left uk-visible@m">
                <?php
                if ( has_nav_menu( 'primary_menu' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'primary_menu',
                        'container'      => false,
                        'menu_class'     => 'uk-navbar-nav',
                        'walker'         => new UIkit_Navbar_Walker(),
                    ) );
                } else {
                    echo '<ul class="uk-navbar-nav">';
                    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '"><span uk-icon="home"></span></a></li>';
                    echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Весь каталог</a></li>';
                    
                    $cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false ) );
                    if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
                        foreach ( $cats as $cat ) {
                            if ( $cat->slug === 'uncategorized' ) continue;
                            echo '<li><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
                        }
                    }
                    echo '</ul>';
                }
                ?>
            </div>

            <!-- Кнопка-бургер для мобильных -->
            <div class="uk-navbar-left uk-hidden@m">
                <a class="uk-navbar-toggle" href="#mobile-menu-offcanvas" uk-toggle>
                    <span uk-navbar-toggle-icon></span>
                    <span class="uk-margin-small-left uk-text-bold">Категории</span>
                </a>
            </div>

        </div>
    </nav>
</div>

<!-- Выезжающая панель мобильного меню -->
<div id="mobile-menu-offcanvas" uk-offcanvas="overlay: true">
    <div class="uk-offcanvas-bar uk-flex uk-flex-column">

        <button class="uk-offcanvas-close" type="button" uk-close></button>
        <h4 class="uk-margin-small-top uk-margin-bottom">Каталог товаров</h4>

        <div class="uk-margin-auto-bottom">
            <?php
            if ( has_nav_menu( 'primary_menu' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary_menu',
                    'container'      => false,
                    'menu_class'     => 'uk-nav uk-nav-default uk-nav-parent-icon',
                    'items_wrap'     => '<ul id="%1$s" class="%2$s" uk-nav>%3$s</ul>',
                    'walker'         => new UIkit_Mobile_Walker(),
                ) );
            } else {
                $parent_cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false ) );
                if ( ! empty( $parent_cats ) && ! is_wp_error( $parent_cats ) ) {
                    echo '<ul class="uk-nav uk-nav-default uk-nav-parent-icon" uk-nav>';
                    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Главная</a></li>';
                    echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Весь каталог</a></li>';
                    foreach ( $parent_cats as $p_cat ) {
                        if ( $p_cat->slug === 'uncategorized' ) continue;
                        $child_cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $p_cat->term_id, 'hide_empty' => false ) );
                        
                        if ( ! empty( $child_cats ) ) {
                            echo '<li class="uk-parent">';
                            echo '<a href="' . esc_url( get_term_link( $p_cat ) ) . '">' . esc_html( $p_cat->name ) . ' <span uk-nav-parent-icon></span></a>';
                            echo '<ul class="uk-nav-sub">';
                            foreach ( $child_cats as $c_cat ) {
                                echo '<li><a href="' . esc_url( get_term_link( $c_cat ) ) . '">' . esc_html( $c_cat->name ) . '</a></li>';
                            }
                            echo '</ul></li>';
                        } else {
                            echo '<li><a href="' . esc_url( get_term_link( $p_cat ) ) . '">' . esc_html( $p_cat->name ) . '</a></li>';
                        }
                    }
                    echo '</ul>';
                }
            }
            ?>
        </div>

        <hr class="uk-margin-small">

        <ul class="uk-nav uk-nav-default uk-text-small">
            <li><a href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>"><span uk-icon="icon: user; ratio: 0.9" class="uk-margin-small-right"></span> Личный кабинет</a></li>
            <li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><span uk-icon="icon: check; ratio: 0.9" class="uk-margin-small-right"></span> Оформление заказа</a></li>
            <li><a href="tel:+79990000000"><span uk-icon="icon: receiver; ratio: 0.9" class="uk-margin-small-right"></span> +7 (999) 000-00-00</a></li>
        </ul>
         <hr class="uk-margin-small">
        <div>
    
    <a href="#callback-modal" uk-toggle class="uk-button uk-button-default uk-margin-small-left">
        <span uk-icon="receiver"></span> Заказать звонок
    </a>
</div>


    </div>
</div>
