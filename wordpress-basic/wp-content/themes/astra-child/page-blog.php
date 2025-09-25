<?php
/*
Template Name: Custom Blog Page
*/

get_header(); ?>

<div class="content-area">
    <main class="site-main">

        <section class="breadcrumb-section mb-0">
            <div class="breadcrumb-bg">
                <div class="container">
                    <nav aria-label="breadcrumb" data-aos="fade-up">
                        <h1 class="breadcrumb-heading">Blog</h1>
                        <ol class="breadcrumb ml-0" data-aos="fade-up">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <span class="symbol-breadcrumb">|</span>
                            <li class="breadcrumb-item active" aria-current="page">Blog</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </section>

        <section class="banner-bottom mb-80">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-3 col-md-4">
                        <div data-aos="fade-up">
                            <img src="http://localhost/verix/wp-content/uploads/2025/09/product.png" alt="SS Hinges Manufacturer in Ahmedabad" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8">
                        <div class="section-container" data-aos="fade-up">
                            <h2 class="heading">SS Hinges Manufacturer in Ahmedabad</h2>
                            <p class="description">Verix Hinges is commonly known as the Leading SS Hinges Manufacturer in Ahmedabad. We are the leading SS Butt Hinges Manufacturer in Ahmedabad-Gujarat & SS Bearing Hinges Manufacturer in Ahmedabad-Gujarat. Our Industrial Factory and Office is located in Ahmedabad, Gujarat. We supply Premium SS Hinges across various cities of India. Verix Hinges is a leading and Largest SS Hinges Exporter in India exporting international quality hinges to various countries like Srilanka, Bangladesh, Dubai, Middle East, USA, UK, Canada, Australia, Japan, Russia, and Africa.</p>
                            <h3><b>Premium SS Hinges Supplier in Ahmedabad</b></h3>
                            <p class="description">Verix Hinges is a leading SS Hinges Supplier in Ahmedabad. We are the leading Premium SS Hinges Supplier in India. We are commonly known for quality products.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-blog section-spacing">
            <div class="container">
                <div class="blog-contant">
                    <?php
                    $paged = max(1, get_query_var('paged'), get_query_var('page'));

                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 4,
                        'paged' => $paged,
                    );

                    $blog_query = new WP_Query($args);

                    if ($blog_query->have_posts()) :
                        while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                            
                            <article class="blog-post">
                                <div class="blog-card">
                                    <div class="card-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium_large'); ?>
                                            <span class="category-badge btn-box style3"><?php echo get_the_category()[0]->name; ?></span>
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h2 class="post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        <div class="post-excerpt">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        <div class="post-meta">
                                            <a class="btn-box style3" href="<?php the_permalink(); ?>">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </article>

                        <?php endwhile; ?>
                </div> <!-- Closing blog-contant div -->

                <div class="custom-pagination">
                    <?php
                    echo paginate_links(array(
                        'total' => $blog_query->max_num_pages,
                        'current' => $paged,
                        'prev_text' => __('« Previous'),
                        'next_text' => __('Next »'),
                        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format' => 'page/%#%/',
                    ));
                    ?>
                </div>

                <?php else : ?>
                    <p>No posts found.</p>
                <?php endif;

                wp_reset_postdata();
                ?>
            </div> <!-- Closing container div -->
        </section>

        <section class="tagline-section">
            <div class="container" data-aos="fade-up">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-12">
                        <h2 class="heading mb-2 text-center">SS Hinges Manufacturer in India</h2>
                        <p class="description text-center">Verix Hinges is commonly known as Leading SS Hinges Manufacturer in India. We are leading SS Butt Hinges Manufacturer in India & SS Bearing Hinges Manufacturer in India. Our Industrial Factory and Office is located in Ahmedabad, Gujarat. We supply Premium SS Hinges to across various cities of India. Verix Hinges is a leading and Largest SS Hinges Exporter in India exporting international quality hinges to various countries like Srilanka, Bangladesh, Dubai, Middle East, USA, UK, Canada, Australia, Japan, Russia and Africa.</p>
                    </div>
                    <div class="col-lg-12 text-center">
                        <div class="two-btn">
                            <a href="tel:+91 70961 11893" class="btn-box style"> <i class="fa-solid fa-phone-volume"></i> Call Us Now</a>  
                            <a href="asset/images/Verix_Brochure with products.pdf" target="_blank" class="btn-box style3"><i class="fa-solid fa-cloud-arrow-down"></i> Download Brochure</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>

<?php get_footer(); ?>
