<figure class="testimonial">
  <?php if (!empty($t['headline'])): ?><p class="testimonial-headline"><?= e($t['headline']) ?></p><?php endif ?>
  <blockquote><p><?= e($t['quote']) ?></p></blockquote>
  <figcaption>
    <?php if ($t['author']): ?><strong><?= e($t['author']) ?></strong><?php endif ?>
    <span><?= e($t['organization']) ?></span>
  </figcaption>
</figure>
