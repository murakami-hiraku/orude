<!-- メモリアルグッズへの導線（goods） -->
<section class="section-goods section fadein">

  <div class="section-goods__inner inner">

    <div class="section-goods__content">

      <div class="section-goods__body">
        <p class="section-goods__label">メモリアルグッズ</p>
        <h2 class="section-goods__ttl">あの子のぬくもりを、<br class="hidden-pc">いつもそばに。</h2>
        <p class="section-goods__txt">火葬を終えたあと、ご遺骨をどうするか迷われる方は少なくありません。<br>
          遺骨ジュエリー専門店「inori」のメモリアルジュエリーなら、大切なあの子のご遺骨を身につけて、いつでも、どこでも、そばに感じていただけます。</p>
        <?php get_template_part('template-parts/parts/parts-btn', null, [
          'text'  => '詳しくはこちら',
          'link'  => '/goods/',
          'class' => '' // 色を変えたい時などの識別用クラス
        ]); ?>
      </div>

      <div class="section-goods__img">
        <img src="<?php echo get_template_directory_uri(); ?>/img/page-goods/goods-ttl-bg.jpg" alt="ペットを抱く女性">
      </div>

    </div>
  </div>

</section>
<!-- /メモリアルグッズへの導線（goods） -->
