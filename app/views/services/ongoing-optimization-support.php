<?php /** @var array $s  Buying task: understand what support covers and what is scoped separately. */ ?>
<section class="section" aria-labelledby="scope-title">
  <div class="container">
    <div class="section-head">
      <h2 id="scope-title">What a support plan covers</h2>
      <p>Routine care and small changes are part of the plan. New development is quoted before we start, so there are no surprises on either side.</p>
    </div>
    <div class="scope-cols">
      <div class="scope-col">
        <h3>Included in a support plan</h3>
        <ul class="check-list">
          <?php foreach ($s['scope_in'] as $it): ?><li><?= icon('check', 18) ?><?= e($it) ?></li><?php endforeach ?>
        </ul>
      </div>
      <div class="scope-col is-out">
        <h3>Scoped and quoted separately</h3>
        <ul class="dash-list">
          <?php foreach ($s['scope_out'] as $it): ?><li><?= e($it) ?></li><?php endforeach ?>
        </ul>
      </div>
    </div>
    <p class="note">Your website is hosted in a Canadian data centre. Services connected to it, such as email marketing platforms, analytics or AI tools, are run by other companies and may store data outside Canada.</p>
  </div>
</section>

<section class="section soft-band" aria-labelledby="options-title">
  <div class="container">
    <h2 id="options-title" class="visually-hidden">Support and review options</h2>
    <?php partial('offer-group', ['g' => $s['offer_groups'][0]]) ?>
    <p class="note">Already a client? Send requests through <a href="/support">client support</a>.</p>
  </div>
</section>
