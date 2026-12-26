<?php get_header(); ?>

<main class="uk-section uk-section-small">
    <div class="uk-container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <h1 class="uk-h2 uk-margin-medium-bottom"><?php the_title(); ?></h1>
            <div class="uk-card uk-card-default uk-card-body">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
