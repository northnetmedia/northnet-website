<?php /** @var array $site @var array $services @var array $testimonials @var array $posts @var array $faqs */ ?>

<!-- 1. Purpose -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow">Business modernization partner · Ontario</p>
      <h1>Modernize your business with smarter websites, systems, automation and AI.</h1>
      <p class="lead">Northnet helps Ontario organizations improve how they attract customers, operate internally, serve clients and adopt practical technology. We bring strategy, implementation and long-term support together so your digital investments create real business outcomes.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="/contact"><?= e(config('company.primary_cta')) ?></a>
        <a class="btn btn-secondary btn-lg" href="/how-we-help">See How We Help</a>
      </div>
      <p class="hero-trust"><?= icon('check', 18) ?> Trusted by Ontario organizations since 1998</p>
    </div>

    <div class="hero-visual" aria-hidden="true">
      <div class="roadmap-card">
        <div class="roadmap-head">
          <span class="roadmap-title">Modernization roadmap</span>
          <span class="chip">90-day plan</span>
        </div>
        <div class="roadmap-cols">
          <div class="roadmap-col">
            <span class="roadmap-label">Now</span>
            <div class="roadmap-item is-growth"><span class="dot"></span>Clarify website messaging &amp; lead paths</div>
            <div class="roadmap-item is-automation"><span class="dot"></span>Automate enquiry follow-up</div>
          </div>
          <div class="roadmap-col">
            <span class="roadmap-label">Next</span>
            <div class="roadmap-item is-innovation"><span class="dot"></span>AI usage guidelines &amp; team training</div>
            <div class="roadmap-item is-productivity"><span class="dot"></span>Monthly reporting dashboard</div>
          </div>
          <div class="roadmap-col is-later">
            <span class="roadmap-label">Later</span>
            <div class="roadmap-item"><span class="dot"></span>Client portal</div>
            <div class="roadmap-item"><span class="dot"></span>Department workflow review</div>
          </div>
        </div>
        <ol class="roadmap-steps">
          <li class="done">Assess</li><li class="done">Prioritize</li><li class="current">Plan</li><li>Implement</li><li>Optimize</li>
        </ol>
      </div>
      <div class="float-card">
        <span class="float-kicker">Priority</span>
        <strong>High impact · Low effort</strong>
      </div>
    </div>
  </div>
</section>

<!-- 2. The problem -->
<section class="section problem" aria-labelledby="problem-title">
  <div class="container problem-grid">
    <div>
      <p class="eyebrow">Sound familiar?</p>
      <h2 id="problem-title">You know something needs to change. The hard part is knowing what to fix first.</h2>
    </div>
    <div>
      <ul class="problem-list">
        <li><span>Your website may need work.</span></li>
        <li><span>Your marketing may feel inconsistent.</span></li>
        <li><span>Your team may be losing hours to manual tasks.</span></li>
        <li><span>AI may feel important — but unclear.</span></li>
      </ul>
      <p class="problem-close">The challenge isn't a lack of options. It's knowing what matters most — and having the right partner to help you move forward.</p>
    </div>
  </div>
</section>

<!-- 3. What Northnet really does -->
<section class="section shift" aria-labelledby="shift-title">
  <div class="container narrow center">
    <p class="eyebrow">What we really do</p>
    <h2 id="shift-title">We don't just build websites. We help organizations become more capable.</h2>
    <p class="lead">Northnet helps clients identify opportunities, prioritize what matters and implement practical solutions that improve growth, efficiency, customer experience and team productivity.</p>
  </div>
  <div class="container">
    <div class="shift-compare">
      <div class="shift-col is-old">
        <h3>A typical vendor</h3>
        <ul>
          <li>Quotes the task you ask for</li>
          <li>Delivers disconnected projects</li>
          <li>Leads with tools and trends</li>
          <li>Moves on after launch</li>
        </ul>
      </div>
      <div class="shift-arrow" aria-hidden="true"><?= icon('arrow', 28) ?></div>
      <div class="shift-col is-new">
        <h3>Northnet</h3>
        <ul>
          <li><?= icon('check', 18) ?> Starts with the business problem</li>
          <li><?= icon('check', 18) ?> Connects strategy with implementation</li>
          <li><?= icon('check', 18) ?> Uses technology to create real outcomes</li>
          <li><?= icon('check', 18) ?> Stays involved as a long-term partner</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- 4. Four core pillars -->
<section class="section pillars-section" aria-labelledby="pillars-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Four core pillars</p>
      <h2 id="pillars-title">Where modernization creates value</h2>
    </div>
    <div class="pillars">
      <?php foreach ($site['pillars'] as $p): ?>
        <article class="pillar pillar-<?= e($p['key']) ?>">
          <span class="pillar-icon"><?= icon($p['key'], 28) ?></span>
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['text']) ?></p>
        </article>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- 5. Process -->
<section class="section process-band" aria-labelledby="process-title">
  <div class="container">
    <div class="section-head on-dark">
      <p class="eyebrow">The Northnet process</p>
      <h2 id="process-title">A practical process for meaningful digital improvement.</h2>
      <p class="lead">We start by understanding where you are, where the greatest opportunities exist and what should happen first. Then we help you plan, implement and continuously improve.</p>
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
    <p class="center"><a class="link-arrow on-dark" href="/our-process">Explore our process <?= icon('arrow', 18) ?></a></p>
  </div>
</section>

<!-- 6. How we help -->
<section class="section" aria-labelledby="help-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">How we help</p>
      <h2 id="help-title">Solutions organized around outcomes, not tasks</h2>
    </div>
    <div class="service-cards">
      <?php foreach ($services as $slug => $s): ?>
        <a class="service-card" href="/<?= e($slug) ?>">
          <span class="service-icon"><?= service_icon($slug) ?></span>
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['short']) ?></p>
          <span class="link-arrow">Learn more <?= icon('arrow', 18) ?></span>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- 7. Proof and credibility -->
<section class="section proof" aria-labelledby="proof-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Proof and credibility</p>
      <h2 id="proof-title">Built on decades of trust, strengthened for what comes next.</h2>
    </div>
    <dl class="stats">
      <?php foreach ($site['proof'] as $p): ?>
        <div class="stat"><dt><?= e($p['label']) ?></dt><dd><?= e($p['value']) ?></dd></div>
      <?php endforeach ?>
    </dl>
    <?php if ($testimonials): ?>
      <div class="testimonial-grid">
        <?php foreach (array_slice($testimonials, 0, 3) as $t) partial('testimonial', ['t' => $t]) ?>
      </div>
      <p class="center"><a class="link-arrow" href="/work">See our work and what clients say <?= icon('arrow', 18) ?></a></p>
    <?php endif ?>
  </div>
</section>

<!-- 8. Who we help -->
<section class="section sectors-section" aria-labelledby="sectors-title">
  <div class="container sectors-grid">
    <div>
      <p class="eyebrow">Who we help</p>
      <h2 id="sectors-title">For organizations ready to improve how they grow, operate and serve.</h2>
      <p>We work with growth-minded organizations that want to improve how they attract customers, serve clients, support their teams and use technology with greater confidence — across Ontario, with the capability to support teams across Canada.</p>
    </div>
    <ul class="sector-list">
      <?php foreach ($site['sectors'] as $s): ?>
        <li><strong><?= e($s['title']) ?></strong><span><?= e($s['text']) ?></span></li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php if ($posts): ?>
<section class="section insights-teaser" aria-labelledby="insights-title">
  <div class="container">
    <div class="section-head split">
      <div>
        <p class="eyebrow">Insights</p>
        <h2 id="insights-title">Practical thinking for business leaders</h2>
      </div>
      <a class="link-arrow" href="/insights">All insights <?= icon('arrow', 18) ?></a>
    </div>
    <div class="post-grid">
      <?php foreach ($posts as $post) partial('post-card', ['post' => $post]) ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php partial('faq', ['faqs' => $faqs, 'title' => 'Common questions about Northnet']) ?>

<!-- 9. Final CTA -->
<?php partial('cta') ?>
