<?php get_header(); ?>

<?php 
$front_page_id = get_option('page_on_front');
$announcement = get_field('announcement_text', $front_page_id);
?>

<!-- ================= ANNOUNCEMENT BAR ================= -->
<?php if($announcement): ?>
    <div class="announcement-bar">
        <?php echo esc_html($announcement); ?>
    </div>
<?php endif; ?>


<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="header-container">

        <div class="header-left">
            <div class="menu-icon">☰</div>

            <div class="logo">
                <a href="<?php echo home_url(); ?>">SHOP.CO</a>
            </div>
        </div>

        <div class="header-icons">
            <span>🔍</span>
            <span>🛒</span>
            <span>👤</span>
        </div>

    </div>
</header>


<?php
/* ================= HERO SECTION ================= */
$hero_image = get_field('hero_image', $front_page_id);
$hero_heading = get_field('hero_heading', $front_page_id);
$hero_subheading = get_field('hero_subheading', $front_page_id);
$hero_button_text = get_field('hero_button_text', $front_page_id);
$hero_button_link = get_field('hero_button_link', $front_page_id);
?>

<section class="hero" style="background-image: url('<?php echo esc_url($hero_image); ?>');">

    <div class="hero-content">
        <h1><?php echo esc_html($hero_heading); ?></h1>
        <p><?php echo esc_html($hero_subheading); ?></p>

        <?php if($hero_button_text): ?>
            <a href="<?php echo esc_url($hero_button_link); ?>" class="hero-btn">
                <?php echo esc_html($hero_button_text); ?>
            </a>
        <?php endif; ?>
    </div>
</section>


<!-- ================= BRANDS ================= -->
<section class="brands">
<?php
$brands = new WP_Query(array(
    'post_type' => 'brand',
    'posts_per_page' => -1
));

if($brands->have_posts()):
    while($brands->have_posts()): $brands->the_post();
?>
        <div class="brand-item">
            <?php the_post_thumbnail('medium'); ?>
        </div>
<?php
    endwhile;
endif;
wp_reset_postdata();
?>
</section>


<?php
/* ================= NEW ARRIVALS ================= */
$category_id = get_field('new_arrivals_category', $front_page_id);

if($category_id):

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 2,
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $category_id,
            ),
        ),
    );

    $products = new WP_Query($args);
?>

<section class="new-arrivals">
    <h2>New Arrivals</h2>

    <div class="products">
        <?php 
        if($products->have_posts()):
            while($products->have_posts()): 
                $products->the_post();

                $product = wc_get_product(get_the_ID());
        ?>
                
            <div class="product-card">

                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('medium'); ?>
                </a>

                <h3><?php the_title(); ?></h3>

                <div class="product-price">
                    <?php echo $product->get_price_html(); ?>
                </div>

                <div class="product-rating">
                    <?php echo wc_get_rating_html($product->get_average_rating()); ?>
                </div>

            </div>
  
        <?php 
            endwhile;
        endif;
        wp_reset_postdata(); 
        ?>
    </div>
              <div class="view-all-wrapper">
    <a href="<?php echo get_permalink( wc_get_page_id('shop') ); ?>" class="view-all-btn">
        View All
    </a>
</div>
</section>

<?php endif; ?>


<?php get_footer(); ?>