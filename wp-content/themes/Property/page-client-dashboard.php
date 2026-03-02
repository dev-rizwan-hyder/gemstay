<?php
/**
 * Template Name: Client Dashboard
 */
get_header();

if ( !is_user_logged_in() || !current_user_can('client') ) {
    echo '<div class="container py-5">';
    echo '<p>Please <a href="' . wp_login_url(get_permalink()) . '">login</a> as a client to access this dashboard.</p>';
    echo '</div>';
    get_footer();
    exit;
}

$current_user = wp_get_current_user();
?>

<div class="container py-5">

    <h2 class="mb-4">Welcome, <?php echo esc_html($current_user->display_name); ?></h2>

    <a href="<?php echo wp_logout_url(get_permalink()); ?>" class="btn btn-danger mb-4">Logout</a>

    <!-- =================== Properties Section =================== -->
    <h3>Your Properties</h3>

    <?php
    $args_property = array(
        'post_type' => 'property-carousel',
        'author' => $current_user->ID,
        'posts_per_page' => -1,
    );
    $query_property = new WP_Query($args_property);

    if ( $query_property->have_posts() ) :
        echo '<table class="table table-bordered mb-4">';
        echo '<tr><th>Title</th><th>Actions</th></tr>';
        while ($query_property->have_posts()) : $query_property->the_post();
            echo '<tr>';
            echo '<td>' . get_the_title() . '</td>';
            echo '<td>';
            echo '<a href="' . get_edit_post_link() . '" class="btn btn-warning btn-sm me-2">Edit</a>';
            echo '</td>';
            echo '</tr>';
        endwhile;
        echo '</table>';
    else :
        echo '<p>No properties added yet.</p>';
    endif;
    wp_reset_postdata();
    ?>

    <!-- Add New Property Form -->
    <div class="mb-5">
        <h4>Add New Property</h4>
        <?php
        acf_form(array(
            'post_id'       => 'new_post',
            'new_post'      => array(
                'post_type'   => 'property-carousel',
                'post_status' => 'publish'
            ),
            'submit_value'  => 'Add Property',
            'return'        => site_url('/client-dashboard')
        ));
        ?>
    </div>

    <!-- =================== Maps Section =================== -->
    <h3>Your Maps</h3>

    <?php
    $args_map = array(
        'post_type' => 'Propertie',
        'author' => $current_user->ID,
        'posts_per_page' => -1,
    );
    $query_map = new WP_Query($args_map);

    if ($query_map->have_posts()) :
        echo '<table class="table table-bordered mb-4">';
        echo '<tr><th>Title</th><th>Actions</th></tr>';
        while ($query_map->have_posts()) : $query_map->the_post();
            echo '<tr>';
            echo '<td>' . get_the_title() . '</td>';
            echo '<td>';
            echo '<a href="' . get_edit_post_link() . '" class="btn btn-warning btn-sm me-2">Edit</a>';
            echo '</td>';
            echo '</tr>';
        endwhile;
        echo '</table>';
    else :
        echo '<p>No maps added yet.</p>';
    endif;
    wp_reset_postdata();
    ?>

    <!-- Add New Map Form -->
    <div class="mb-5">
        <h4>Add New Map</h4>
        <?php
        acf_form(array(
            'post_id'       => 'new_post',
            'new_post'      => array(
                'post_type'   => 'Propertie',
                'post_status' => 'publish'
            ),
            'submit_value'  => 'Add Map',
            'return'        => site_url('/client-dashboard')
        ));
        ?>
    </div>

</div>

<?php get_footer(); ?>
