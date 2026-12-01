<?php /** @var array $services  Buying task: find the right category quickly. */ ?>
<section class="page-hero compact">
  <div class="container narrow">
    <p class="eyebrow">How we help</p>
    <h1>Find the right place to start</h1>
    <p class="lead">Our work falls into four areas. Pick the one closest to your situation, or start a conversation if it spans more than one.</p>
  </div>
</section>

<section class="section first" aria-label="Service categories">
  <div class="container">
    <div class="route-cards">
      <?php foreach ($services as $slug => $s): ?>
        <article class="route-card">
          <p class="need-q">“<?= e($s['need']) ?>”</p>
          <h2><a href="/<?= e($slug) ?>"><?= service_icon($slug) ?><?= e($s['name']) ?></a></h2>
          <p><?= e($s['short']) ?></p>
          <p class="route-offers"><span>Includes</span> <?= e(implode(' · ', array_column(array_slice($s['offers'], 0, 5), 'name'))) ?><?= count($s['offers']) > 5 ? ' and more' : '' ?></p>
          <a class="link-arrow" href="/<?= e($slug) ?>" aria-label="Details: <?= e($s['name']) ?>">Details <?= icon('arrow', 18) ?></a>
        </article>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section paths-section" aria-labelledby="paths-title">
  <div class="container">
    <div class="section-head">
      <h2 id="paths-title">Two ways to work with us</h2>
    </div>
    <div class="path-rows">
      <div class="path-row">
        <h3>Strategic path</h3>
        <p>For several connected needs, or no clear starting point.</p>
        <p class="path-flow">Conversation → Discovery → Roadmap → Projects → Ongoing support or advisory</p>
        <p class="muted">Each step is agreed separately. Discovery gives you priorities and initial recommendations; the roadmap and any projects are scoped afterwards.</p>
      </div>
      <div class="path-row">
        <h3>Direct project path</h3>
        <p>For a defined need such as a website, an SEO program, a support plan or a specific automation.</p>
        <p class="path-flow">Conversation → Scope → Proposal → Delivery → Support</p>
        <p class="muted">No organizational assessment required.</p>
      </div>
    </div>
  </div>
</section>

<?php partial('cta', ['title' => 'Not sure which area fits?', 'text' => 'Describe what you would like to improve. We’ll follow up to arrange a conversation and point you to a sensible first step.']) ?>
