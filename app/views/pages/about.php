<?php /** @var array $site @var array $testimonials */
$teamPhoto = $site['team_photo'] ?? null; // e.g. ['src' => 'assets/img/team.jpg', 'alt' => '...'] once a real photo exists
?>
<section class="page-hero compact">
  <div class="container <?= $teamPhoto ? 'hero-split' : 'narrow' ?>">
    <div>
      <p class="eyebrow">About Northnet</p>
      <h1>A Brockville web team that grew into a broader role</h1>
      <p class="lead">Northnet Media has built websites for Ontario organizations since 1998. We still do, and today we also help clients plan and build connected marketing, workflow automation and AI tools.</p>
    </div>
    <?php if ($teamPhoto): ?>
      <img class="hero-photo" src="/<?= e($teamPhoto['src']) ?>" alt="<?= e($teamPhoto['alt']) ?>" width="800" height="600">
    <?php endif ?>
  </div>
</section>

<section class="section first" aria-labelledby="story-title">
  <div class="container story-grid">
    <div>
      <h2 id="story-title">How the work changed</h2>
    </div>
    <div class="prose">
      <p>Northnet Media started in Brockville in 1998, designing and building websites for local businesses. Over the next two decades that grew into hosting, maintenance, custom WordPress development, SEO and digital marketing, for municipalities, associations, tourism businesses, clinics, trades and professional firms. Several of those clients have now worked with us for more than 15 years.</p>
      <p>As websites became more connected to the rest of a business, clients started asking different questions: how to follow up on enquiries faster, how to report on what was working, how to link the website to their other systems, and more recently what AI could do for their staff. Answering them meant looking at how the organization worked, not just at the website.</p>
      <p>So we now offer that review as work in its own right, through discovery and roadmaps, alongside the building and support we have always done. We present ourselves as Northnet; Northnet Media remains our legal name.</p>
    </div>
  </div>
</section>

<section class="section soft-band" aria-labelledby="work-title">
  <div class="container story-grid">
    <div>
      <h2 id="work-title">How we work</h2>
    </div>
    <ul class="plain-points">
      <li><strong>We say when something isn’t worth doing yet.</strong> A recommendation to wait is a valid outcome of a review.</li>
      <li><strong>We explain things in plain language.</strong> Training, documentation and short how-to videos are part of handover.</li>
      <li><strong>We stay after launch.</strong> Hosting, maintenance and support have been part of our work for most of our history.</li>
      <li><strong>We use the tools ourselves first.</strong> AI and automation tools we recommend are ones we have tried in our own work.</li>
    </ul>
  </div>
</section>

<section class="section team-section" id="team" aria-labelledby="team-title">
  <div class="container">
    <div class="section-head">
      <h2 id="team-title">The team</h2>
      <p>Strategy, design, development, SEO, marketing and operations, working remotely and in person depending on the engagement.</p>
    </div>
    <div class="team-grid">
      <?php foreach ($site['team'] as $m): ?>
        <article class="team-card<?= $m['photo'] ? ' has-photo' : '' ?>">
          <?php if ($m['photo']): ?>
            <img src="/<?= e($m['photo']) ?>" alt="<?= e($m['name']) ?>" width="400" height="400" loading="lazy">
          <?php endif ?>
          <h3><?= e($m['name']) ?></h3>
          <p class="role"><?= e($m['role']) ?></p>
          <p><?= e($m['bio']) ?></p>
        </article>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php if ($testimonials): ?>
<section class="section proof" aria-labelledby="about-proof-title">
  <div class="container">
    <h2 id="about-proof-title">Long-standing clients</h2>
    <div class="testimonial-grid two">
      <?php foreach ($testimonials as $t) partial('testimonial', ['t' => $t]) ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="section" aria-labelledby="where-title">
  <div class="container story-grid">
    <div>
      <h2 id="where-title">Where we work</h2>
    </div>
    <div class="prose">
      <p>We are based in Brockville and work with organizations across Ontario. We can also support teams elsewhere in Canada.</p>
      <p>Client websites are hosted in a Canadian data centre.</p>
    </div>
  </div>
</section>

<section class="section careers soft-band" id="careers" aria-labelledby="careers-title">
  <div class="container narrow">
    <h2 id="careers-title">Careers</h2>
    <p>We’re interested in hearing from people in strategy, design, development, marketing and AI. Send a short note and your résumé to <a href="mailto:<?= e(config('company.email')) ?>?subject=Careers%20at%20Northnet"><?= e(config('company.email')) ?></a>.</p>
  </div>
</section>

<?php partial('cta') ?>
