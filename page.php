

<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <meta charset="utf-8">

    <title><?php the_title();?></title>



<?php
get_header();

?>
<div class="slider-wrap">
        <div id="slider_1" class="owl-carousel" data-nav="true" data-dots="true" data-autoplay="true" data-autoplaytimeout="7000">
            <?php if( get_field('banner_image') ): ?>




            <div class="slider_item_container" data-bg_img="<?php the_field('banner_image'); ?>" data-bg_color="#111111" data-bg_opacity="0.40">

                <?php endif; ?>
                <div class="item">
                    <div class="slider-content">
                        <div class="container text-center">
                            <div class="row">
                                <div class="slider-bg">
                                    <div class="col-sm-12 wow fadeInUp" data-wow-duration="1s" style="padding-top: 150px;">



                                        <h2 class="light-text-color" data-animation-in="slideInUp" data-animation-out="animate-out fadeIn"><?php the_field('banner_title'); ?>



                                        </h2><br>
                                        <!-- <p class="light-text-color" data-animation-in="slideInUp" data-animation-out="animate-out fadeIn" style="font-size: 25px;color: white">
                                             EVERY US MILITARY VETERAN DESERVES THE HUMAN DECENCY OF<br>
                                             HAVING A HOME, A COMMUNITY AND A PURPOSE.
                                         </p>
 -->
                                    </div>
                                </div> <!-- end .col-sm-12  -->
                            </div> <!-- end .row  -->
                        </div><!-- end .container -->
                    </div> <!--  end .slider-content -->
                </div> <!-- end .item  -->
            </div> <!-- end .slider_item_container  -->
        </div> <!-- end .slider_1  -->
    </div>

<?php while ( have_posts()) : the_post(); ?>

    <article class="<?php post_class(); ?>" id="post-<?php the_ID(); ?>">
        <!-- <h2 class="entry-title"><?php /*the_title(); */?></h2>-->
        <?php if ( !is_page() ):?>
            <section class="entry-meta">
                <p>Posted on <?php the_date();?> by <?php the_author();?></p>
            </section>
        <?php endif; ?>
        <section class="entry-content">
            <?php the_content(); ?>
        </section>
        <section class="entry-meta"><?php if ( count( get_the_category() ))  : ?>
                <span class="category-links">
            Posted under: <?php echo get_the_category_list( ', ' ); ?>
          </span>
            <?php endif; ?></section>
    </article>

<?php endwhile; ?>

    <?php get_footer(); ?>
