<section class="section faq-section" aria-labelledby="faq-title">
  <div class="container narrow">
    <p class="eyebrow">Questions</p>
    <h2 id="faq-title"><?= e($title ?? 'Frequently asked questions') ?></h2>
    <div class="faq-list">
      <?php foreach ($faqs as $f): ?>
        <details class="faq">
          <summary><?= e($f['q']) ?></summary>
          <div class="faq-answer"><p><?= e($f['a']) ?></p></div>
        </details>
      <?php endforeach ?>
    </div>
  </div>
</section>
