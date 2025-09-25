<?php get_header(); ?>


<div class="single-container">

  <main>
    <section class="breadcrumb-section mb-80">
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
    <section class="post-single section-spacing mb-80">
        <div class="container">
            <h2 class="heading"><?php the_title(); ?></h2>
            <div class="row flex-d">
                <div class="col-8 sm-col-12">
                    <div class="post-contant">
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                        <div class="post-content">
                            <?php the_content(); ?>
                        </div>
                        <?php
                            $categories = wp_get_post_categories(get_the_ID());
                            $args = array(
                            'category__in' => $categories,
                            'post__not_in' => array(get_the_ID()),
                            'posts_per_page' => 6,
                            'post_status' => 'publish'
                            );
                            $related_posts = new WP_Query($args);
                            ?>
                    </div>
                </div>
                <div class="col-4 sm-col-12">
                    <div class="bg-style2">
                        <div class="search-box" style="position:relative; width: 100%;">
                            <input type="text" id="searchInput" placeholder="Search..." autocomplete="off" />
                            <button type="button" class="search-icon" aria-label="Search"><i class="fas fa-search"></i></button>
                            <div class="suggestions" id="suggestions" style="display:none; position:absolute; top:100%; left:0; right:0; background:#fff; border:1px solid #ccc; max-height:300px; overflow-y:auto; z-index:1000;"></div>
                        </div>
                    </div>
                    <div class="cetegory-contant">
                        <div class="category-container">
                            <h2>Categories</h2>
                            <ul class="category-list">
                            <?php
                                    $categories = get_categories( array(
                                        'hide_empty' => 0
                                    ) );
                                    foreach ( $categories as $category ) {
                                        echo '<li><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">'
                                            . '<i class="fa-solid fa-circle-dot"></i> '
                                            . esc_html( $category->name ) . '</a></li>';
                                    }
                                    ?>
                            </ul>
                        </div>
                    </div>
                    <div class="recent-posts-container">
                        <h2>Recent Posts</h2>
                        <ul class="recent-posts-list">
                            <?php
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 3,
                                'post_status' => 'publish'
                            ));

                            foreach( $recent_posts as $post ) {
                                $post_id = $post['ID'];
                                $thumbnail = get_the_post_thumbnail($post_id, 'thumbnail');
                                $categories = get_the_category($post_id);
                                $category_name = !empty($categories) ? esc_html($categories[0]->name) : '';
                                $post_permalink = get_permalink($post_id);

                                echo '<li class="recent-post-item">';

                                    echo '<a href="' . $post_permalink . '">';

                                        // Thumbnail
                                        if ($thumbnail) {
                                            echo '<div class="recent-post-thumb">' . $thumbnail . '</div>';
                                        }

                                    echo '</a>';

                                    echo '<div class="recent-post-content">';

                                        echo '<div class="recent-post-title">
                                                <a href="' . $post_permalink . '">' . esc_html($post["post_title"]) . '</a>
                                            </div>';

                                    echo '</div>'; // Close .recent-post-content

                                echo '</li>';



                            }

                            wp_reset_query();
                            ?>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </section>
  </main>

</div>

<?php get_footer(); ?>
