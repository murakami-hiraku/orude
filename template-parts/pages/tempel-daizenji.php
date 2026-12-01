<!-- ヘッダー -->
<?php get_header(); ?>
<!-- /ヘッダー -->

<main class="page-tempel">
  <?php
  get_template_part('template-parts/block/block-page-ttl');
  ?>

  <section class="tempel daizenji section fadein">

    <h2 class="tempel__ttl--main">大善寺</h2>
    <p class="tempel__add">〒543-0017 大阪市天王寺区城南寺町8-26</p>

    <div class="tempel__inner inner">

      <?php
      get_template_part('/template-parts/parts/parts-bg-circle')
        ?>
      <div class="tempel__container">
        <h2 class="tempel__ttl">約450年の歴史に見守られて、<br class="hidden-pc">やすらかな眠りを。</h2>
        <p class="tempel__txt">
          天正10年（1582年）正誉上人により創建された約450年の歴史をもつ浄土宗のお寺です。<br>
          「大阪新四十八願所阿弥陀巡礼」 第17番のお寺となっています。<br>
          長きにわたり受け継がれてきた祈りの場で、大切なペットたちも心を込めて供養させていただきます。
        </p>
      </div>

      <div class="tempel__cards">

        <div class="tempel__card card-1">
          <h2 class="tempel__card-ttl tempel__card-ttl--long">大切な方々と一緒にお別れの時間をお過ごしいただけます。</h2>
          <div class="tempel__card-img"><img
              src="<?php echo get_template_directory_uri(); ?>/img/page-tempel/daizenji-1.png" alt=""></div>
          <p class="tempel__card-lead">本堂にて僧侶による心を込めたご葬儀を執り行うプランです。ご希望の方には、火葬まで含めてご対応いたします。</p>
          <p class="tempel__card-notes">
            ※ご家族様は本堂内にお入りいただけます。ご友人など、ご家族様以外の方も本堂の外よりお見送りいただけます。</p>

          <!-- 2026.7.30 非表示に編集 -->
          <!-- <div class="tempel__card-head">

            <div class="box">
              <div class="img"> <img src="<?php echo get_template_directory_uri(); ?>/img/common/cat-dog-icon.png"
                  alt="">
              </div>
              <div class="txt">
                <div class="main">
                  <p class="example">料金例</p>
                  <p class="ex-txt">
                    ペットちゃん <span class="num">5</span>kg
                  </p>
                </div>
                <p class="sub">スタッフがお骨上げをする場合</p>
              </div>
            </div>

          </div> -->

          <div class="tempel__card-body">
            <div class="line line--1"></div>
            <div class="price price--1">
              <p>ご葬儀料金</p>
              <div>
                <span class="num">83,000</span>
                <span class="unit">
                  <small class="tax">(税込)</small>
                  <small class="yen">円</small>
                </span>
              </div>
            </div>
            <!-- 2026.7.30 非表示に編集 -->
            <!-- <div class="price price--2">
              <p>火葬料金</p>
              <div>
                <span class="num">31,900</span>
                <span class="unit">
                  <small class="tax">(税込)</small>
                  <small class="yen">円</small>
                </span>
              </div>
            </div> -->
            <div class="line line--2"></div>
            <!-- 2026.7.30 非表示に編集 -->
            <!-- <div class="total">
              <p>合計</p>
              <div>
                <span class="num">114,900</span>
                <span class="unit">
                  <small class="tax">(税込)</small>
                  <small class="yen">円</small>
                </span>
              </div>

            </div> -->
          </div>

          <div class="tempel__card-foot">
            <!-- 2026.7.30 非表示に編集 -->
            <!-- <p>ご家族でお骨上げをご希望の場合
              <span class="num">3,300</span>
              <span class="unit">
                <small class="tax">(税込)</small>
                <small class="yen">円</small>
              </span>
            </p> -->
            <p>火葬をご希望の場合は、別途承ります（体重により料金が異なります）。<br>※詳しくは、お問い合わせください。</p>
            <?php get_template_part('template-parts/parts/parts-btn', null, [
              'text' => '火葬料金はこちら',
              'link' => '/service-cremation/',
              'class' => 'tempel__cremation-btn--pc' // PC（横並び）時のみ表示
            ]); ?>

          </div>
        </div>

        <!-- SP（縦並び）時のみ表示：納骨墓カードと本堂葬儀カードの間に配置 -->
        <div class="tempel__cremation-btn tempel__cremation-btn--sp">
          <?php get_template_part('template-parts/parts/parts-btn', null, [
            'text' => '火葬料金はこちら',
            'link' => '/service-cremation/',
            'class' => ''
          ]); ?>
        </div>

        <div class="tempel__card card-2">
          <h2 class="tempel__card-ttl">ペット永代納骨墓</h2>
          <div class="tempel__card-img"><img
              src="<?php echo get_template_directory_uri(); ?>/img/page-tempel/daizenji-2.png" alt=""></div>
          <div class="tempel__card-head">

            <div class="box">

              <div class="container">
                <div class="txt txt-daizenji">
                  <div class="img"> <img src="<?php echo get_template_directory_uri(); ?>/img/common/cat-dog-icon.png"
                      alt="">
                  </div>
                  <div class="group">
                    <div class="main">
                      <p>納骨料１体</p>
                      <div>
                        <span class="num">20,000</span>
                        <span class="unit">
                          <small class="tax">(税込)</small>
                          <small class="yen">円</small>
                        </span>
                      </div>
                    </div>
                    <p class="sub">納骨法要を行う場合別途１万円</p>
                  </div>
                </div>
                <div class="txt txt-daizenji">
                  <div class="ttl ttl-daizenji">
                    <p>ステンレスプレート</p>
                    <p>お名前を彫刻いたします</p>
                  </div>
                  <div class="price-daizenji">
                    <span class="num">16,500</span>
                    <span class="unit">
                      <small class="tax">(税込)</small>
                      <small class="yen">円</small>
                    </span>
                  </div>
                </div>
              </div>

            </div>
            <p class="notes">宗旨・宗派問わずお納めいただけます。</p>
            <p class="notes">他社様で火葬されたご遺骨でもご納骨可能です。</p>
          </div>

          <div class="tempel__card-body">
            <h4 class="ttl">
              納骨代行
            </h4>
            <p class="txt">
              ご自宅に保管されているペットちゃんのご遺骨をスタッフがお伺いして丁寧にお預かりし、大善寺ペット永代供養墓へご納骨いたします。<br>
              他社様で火葬されたご遺骨もお引き受け可能です。
            </p>
            <div class="line line--3"></div>
            <p class="notes">※すべて完全予約制になっております。<br>　日程は、ご相談ください。<br>　直接お寺にお越しになられることは、<br>　ご遠慮ください。</p>
          </div>
        </div>

      </div>
    </div>

    <a href="https://osaka-daizenji.jp/" class="tempel__link">
      <p class="tempel__link-txt">大善寺ホームページ</p>

      <div class="tempel__link-img"><img
          src="<?php echo get_template_directory_uri(); ?>/img/page-tempel/daizenji-3.png" alt=""></div>
    </a>

  </section>

  <!-- コンタクト -->
  <?php get_template_part('template-parts/section/section-contact'); ?>
  <!-- /コンタクト -->

  <!-- スマホ専用固定ボタン -->
  <?php get_template_part('template-parts/parts/parts-fix-button'); ?>
  <!-- /スマホ専用固定ボタン -->

</main>

<!-- フッター -->
<?php get_footer(); ?>
<!-- /フッター -->