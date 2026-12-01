<?php /** @var array $site @var array $testimonials */ ?>
<section class="page-hero">
  <div class="container hero-split">
    <div>
      <p class="eyebrow">About Northnet</p>
      <h1>Decades of trust. A broader role for what comes next.</h1>
      <p class="lead">Since 1998, Northnet Media has helped organizations use technology to grow — through websites, digital marketing, hosting and custom development. Today, as Northnet, we help organizations modernize how they attract customers, operate internally, serve clients and adopt emerging technology.</p>
    </div>
    <div class="photo-placeholder tall" role="img" aria-label="Photo coming soon: the Northnet team in a strategy session">
      <span>Team photo coming soon</span>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="story-title">
  <div class="container story-grid">
    <div>
      <p class="eyebrow">Our story</p>
      <h2 id="story-title">From your web team to your modernization partner</h2>
    </div>
    <div class="prose">
      <p>For more than two decades, Ontario businesses, municipalities, associations and tourism organizations have relied on Northnet for websites they can trust and a team that answers the phone. Some of our client relationships are now more than 15 years old.</p>
      <p>Along the way, our work kept growing beyond the website. Clients asked us how to follow up on leads, how to report on what was working, how to connect their systems — and, more recently, what AI means for their organization. We realized that the most valuable thing we offer isn't a deliverable. It's helping leaders understand what needs to improve, what should happen first, and how to get it done.</p>
      <p>That's why we now lead with strategy and stay for the long term. Websites, SEO, marketing, automation, custom development and AI are still core to what we do — they're simply the tools we use to create measurable business outcomes.</p>
      <p><strong>We are not in the website business, the SEO business or the AI business. We are in the business improvement business.</strong></p>
    </div>
  </div>
</section>

<section class="section values" aria-labelledby="values-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">What we believe</p>
      <h2 id="values-title">Technology should create real business outcomes, not additional complexity.</h2>
    </div>
    <div class="principle-grid">
      <div><h3>Practical over hype</h3><p>We recommend what will genuinely help — and say so when something isn't worth it yet.</p></div>
      <div><h3>Plain language</h3><p>Clear explanations, training and documentation so your team feels confident, not dependent.</p></div>
      <div><h3>Partnership over transactions</h3><p>We measure success by long-term results and relationships, not by tasks completed.</p></div>
      <div><h3>Keep learning</h3><p>We adopt new tools in our own business first, so our advice comes from experience.</p></div>
    </div>
  </div>
</section>

<section class="section team-section" id="team" aria-labelledby="team-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Our team</p>
      <h2 id="team-title">The people behind Northnet</h2>
      <p>A local, multidisciplinary team spanning strategy, design, development, SEO, marketing and operations.</p>
    </div>
    <div class="team-grid">
      <?php foreach ($site['team'] as $m): ?>
        <article class="team-card">
          <?php if ($m['photo']): ?>
            <img src="/<?= e($m['photo']) ?>" alt="<?= e($m['name']) ?>" width="400" height="400" loading="lazy">
          <?php else: ?>
            <div class="avatar" aria-hidden="true"><?= e(mb_substr($m['name'], 0, 1)) ?></div>
          <?php endif ?>
          <h3><?= e($m['name']) ?></h3>
          <p class="role"><?= e($m['role']) ?></p>
          <p><?= e($m['bio']) ?></p>
        </article>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="section proof" aria-labelledby="about-proof-title">
  <div class="container">
    <h2 id="about-proof-title" class="visually-hidden">Northnet by the numbers</h2>
    <dl class="stats">
      <?php foreach ($site['proof'] as $p): ?>
        <div class="stat"><dt><?= e($p['label']) ?></dt><dd><?= e($p['value']) ?></dd></div>
      <?php endforeach ?>
    </dl>
    <div class="testimonial-grid">
      <?php foreach (array_slice($testimonials, 0, 3) as $t) partial('testimonial', ['t' => $t]) ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="where-title">
  <div class="container story-grid">
    <div>
      <p class="eyebrow">Where we work</p>
      <h2 id="where-title">Rooted in Brockville. Working across Ontario.</h2>
    </div>
    <div class="prose">
      <p>We're proud of our Eastern Ontario roots and our long-standing relationships with local businesses and municipalities. Today we help organizations across Ontario modernize — with the capability to support growth-minded teams across Canada.</p>
      <p>Client websites are hosted in a Canadian data centre, and our team works remotely and in person, depending on what each engagement needs.</p>
    </div>
  </div>
</section>

<section class="section careers" id="careers" aria-labelledby="careers-title">
  <div class="container narrow center">
    <p class="eyebrow">Careers</p>
    <h2 id="careers-title">Want to help organizations move forward?</h2>
    <p>We're always interested in hearing from curious, practical people in strategy, design, development, marketing and AI. Send a short note and your résumé to <a href="mailto:<?= e(config('company.email')) ?>?subject=Careers%20at%20Northnet"><?= e(config('company.email')) ?></a>.</p>
  </div>
</section>

<?php partial('cta') ?>
