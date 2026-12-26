<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="uk-section uk-section-small">
    <div class="uk-container">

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

        <div class="uk-grid-medium" uk-grid>

            <!-- ЛЕВАЯ КОЛОНКА: Дерево категорий и фильтры (как в OpenCart) -->
            <aside class="uk-width-1-4@m">
                
                <!-- Блок категорий -->
                <div class="uk-card uk-card-default uk-card-small uk-margin-bottom">
                    <div class="uk-card-header">
                        <h3 class="uk-card-title uk-h5 uk-text-bold">Категории</h3>
                    </div>
                    <div class="uk-card-body">
                        <?php
                        $current_cat_id = is_product_category() ? get_queried_object_id() : 0;
                        $parent_cats = get_terms( array(
                            'taxonomy'   => 'product_cat',
                            'parent'     => 0,
                            'hide_empty' => false,
                        ) );

                        if ( ! empty( $parent_cats ) && ! is_wp_error( $parent_cats ) ) : ?>
                            <ul class="uk-nav uk-nav-default uk-nav-parent-icon" uk-nav>
                                <?php foreach ( $parent_cats as $p_cat ) :
                                    if ( $p_cat->slug === 'uncategorized' ) continue;
                                    
                                    $child_cats = get_terms( array(
                                        'taxonomy'   => 'product_cat',
                                        'parent'     => $p_cat->term_id,
                                        'hide_empty' => false,
                                    ) );

                                    $is_active = ( $current_cat_id === $p_cat->term_id );
                                    $has_children = ! empty( $child_cats );
                                    ?>
                                    <li class="<?php echo $has_children ? 'uk-parent' : ''; ?> <?php echo $is_active ? 'uk-active uk-open' : ''; ?>">
                                        <a href="<?php echo esc_url( get_term_link( $p_cat ) ); ?>">
                                            <?php echo esc_html( $p_cat->name ); ?> (<?php echo esc_html( $p_cat->count ); ?>)
                                            <?php if ( $has_children ) : ?>
                                                <span uk-nav-parent-icon></span>
                                            <?php endif; ?>
                                        </a>

                                        <?php if ( $has_children ) : ?>
                                            <ul class="uk-nav-sub">
                                                <?php foreach ( $child_cats as $c_cat ) :
                                                    $child_active = ( $current_cat_id === $c_cat->term_id );
                                                    ?>
                                                    <li class="<?php echo $child_active ? 'uk-active' : ''; ?>">
                                                        <a href="<?php echo esc_url( get_term_link( $c_cat ) ); ?>">
                                                            — <?php echo esc_html( $c_cat->name ); ?> (<?php echo esc_html( $c_cat->count ); ?>)
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Виджеты фильтров WooCommerce -->
                <?php if ( is_active_sidebar( 'shop-sidebar' ) ) : ?>
                    <?php dynamic_sidebar( 'shop-sidebar' ); ?>
                <?php endif; ?>

            </aside>

            <!-- ПРАВАЯ КОЛОНКА: Товары и сортировка -->
            <div class="uk-width-3-4@m">

                <!-- Заголовок и описание категории -->
                <header class="uk-margin-bottom">
                    <?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
                        <h1 class="uk-h2 uk-margin-small-bottom"><?php woocommerce_page_title(); ?></h1>
                    <?php endif; ?>

                    <?php do_action( 'woocommerce_archive_description' ); ?>
                </header>

                <?php if ( woocommerce_product_loop() ) : ?>

                    <!-- Верхняя панель: Счетчик товаров и сортировка (в стиле OpenCart) -->
                    <div class="uk-card uk-card-default uk-card-body uk-padding-small uk-margin-bottom">
                        <div class="uk-flex uk-flex-between uk-flex-middle uk-flex-wrap">
                            <div class="uk-text-small uk-text-muted">
                                <?php woocommerce_result_count(); ?>
                            </div>
                            <div>
                                <?php woocommerce_catalog_ordering(); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Сетка товаров (по 3 в ряд на ПК, по 2 на планшетах) -->
                    <div class="uk-grid-medium uk-child-width-1-3@m uk-child-width-1-2@s uk-grid-match" uk-grid>
                        <?php
                        while ( have_posts() ) :
                            the_post();
                            wc_get_template_part( 'content', 'product' );
                        endwhile;
                        ?>
                    </div>

                    <!-- Пагинация страниц -->
                    <div class="uk-margin-large-top">
                        <?php woocommerce_pagination(); ?>
                    </div>

                <?php else : ?>
                    <div class="uk-alert-warning" uk-alert>
                        <p>В данной категории товары пока отсутствуют.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>
