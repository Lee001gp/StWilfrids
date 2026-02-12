<?php get_header(); stwilfrids_breadcrumbs();
$series_terms = get_terms(['taxonomy' => 'series', 'hide_empty' => false]);
$tag_terms = get_terms(['taxonomy' => 'sermon_tag', 'hide_empty' => false]);
?>
<h1>Sermons Archive</h1>
<form method="get" aria-label="Sermon filters" class="card">
  <label>Search <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>"></label>
  <label>Preacher <input type="text" name="preacher" value="<?php echo esc_attr($_GET['preacher'] ?? ''); ?>"></label>
  <label>Series
    <select name="series">
      <option value="">All series</option>
      <?php foreach ($series_terms as $term) : ?>
        <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($_GET['series'] ?? '', $term->slug); ?>><?php echo esc_html($term->name); ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Tag
    <select name="sermon_tag">
      <option value="">All tags</option>
      <?php foreach ($tag_terms as $term) : ?>
        <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($_GET['sermon_tag'] ?? '', $term->slug); ?>><?php echo esc_html($term->name); ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button type="submit">Filter</button>
</form>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article class="card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
<?php endwhile; the_posts_pagination(); else: ?>
  <p>No sermons found.</p>
<?php endif; ?>
<?php get_footer(); ?>
