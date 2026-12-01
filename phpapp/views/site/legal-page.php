<?php /* Hukuk sayfası gövdesi — site layout içinde. $legalTitle, $legalSubtitle, $legalContent (HTML) */ ?>
<section class="sec" style="padding-top:44px">
  <div class="wrap" style="max-width:820px">
    <span class="kicker-line"><?= e($t('foot_legal')) ?></span>
    <h1 class="h1" style="margin-top:12px;font-size:clamp(28px,4vw,38px)"><?= e($legalTitle) ?></h1>
    <?php if (!empty($legalSubtitle)): ?>
      <p class="lead" style="margin-top:10px"><?= e($legalSubtitle) ?></p>
    <?php endif; ?>
    <div class="prose" style="max-width:none;margin-top:24px"><?= $legalContent ?></div>
  </div>
</section>
