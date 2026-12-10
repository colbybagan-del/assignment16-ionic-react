
<?php

// Allow the Ionic desktop browser and Android app to access the REST API.
add_filter( 'allowed_http_origins', 'assignment16_allow_ionic_origins' );

function assignment16_allow_ionic_origins( $origins ) {

    $origins[] = 'http://localhost:8100';
    $origins[] = 'https://localhost';

    return $origins;
}


// Load the parent theme stylesheet.
add_action( 'wp_enqueue_scripts', 'assignment12_enqueue_parent_styles' );

function assignment12_enqueue_parent_styles() {
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );
}


// Register all custom REST API endpoints.
add_action( 'rest_api_init', function () {

    // Existing Assignment 13 endpoint.
    register_rest_route( 'twentytwentyfive-child/v1', '/latest-posts/(?P<category_id>\d+)', array(
        'methods'  => 'GET',
        'callback' => 'assignment12_get_latest_posts_by_category',
        'permission_callback' => '__return_true',
    ));

    // Movies endpoint.
    register_rest_route( 'twentytwentyfive-child/v1', '/movies', array(
        'methods'  => 'GET',
        'callback' => 'assignment14_get_movies',
        'permission_callback' => '__return_true',
    ));

    // Games endpoint.
    register_rest_route( 'twentytwentyfive-child/v1', '/games', array(
        'methods'  => 'GET',
        'callback' => 'assignment14_get_games',
        'permission_callback' => '__return_true',
    ));

    // Books endpoint.
    register_rest_route( 'twentytwentyfive-child/v1', '/books', array(
        'methods'  => 'GET',
        'callback' => 'assignment14_get_books',
        'permission_callback' => '__return_true',
    ));
});


// Retrieve posts belonging to the requested category.
function assignment12_get_latest_posts_by_category( $request ) {

    $args = array(
        'category' => $request['category_id']
    );

    $posts = get_posts( $args );

    if ( empty( $posts ) ) {
        return new WP_Error(
            'empty_category',
            'There are no posts to display',
            array( 'status' => 404 )
        );
    }

    $response = new WP_REST_Response( $posts );
    $response->set_status( 200 );

    return $response;
}


// Convert image attachment IDs into image URLs.
function assignment16_add_image_urls( $items ) {

    foreach ( $items as $item ) {

        if ( ! empty( $item->image ) ) {

            if ( is_numeric( $item->image ) ) {
                $item->image_url = wp_get_attachment_image_url(
                    absint( $item->image ),
                    'full'
                );
            } else {
                $item->image_url = esc_url_raw( $item->image );
            }

        } else {
            $item->image_url = '';
        }
    }

    return $items;
}


// Retrieve Movies using a custom SQL query.
function assignment14_get_movies() {

    global $wpdb;

    $sql = $wpdb->prepare(
        "SELECT
            p.ID,
            p.post_title,
            p.post_content,
            p.post_date,
            genre.meta_value AS genre,
            release_year.meta_value AS release_year,
            rating.meta_value AS rating,
            director.meta_value AS director,
            image.meta_value AS image
        FROM {$wpdb->posts} AS p
        LEFT JOIN {$wpdb->postmeta} AS genre
            ON p.ID = genre.post_id AND genre.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS release_year
            ON p.ID = release_year.post_id AND release_year.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS rating
            ON p.ID = rating.post_id AND rating.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS director
            ON p.ID = director.post_id AND director.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS image
            ON p.ID = image.post_id AND image.meta_key = %s
        WHERE p.post_type = %s
        AND p.post_status = 'publish'
        ORDER BY p.post_date DESC",
        'genre',
        'release_year',
        'rating',
        'director',
        'image',
        'movie'
    );

    $movies = $wpdb->get_results( $sql );

    $movies = assignment16_add_image_urls( $movies );

    return new WP_REST_Response( $movies, 200 );
}


// Retrieve Games using a custom SQL query.
function assignment14_get_games() {

    global $wpdb;

    $sql = $wpdb->prepare(
        "SELECT
            p.ID,
            p.post_title,
            p.post_content,
            p.post_date,
            genre.meta_value AS genre,
            release_year.meta_value AS release_year,
            rating.meta_value AS rating,
            developer.meta_value AS developer,
            image.meta_value AS image
        FROM {$wpdb->posts} AS p
        LEFT JOIN {$wpdb->postmeta} AS genre
            ON p.ID = genre.post_id AND genre.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS release_year
            ON p.ID = release_year.post_id AND release_year.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS rating
            ON p.ID = rating.post_id AND rating.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS developer
            ON p.ID = developer.post_id AND developer.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS image
            ON p.ID = image.post_id AND image.meta_key = %s
        WHERE p.post_type = %s
        AND p.post_status = 'publish'
        ORDER BY p.post_date DESC",
        'genre',
        'release_year',
        'rating',
        'developer',
        'image',
        'game'
    );

    $games = $wpdb->get_results( $sql );

    $games = assignment16_add_image_urls( $games );

    return new WP_REST_Response( $games, 200 );
}


// Retrieve Books using a custom SQL query.
function assignment14_get_books() {

    global $wpdb;

    $sql = $wpdb->prepare(
        "SELECT
            p.ID,
            p.post_title,
            p.post_content,
            p.post_date,
            genre.meta_value AS genre,
            publication_year.meta_value AS publication_year,
            rating.meta_value AS rating,
            author.meta_value AS author
        FROM {$wpdb->posts} AS p
        LEFT JOIN {$wpdb->postmeta} AS genre
            ON p.ID = genre.post_id AND genre.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS publication_year
            ON p.ID = publication_year.post_id AND publication_year.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS rating
            ON p.ID = rating.post_id AND rating.meta_key = %s
        LEFT JOIN {$wpdb->postmeta} AS author
            ON p.ID = author.post_id AND author.meta_key = %s
        WHERE p.post_type = %s
        AND p.post_status = 'publish'
        ORDER BY p.post_date DESC",
        'genre',
        'publication_year',
        'rating',
        'author',
        'book'
    );

    $books = $wpdb->get_results( $sql );

    return new WP_REST_Response( $books, 200 );
}
