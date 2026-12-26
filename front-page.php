<?php
/**
 * Шаблон главной страницы в стиле OpenCart
 */
get_header(); 
?>

<main class="uk-section uk-section-small">
    <div class="uk-container">

        <!-- 1. ГЛАВНЫЙ СЛАЙДЕР С ОВЕРЛЕЕМ -->
        <div class="uk-position-relative uk-visible-toggle uk-light uk-margin-medium-bottom" tabindex="-1" uk-slideshow="ratio: 1140:420; autoplay: true; pause-on-hover: true">
            <ul class="uk-slideshow-items">
                <?php
                $has_slides = false;
                for ( $i = 1; $i <= 3; $i++ ) :
                    $img_url  = get_theme_mod( "home_slide_img_$i" );
                    $title    = get_theme_mod( "home_slide_title_$i" );
                    $desc     = get_theme_mod( "home_slide_desc_$i" );
                    $btn_text = get_theme_mod( "home_slide_btn_text_$i" );
                    $link_url = get_theme_mod( "home_slide_link_$i" );

                    if ( $img_url ) :
                        $has_slides = true;
                        ?>
                        <li>
                            <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" uk-cover>
                            
                            <?php if ( $title || $desc || $link_url ) : ?>
                                <div class="uk-position-center-left uk-position-large uk-overlay uk-overlay-primary uk-border-rounded uk-width-1-2@m">
                                    <?php if ( $title ) : ?>
                                        <h2 class="uk-margin-small-bottom" uk-slideshow-parallax="x: 100,-100">
                                            <?php echo esc_html( $title ); ?>
                                        </h2>
                                    <?php endif; ?>

                                    <?php if ( $desc ) : ?>
                                        <p class="uk-margin-small-top uk-visible@s" uk-slideshow-parallax="x: 200,-200">
                                            <?php echo nl2br( esc_html( $desc ) ); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if ( $link_url ) : ?>
                                        <a href="<?php echo esc_url( $link_url ); ?>" class="uk-button uk-button-primary uk-margin-small-top" uk-slideshow-parallax="x: 300,-300">
                                            <?php echo esc_html( $btn_text ?: 'Подробнее' ); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php
                    endif;
                endfor;

                // Заглушка по умолчанию из папки assets/img/
                if ( ! $has_slides ) : ?>
                    <li>
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/slide1.jpg' ); ?>" alt="Акция" uk-cover>
                        <div class="uk-position-center-left uk-position-large uk-overlay uk-overlay-primary uk-border-rounded uk-width-1-2@m">
                            <h2 class="uk-margin-small-bottom">Добро пожаловать в магазин</h2>
                            <p class="uk-visible@s">Загрузите свои слайды в меню Внешний вид → Настроить → Слайдер на главной.</p>
                            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="uk-button uk-button-primary">В каталог</a>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>

            <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slideshow-item="previous"></a>
            <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slideshow-item="next"></a>
            <ul class="uk-slideshow-nav uk-dotnav uk-position-bottom-center uk-position-small"></ul>
        </div>

        <!-- 2. ВИТРИНА КАТЕГОРИЙ ТОВАРОВ -->
        <?php
        $product_categories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'parent'     => 0, // Только родительские категории
            'number'     => 4, // Выводим 4 категории в ряд
            'exclude'    => array( get_option( 'default_product_cat' ) ), // Исключаем "Без категории"
        ) );

        if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) : ?>
            <section class="uk-margin-large-bottom">
                <h3 class="uk-heading-line"><span>Популярные категории</span></h3>
                <div class="uk-grid-medium uk-child-width-1-4@m uk-child-width-1-2@s uk-grid-match" uk-grid>
                    <?php foreach ( $product_categories as $category ) :
                        $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                        $image_url    = $thumbnail_id ? wp_get_attachment_url( $thumbnail_id ) : wc_placeholder_img_src();
                        $cat_link     = get_term_link( $category );
                        ?>
                        <div>
                            <a href="<?php echo esc_url( $cat_link ); ?>" class="uk-card uk-card-default uk-card-hover uk-card-body uk-text-center uk-link-reset uk-padding-small">
                                <div class="uk-margin-small-bottom">
                                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>" style="max-height: 120px; width: auto; object-fit: contain;">
                                </div>
                                <h4 class="uk-card-title uk-text-default uk-text-bold uk-margin-remove">
                                    <?php echo esc_html( $category->name ); ?>
                                </h4>
                                <span class="uk-text-meta">Товаров: <?php echo esc_html( $category->count ); ?></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- 3. БЛОК "РЕКОМЕНДУЕМЫЕ" (как в OpenCart) -->
        <section class="uk-margin-large-bottom">
            <h3 class="uk-heading-line"><span>Рекомендуемые</span></h3>
            
            <?php
            // Ищем товары, отмеченные звездочкой "Рекомендуемый" в админке WooCommerce
            $featured_args = array(
                'post_type'      => 'product',
                'posts_per_page' => 8,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'product_visibility',
                        'field'    => 'name',
                        'terms'    => 'featured',
                    ),
                ),
            );
            $featured_query = new WP_Query( $featured_args );

            // Если рекомендуемых товаров еще нет, выводим 8 последних добавленных
            if ( ! $featured_query->have_posts() ) {
                $featured_query = new WP_Query( array(
                    'post_type'      => 'product',
                    'posts_per_page' => 8,
                ) );
            }

            if ( $featured_query->have_posts() ) : ?>
                <div class="uk-grid-medium uk-child-width-1-4@m uk-child-width-1-2@s uk-grid-match" uk-grid>
                    <?php
                    while ( $featured_query->have_posts() ) :
                        $featured_query->the_post();
                        // Подключаем наш шаблон карточки товара woocommerce/content-product.php
                        wc_get_template_part( 'content', 'product' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            <?php else : ?>
                <div class="uk-alert-primary" uk-alert>
                    <p>В каталоге пока нет товаров. Добавьте первый товар в разделе <strong>Товары → Добавить</strong>.</p>
                </div>
            <?php endif; ?>
        </section>
                <!-- 4. КАРУСЕЛЬ БРЕНДОВ / ПРОИЗВОДИТЕЛЕЙ -->
        <section class="uk-margin-medium-bottom">
            <h3 class="uk-heading-line"><span>Производители</span></h3>
            <div class="uk-card uk-card-default uk-card-body uk-padding-small">
                <div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slider="autoplay: true">
                    <ul class="uk-slider-items uk-child-width-1-2 uk-child-width-1-5@m uk-flex-middle uk-text-center">
                        <?php
                        $has_brands = false;
                        for ( $b = 1; $b <= 8; $b++ ) :
                            $brand_img  = get_theme_mod( "home_brand_img_$b" );
                            $brand_link = get_theme_mod( "home_brand_link_$b" );

                            if ( $brand_img ) :
                                $has_brands = true;
                                ?>
                                <li class="uk-padding-small">
                                    <?php if ( $brand_link ) : ?>
                                        <a href="<?php echo esc_url( $brand_link ); ?>">
                                            <img src="<?php echo esc_url( $brand_img ); ?>" alt="Бренд <?php echo $b; ?>" style="max-height: 55px; width: auto; object-fit: contain;">
                                        </a>
                                    <?php else : ?>
                                        <img src="<?php echo esc_url( $brand_img ); ?>" alt="Бренд <?php echo $b; ?>" style="max-height: 55px; width: auto; object-fit: contain;">
                                    <?php endif; ?>
                                </li>
                            <?php
                            endif;
                        endfor;

                        // Заглушка по умолчанию из папки assets/img/, если в настройках пусто
                        if ( ! $has_brands ) :
                            for ( $b = 1; $b <= 6; $b++ ) : ?>
                                <li class="uk-padding-small">
                                    <img src="<?php echo esc_url( get_template_directory_uri() . "/assets/img/brand-$b.png" ); ?>" alt="Бренд <?php echo $b; ?>" style="max-height: 50px; filter: grayscale(100%); opacity: 0.7;">
                                </li>
                            <?php endfor;
                        endif;
                        ?>
                    </ul>
                    <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
                    <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>
                </div>
            </div>
        </section>


    </div>
</main>

<?php get_footer(); ?>
