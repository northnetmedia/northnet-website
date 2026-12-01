<?php /** @var array $s  Buying task: choose a starting point. */ ?>
<section class="section" aria-labelledby="choose-title">
  <div class="container">
    <div class="section-head">
      <h2 id="choose-title">Choose a starting point</h2>
      <p>Pick the row that matches where you are. If none fits, describe the situation and we’ll suggest one.</p>
    </div>
    <div class="offer-groups">
      <?php foreach ($s['offer_groups'] as $g) partial('offer-group', ['g' => $g]) ?>
    </div>
    <p class="note">No one can guarantee search rankings or placement in AI-generated answers. We build sound foundations, report what changes and adjust. Durations are typical ranges, not fixed dates.</p>
  </div>
</section>
