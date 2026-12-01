<?php /** @var array $site @var array $services @var ?array $heroQuote @var array $quotes */ ?>

<!-- 1. What Northnet does, for whom, and the next step -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow">Business modernization partner · Ontario</p>
      <h1>Better marketing and less manual work, planned and built by one team.</h1>
      <p class="lead">Northnet helps Ontario organizations decide where their website, marketing and internal systems need work. We turn that plan into websites, connected workflows and AI tools your team can use, and we support them after launch.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="/contact"><?= e(config('company.primary_cta')) ?></a>
        <a class="btn btn-secondary btn-lg" href="#start">Choose where to start</a>
      </div>
    </div>

    <aside class="hero-proof" aria-label="Our history and a client's view">
      <ul class="fact-row">
        <li><strong>Since 1998</strong> Based in Brockville</li>
        <li><strong>Hundreds</strong> of website projects</li>
      </ul>
      <?php if ($heroQuote): ?>
        <figure class="hero-quote">
          <blockquote><p><?= e($heroQuote['quote']) ?></p></blockquote>
          <figcaption><strong><?= e($heroQuote['author']) ?></strong> <?= e($heroQuote['organization']) ?></figcaption>
        </figure>
      <?php endif ?>
    </aside>
  </div>
</section>

<!-- 2. Choose a starting point: the four service categories -->
<section class="section start-section" id="start" aria-labelledby="start-title">
  <div class="container">
    <div class="section-head">
      <h2 id="start-title">Where would you like to start?</h2>
      <p>Most organizations come to us with one of these four needs. Each links to what we offer and how the work is scoped.</p>
    </div>
    <div class="need-cards">
      <?php foreach ($services as $slug => $s): ?>
        <a class="need-card" href="/<?= e($slug) ?>">
          <span class="need-q">“<?= e($s['need']) ?>”</span>
          <span class="need-name"><?= service_icon($slug) ?><?= e($s['name']) ?></span>
          <span class="need-text"><?= e($s['short']) ?></span>
          <span class="link-arrow">See the details <?= icon('arrow', 18) ?></span>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- 3. Two paths: strategic, or straight to a defined project -->
<section class="section paths-section" aria-labelledby="paths-title">
  <div class="container">
    <div class="section-head">
      <h2 id="paths-title">Two ways to work with us</h2>
    </div>
    <div class="path-rows">
      <div class="path-row">
        <h3>Several connected needs, or unsure where to begin</h3>
        <p>Start with a paid discovery engagement. It ends with a current-state summary, ranked priorities and initial recommendations. A detailed roadmap, and any build work, are scoped afterwards.</p>
        <a class="link-arrow" href="/business-modernization-advisory">How discovery works <?= icon('arrow', 18) ?></a>
      </div>
      <div class="path-row">
        <h3>A defined project, such as a new website or a support plan</h3>
        <p>Tell us what you need and we scope it directly. You don’t need an organizational assessment first.</p>
        <a class="link-arrow" href="/contact">Describe your project <?= icon('arrow', 18) ?></a>
      </div>
    </div>
  </div>
</section>

<!-- 4. The method, briefly -->
<section class="section process-band" aria-labelledby="process-title">
  <div class="container">
    <div class="section-head on-dark">
      <h2 id="process-title">How a typical engagement runs</h2>
    </div>
    <ol class="process-steps">
      <?php foreach ($site['process'] as $i => $s): ?>
        <li class="process-step">
          <span class="process-num"><?= $i + 1 ?></span>
          <h3><?= e($s['step']) ?></h3>
          <p><?= e($s['short']) ?></p>
        </li>
      <?php endforeach ?>
    </ol>
    <p class="center"><a class="link-arrow on-dark" href="/our-process">What happens at each stage <?= icon('arrow', 18) ?></a></p>
  </div>
</section>

<!-- 5. The outcome pillars: what the work should change -->
<section class="section" aria-labelledby="pillars-title">
  <div class="container pillar-layout">
    <div>
      <h2 id="pillars-title">What the work should change</h2>
      <p class="muted">We check every recommendation against these four outcomes. Most projects touch more than one.</p>
    </div>
    <dl class="pillar-rows">
      <?php foreach ($site['pillars'] as $p): ?>
        <div class="pillar-row pillar-<?= e($p['key']) ?>">
          <dt><span class="pillar-icon" aria-hidden="true"><?= icon($p['key'], 22) ?></span><?= e($p['title']) ?></dt>
          <dd><?= e($p['text']) ?></dd>
        </div>
      <?php endforeach ?>
    </dl>
  </div>
</section>

<!-- 6. Evidence: history, who we work with, client words -->
<section class="section proof" aria-labelledby="proof-title">
  <div class="container">
    <div class="section-head">
      <h2 id="proof-title">Who we work with</h2>
      <p>Northnet Media started building websites in Brockville in 1998. Clients today include municipalities, associations, tourism and hospitality businesses, professional firms, health clinics, manufacturers and trades across Ontario, and we can support teams elsewhere in Canada.</p>
    </div>
    <?php if ($quotes): ?>
      <div class="testimonial-grid two">
        <?php foreach ($quotes as $t) partial('testimonial', ['t' => $t]) ?>
      </div>
    <?php endif ?>
    <p><a class="link-arrow" href="/work">More from our clients <?= icon('arrow', 18) ?></a></p>
  </div>
</section>

<!-- 7. Next step -->
<?php partial('cta') ?>
