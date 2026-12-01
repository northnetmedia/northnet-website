<?php $c = config('company'); $services = PublicController::services(); ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <img src="/assets/img/logo-light.png" alt="Northnet" width="170" height="37" loading="lazy">
        <p>A business modernization partner helping Ontario organizations grow, adapt and work smarter through strategy, websites, automation, AI and digital technology.</p>
        <address>
          <a href="<?= e(phone_link()) ?>"><?= e($c['phone']) ?></a><br>
          <a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a><br>
          <?= e($c['city']) ?>, Ontario, Canada
        </address>
        <ul class="social" aria-label="Northnet on social media">
          <li><a href="<?= e($c['social']['linkedin']) ?>" rel="noopener" target="_blank" aria-label="LinkedIn (opens in a new tab)"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1-.02-5zM3 9.75h4V21H3zM9.5 9.75h3.8v1.6h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1V21h-4v-4.9c0-1.17-.02-2.68-1.63-2.68-1.64 0-1.89 1.28-1.89 2.6V21h-4z"/></svg></a></li>
          <li><a href="<?= e($c['social']['facebook']) ?>" rel="noopener" target="_blank" aria-label="Facebook (opens in a new tab)"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.87.25-1.45 1.5-1.45h1.55V4.47A20.8 20.8 0 0 0 14.3 4.3c-2.2 0-3.8 1.35-3.8 3.83V10.5H8v3h2.5V21z"/></svg></a></li>
        </ul>
      </div>

      <nav class="footer-nav" aria-label="Footer">
        <div>
          <h2>How we help</h2>
          <ul>
            <?php foreach ($services as $slug => $s): ?><li><a href="/<?= e($slug) ?>"><?= e($s['name']) ?></a></li><?php endforeach ?>
            <li><a href="/our-process">Our process</a></li>
          </ul>
        </div>
        <div>
          <h2>Company</h2>
          <ul>
            <li><a href="/about">About Northnet</a></li>
            <li><a href="/work">Work</a></li>
            <li><a href="/insights">Insights</a></li>
            <li><a href="/about#careers">Careers</a></li>
            <li><a href="/support">Client support</a></li>
            <li><a href="/contact">Contact</a></li>
          </ul>
        </div>
      </nav>

      <div class="footer-newsletter" id="newsletter">
        <h2>Northnet Insights</h2>
        <p>Practical ideas on modernization, AI and digital growth. Occasional, useful, never spammy.</p>
        <?php partial('newsletter-form') ?>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= e($c['legal_name']) ?>. All rights reserved. Proudly based in Brockville, Ontario.</p>
      <ul>
        <li><a href="/privacy">Privacy</a></li>
        <li><a href="/terms">Terms</a></li>
        <li><a href="/accessibility">Accessibility</a></li>
        <li><a href="/sitemap.xml">Sitemap</a></li>
      </ul>
    </div>
  </div>
</footer>
