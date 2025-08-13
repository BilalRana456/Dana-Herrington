<?php
// Case Result Slider
function case_results()
{
    $args = array(
        'post_type' => 'case-results',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>
        <div class="swiper-slide lc-block">
            <div class="">
                <div class="d-flex justify-content-center">
                    <?php the_post_thumbnail(); ?>
                </div>
                <div class="mt-2">
                    <h6 class="text-center text-white"><?php the_title(); ?></h6>
                </div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('case_results', 'case_results');
?>

<?php
// Our Attorney Slider
function our_attorney()
{
    $args = array(
        'post_type' => 'our-attorney',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide lc-block">
            <div class="item">
                <?php the_post_thumbnail(); ?>
                <div class="profile-text">
                    <p><?php the_title(); ?></p>
                    <a href="<?php echo rwmb_meta('spk_profile_link') ?>">View Profile
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('our_attorney', 'our_attorney');
?>

<?php
// Practice area Slider
function practice_areas()
{
    $args = array(
        'post_type' => 'home_practice',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="">
                <a href="<?php echo rwmb_meta('spk_practice_link') ?>">
                    <?php the_post_thumbnail(); ?>
                </a>
                <div class="card-body">
                    <div class="">
                        <div>
                         <h5 class="text-center"><a href="<?php echo rwmb_meta('spk_practice_link') ?>" ><?php the_title(); ?></a></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('practice_areas', 'practice_areas');
?>


<?php
// Testimonial Slider
function testimonials()
{
    $args = array(
        'post_type' => 'testimonials',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide lc-block">
            <div class="align-items-center item">
                <div class="circle-box"></div>
                <div class="flex-shrink-0 mb-4">
                    <img class="coma-img" src="<?php echo get_home_url(); ?>/wp-content/uploads/2023/08/Coma-1.png" loading="lazy" alt="Coma" width="70" height="50" srcset="" sizes="">
                </div>
                <div class="">
                    <p><?php
                    echo wp_trim_words( get_the_content(), 43, '...' );
                    ?></p>
                    <h5 class="py-3"><?php the_title(); ?></h5> 
                </div>
                <div class="circle-box1"></div>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('testimonials', 'testimonials');
?>



<?php
// Blog post Slider
function blog_post()
{

    $WordLimit = 28;
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <a href="<?php echo get_the_permalink(); ?>"> <?php echo get_the_post_thumbnail(); ?></a>
                <h5 class="mt-3"><?php the_title(); ?></h5>
                <hr>
                <p><?php echo SPK_Excerpt($WordLimit) ?></p>
                <a class="text-decoration-underline" href="<?php echo get_the_permalink(); ?>">Read More ></a>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('blog_post', 'blog_post');
?>

<?php
// accolades Slider
function accolades()
{
    $args = array(
        'post_type' => 'accolades',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );

    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();   ?>

        <div class="swiper-slide">
            <div class="item">
                <a href="<?php echo rwmb_meta('spk_accolade_link') ?>" target="_blank"> <?php echo get_the_post_thumbnail(); ?></a>
            </div>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
}
add_shortcode('accolades', 'accolades');
?>

<?php
// Case Tab Section
function tabs_section()
{
    $args = array(
        'post_type' => 'tab-section',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'ASC',
    );
?>
    <div class="service_section">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <?php
            $loop = new WP_Query($args);
            $i = 1;
            while ($loop->have_posts()) : $loop->the_post();   ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $i === 1 ? 'active' : '' ?>" id="home-tab<?php echo $i ?>" data-bs-toggle="tab" data-bs-target="#tab<?php echo $i ?>" type="button" role="tab" aria-controls="home" aria-selected="true"><?php the_title(); ?></button>
                </li>
            <?php
                $i++;
            endwhile;
            ?>
        </ul>
        <div class="tab-content pt-5" id="myTabContent">
        <?php
            $loop = new WP_Query($args);
            $h = 1;
            while ($loop->have_posts()) : $loop->the_post();   ?>
            	<div class="tab-pane fade <?= $h === 1 ? 'active show' : '' ?>" id="tab<?php echo $h ?>" role="tabpanel" aria-labelledby="home-tab<?php echo $h ?>">
                <?php the_post_thumbnail(); ?>
                    <div class="content"><?the_content()?></div>
            </div>
            <?php
            $h++;
            endwhile;
            ?>
        </div>
    </div>
<?
    wp_reset_postdata();
}
add_shortcode('tabs_section', 'tabs_section');
?>