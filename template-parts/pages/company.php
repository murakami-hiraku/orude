<!-- ヘッダー -->
<?php get_header(); ?>
<!-- /ヘッダー -->

<main class="page-company">
  <?php
  get_template_part('template-parts/block/block-page-ttl');
  ?>

  <!-- 私たちの想い（トップページと共通） -->
  <section class="section-concept section-concept--company section fadein">
    <?php get_template_part('template-parts/parts/parts-bg-circle'); ?>
    <?php get_template_part('template-parts/section/section-thought'); ?>
  </section>
  <!-- /私たちの想い -->

  <section class="page-company__section section fadein">
    <div class="page-company__inner inner">
      <div class="page-company__container">
        <?php
        get_template_part('template-parts/parts/parts-bg-flower--right')
          ?>
        <div class="page-company__box">
          <h2 class="page-company__ttl">会社概要</h2>
          <table class="page-company__table">
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">会社名</th>
              <td class="page-company__table-input">株式会社アエル・デ</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">サービスブランド</th>
              <td class="page-company__table-input">オルデ</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">代表者</th>
              <td class="page-company__table-input">代表取締役　北池　章一</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">所在地</th>
              <td class="page-company__table-input">
                <div class="page-company__address">
                  <p class="page-company__address-item">
                    <span class="page-company__address-label">本社</span>
                    〒583-0872<br>大阪府羽曳野市はびきの<br class="hidden-tb">3-316-84
                  </p>
                  <p class="page-company__address-item">
                    <span class="page-company__address-label">営業所</span>
                    〒558-0051<br>大阪市住吉区東粉浜<br class="hidden-tb">3-12-17
                  </p>
                </div>
              </td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">フリーダイヤル</th>
              <td class="page-company__table-input">0800-080-0188</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">営業時間</th>
              <td class="page-company__table-input">9:00〜18:00</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">創業</th>
              <td class="page-company__table-input">2025年7月31日</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">資本金</th>
              <td class="page-company__table-input">100万円</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">許可証</th>
              <td class="page-company__table-input">堺市移動火葬業開始届出書<br>大阪市移動火葬車使用開始届出書</td>
            </tr>
            <tr class="page-company__table-list">
              <th class="page-company__table-ttl">加盟団体</th>
              <td class="page-company__table-input">ペット火葬協会</td>
            </tr>
          </table>

        </div>
      </div>
    </div>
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