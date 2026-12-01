<section class="page-hero">
  <div class="container narrow">
    <p class="eyebrow">How we help</p>
    <h1>Practical technology for real business improvement.</h1>
    <p class="lead">Websites, marketing, automation, software and AI are tools. What matters is the outcome: more of the right customers, a more productive team, better experiences for the people you serve — and the confidence to keep moving forward.</p>
  </div>
</section>

<section class="section" aria-labelledby="fit-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Find where you fit</p>
      <h2 id="fit-title">Start with the challenge you're facing</h2>
    </div>
    <div class="fit-grid">
      <a class="fit-card" href="/business-modernization-advisory">
        <p class="fit-q">“We know we need to change, but we're not sure what to do first.”</p>
        <span class="link-arrow">Business Modernization &amp; Advisory <?= icon('arrow', 18) ?></span>
      </a>
      <a class="fit-card" href="/websites-digital-growth">
        <p class="fit-q">“Our website and marketing aren't bringing in the right enquiries.”</p>
        <span class="link-arrow">Websites &amp; Digital Growth <?= icon('arrow', 18) ?></span>
      </a>
      <a class="fit-card" href="/ai-automation-productivity">
        <p class="fit-q">“Our team is buried in manual work, and AI feels important but unclear.”</p>
        <span class="link-arrow">AI, Automation &amp; Productivity <?= icon('arrow', 18) ?></span>
      </a>
      <a class="fit-card" href="/ongoing-optimization-support">
        <p class="fit-q">“We want a reliable partner looking after our digital foundations.”</p>
        <span class="link-arrow">Ongoing Optimization &amp; Support <?= icon('arrow', 18) ?></span>
      </a>
    </div>
  </div>
</section>

<?php foreach ($services as $slug => $s): ?>
<section class="section service-overview<?= $slug === array_key_first($services) ? '' : '' ?>" aria-labelledby="ov-<?= e($slug) ?>">
  <div class="container overview-grid">
    <div>
      <span class="service-icon"><?= service_icon($slug) ?></span>
      <h2 id="ov-<?= e($slug) ?>"><?= e($s['name']) ?></h2>
      <p class="lead"><?= e($s['short']) ?></p>
      <a class="btn btn-secondary" href="/<?= e($slug) ?>">Explore <?= e($s['name']) ?></a>
    </div>
    <div class="overview-offers">
      <h3 class="small-title">Common starting points</h3>
      <ul class="offer-mini">
        <?php foreach ($s['offers'] as $o): ?>
          <li><strong><?= e($o['name']) ?></strong><span><?= e($o['text']) ?></span></li>
        <?php endforeach ?>
      </ul>
    </div>
  </div>
</section>
<?php endforeach ?>

<section class="section two-paths" aria-labelledby="paths-title">
  <div class="container">
    <div class="section-head center">
      <p class="eyebrow">Two ways to work with us</p>
      <h2 id="paths-title">Strategy first — or straight to the project</h2>
    </div>
    <div class="paths">
      <div class="path is-recommended">
        <span class="chip">Recommended</span>
        <h3>The strategic path</h3>
        <p>For organizations with several connected needs, or that aren't sure where to start.</p>
        <p class="path-flow">Conversation → Discovery → Roadmap → Implementation → Ongoing advisory</p>
      </div>
      <div class="path">
        <h3>The direct project path</h3>
        <p>For organizations that already know exactly what they need — a website, SEO, support or a campaign.</p>
        <p class="path-flow">Conversation → Scope → Proposal → Delivery → Support &amp; optimization</p>
      </div>
    </div>
  </div>
</section>

<?php partial('cta', ['title' => 'Not sure which fits? That\'s a great place to start.']) ?>
