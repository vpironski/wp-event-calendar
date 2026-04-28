<?php
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
});

// Category filter dropdown — injected after the top-bar nav (< > Today | Upcoming)
add_action('tribe_template_after_include:events/v2/list/top-bar/nav', 'cal_render_category_filter', 10, 3);
add_action('tribe_template_after_include:events/v2/month/top-bar/nav', 'cal_render_category_filter', 10, 3);
add_action('tribe_template_after_include:events/v2/day/top-bar/nav', 'cal_render_category_filter', 10, 3);

function cal_render_category_filter() {
    $categories = get_terms(['taxonomy' => 'tribe_events_cat', 'hide_empty' => true]);
    if ( empty( $categories ) || is_wp_error( $categories ) ) {
        return;
    }

    $current_slug = get_query_var('tribe_events_cat') ?: '';
    $base_url     = tribe_get_events_link();

    echo '<div class="cal-category-filter">';
    echo '<label for="cal-cat-select">Filter by category:</label>';
    echo '<select id="cal-cat-select" onchange="calFilterCategory(this)">';
    echo '<option value="" data-url="' . esc_url( $base_url ) . '">All Categories</option>';

    foreach ( $categories as $cat ) {
        $url      = trailingslashit( $base_url ) . 'category/' . $cat->slug . '/';
        $selected = selected( $current_slug, $cat->slug, false );
        printf(
            '<option value="%s" data-url="%s" %s>%s</option>',
            esc_attr( $cat->slug ),
            esc_url( $url ),
            $selected,
            esc_html( $cat->name )
        );
    }

    echo '</select>';
    echo '</div>';

    echo '<script>
    function calFilterCategory(sel) {
        window.location.href = sel.options[sel.selectedIndex].getAttribute("data-url");
    }
    </script>';
}
