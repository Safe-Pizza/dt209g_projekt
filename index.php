<?php get_header(); ?>
<!-- Fallback för alla sidor om ingen specifik finns -->
<main>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();

    ?>
            <h2><?php the_title(); ?></h2>


            <?php the_content(); ?>
    <?php
        }
    }
    ?>

</main>
<?php get_footer(); ?>