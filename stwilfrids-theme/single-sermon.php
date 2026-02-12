<?php get_header(); stwilfrids_breadcrumbs(); ?>
<?php while (have_posts()) : the_post();
$youtube_url = get_post_meta(get_the_ID(), 'youtube_url', true);
$video_mp4_url = get_post_meta(get_the_ID(), 'video_mp4_url', true);
$audio_mp3_url = get_post_meta(get_the_ID(), 'audio_mp3_url', true);
$pdf_url = get_post_meta(get_the_ID(), 'pdf_url', true);
?>
<article>
  <h1><?php the_title(); ?></h1>
  <ul>
    <li><strong>Date Preached:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'date_preached', true) ?: get_the_date()); ?></li>
    <li><strong>Preacher:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'preacher', true) ?: 'TBC'); ?></li>
    <li><strong>Passages:</strong> <?php echo esc_html(get_post_meta(get_the_ID(), 'passages', true) ?: 'Not specified'); ?></li>
  </ul>
  <div class="card"><?php echo wp_kses_post(get_post_meta(get_the_ID(), 'summary', true)); ?></div>
  <div class="embed-16x9">
    <?php if ($youtube_url) : echo wp_oembed_get($youtube_url); elseif ($video_mp4_url) : ?>
      <video controls src="<?php echo esc_url($video_mp4_url); ?>"></video>
    <?php else : ?>
      <div class="image-placeholder">No sermon video linked.</div>
    <?php endif; ?>
  </div>
  <?php the_content(); ?>
  <?php if ($audio_mp3_url) : ?><p><a href="<?php echo esc_url($audio_mp3_url); ?>">Download audio</a></p><?php endif; ?>
  <?php if ($pdf_url) : ?><p><a href="<?php echo esc_url($pdf_url); ?>">Download notes PDF</a></p><?php endif; ?>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
