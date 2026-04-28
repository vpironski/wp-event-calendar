<?php
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
});

// Category filter dropdown on events archive pages
add_action('tribe_before_events_loop', 'cal_render_category_filter');
add_action('tribe_events_before_the_loop', 'cal_render_category_filter');

function cal_render_category_filter() {
    // Only on the main events archive, not single events
    if ( ! tribe_is_event_query() || is_singular() ) {
        return;
    }

    // Avoid rendering twice if both hooks fire
    static $rendered = false;
    if ( $rendered ) return;
    $rendered = true;

    $categories   = get_terms(['taxonomy' => 'tribe_events_cat', 'hide_empty' => true]);
    $current_slug = get_query_var('tribe_events_cat') ?: '';
    $base_url     = tribe_get_events_link();

    echo '<div class="cal-category-filter">';
    echo '<form method="get" action="">';
    echo '<label for="cal-cat-select">Filter by category:</label>';
    echo '<select id="cal-cat-select" name="cal_cat" onchange="calFilterCategory(this)">';
    echo '<option value="">All Categories</option>';

    foreach ( (array) $categories as $cat ) {
        $selected = selected( $current_slug, $cat->slug, false );
        printf(
            '<option value="%s" data-url="%s" %s>%s</option>',
            esc_attr( $cat->slug ),
            esc_url( trailingslashit( $base_url ) . 'category/' . $cat->slug . '/' ),
            $selected,
            esc_html( $cat->name )
        );
    }

    echo '</select>';
    echo '</form>';
    echo '</div>';

    echo '<script>
    function calFilterCategory(sel) {
        var opt = sel.options[sel.selectedIndex];
        if (opt.value === "") {
            window.location.href = "' . esc_url( $base_url ) . '";
        } else {
            window.location.href = opt.getAttribute("data-url");
        }
    }
    </script>';
}
