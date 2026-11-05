<!-- お知らせ -->
<?php
$args = array(
  'post_type' => 'post',
  'posts_per_page' => 3,
  'orderby' => 'date',
  'order' => 'DESC',
);
$news_query = new WP_Query($args);
?>

<section class="section-news section fadein">
  <div class="section-news__inner inner">
    <h2 class="section-news__ttl">お知らせ</h2>

    <?php if ($news_query->have_posts()): ?>
      <ul class="section-news__list">
        <?php while ($news_query->have_posts()):
          $news_query->the_post(); ?>
          <li class="section-news__item">
            <a href="<?php the_permalink(); ?>">
              <!-- 正方形マーク -->
              <div class="section-news__mark"></div>

              <div class="section-news__content">
                <span class="section-news__date"><?php echo get_the_date('Y.m.d'); ?></span>
                <p class="section-news__txt">
                  <?php
                  // 記事のタイトルを表示（長い場合は38文字で切って「...」を付与）
                  echo esc_html(wp_html_excerpt(get_the_title(), 38, '...'));
                  ?>
                </p>
              </div>
            </a>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p>現在お知らせはありません。</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
  </div>
</section>
<!-- /お知らせ -->