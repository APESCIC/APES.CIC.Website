<?php
declare(strict_types=1);

$geckoHint = apes_gecko_guide_for_page((string) ($page_key ?? 'unknown'));
$geckoHref = (string) $geckoHint['href'];
$geckoExternal = preg_match('/^https?:\/\//i', $geckoHref) === 1;
?>
<aside class="gecko-guide" data-gecko-guide aria-labelledby="gecko-guide-title">
  <div class="gecko-guide__panel" data-gecko-guide-panel>
    <picture class="gecko-guide__mascot">
      <source srcset="/assets/mascot/gecko-guide.svg" type="image/svg+xml" />
      <source srcset="/assets/mascot/gecko-guide-128.webp 128w, /assets/mascot/gecko-guide-256.webp 256w" type="image/webp" sizes="72px" />
      <img src="/assets/mascot/gecko-guide-128.png" srcset="/assets/mascot/gecko-guide-128.png 128w, /assets/mascot/gecko-guide-256.png 256w" sizes="72px" width="72" height="72" alt="" decoding="async" />
    </picture>
    <div class="gecko-guide__copy">
      <p class="eyebrow">Navigation help</p>
      <h2 id="gecko-guide-title"><?= htmlspecialchars((string) $geckoHint['title'], ENT_QUOTES) ?></h2>
      <p id="gecko-guide-hint"><?= htmlspecialchars((string) $geckoHint['body'], ENT_QUOTES) ?></p>
      <div class="gecko-guide__actions">
        <a
          class="button button-primary"
          href="<?= htmlspecialchars($geckoHref, ENT_QUOTES) ?>"
          <?php if ($geckoExternal): ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
        ><?= htmlspecialchars((string) $geckoHint['label'], ENT_QUOTES) ?></a>
        <button class="button button-secondary gecko-guide__minimize" type="button" data-gecko-guide-minimize hidden>Minimize</button>
      </div>
    </div>
  </div>
  <button class="gecko-guide__restore button button-secondary" type="button" data-gecko-guide-restore hidden>Show Gecko Guide</button>
</aside>
