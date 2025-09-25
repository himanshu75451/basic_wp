<?php
/*
Template Name: Category Page
*/

get_header(); ?>


<div class="content-area">
    <main class="site-main">
        
        <section class="inner-banner section-spacing">
            <div class="container">
                <h1 class="title">Discover uPVC Windows & Doors by Category</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/home">Home</a></li>
                        <li class="breadcrumb-item active"> Category</li>
                    </ol>
                </nav>
            </div>  
        </section>

        <section class="section-blog section-spacing">
            <div class="container">
                <div class="blog-contant">
                    <?php
                    $paged = max(1, get_query_var('paged'), get_query_var('page'));

                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 6,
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
                                            <span class="category-badge"><?php echo get_the_category()[0]->name; ?></span>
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
                                            <a href="<?php the_permalink(); ?>" class="common-btn" title="Read More">Read More</a>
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

    </main>
</div>

<?php get_footer(); ?>