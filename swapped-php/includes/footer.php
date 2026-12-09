</main>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="container foot-grid">
    <div>
      <div class="brand big">SWAPPED</div>
      <p>An animated comedy adventure from Skydance Animation. Streaming on Netflix.</p>
    </div>
    <ul class="foot-links">
<?php foreach ($NAV as $key => $label): ?>
      <li><a href="<?= e(page_url($key)) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
    </ul>
    <div class="social">
      <a href="https://www.facebook.com/netflixfamily" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.5-3.2h-3.2V8.7c0-.9.4-1.7 1.8-1.7h1.5V4.2S15.4 4 14.2 4C11.7 4 10 5.5 10 8.2v2.6H7.3V14H10v8h3.5z"/></svg></a>
      <a href="https://x.com/netflixfamily" target="_blank" rel="noopener" aria-label="X"><svg viewBox="0 0 24 24"><path d="M17.8 3h3L14.2 10.5 22 21h-6.1l-4.8-6.3L5.6 21h-3l7.1-8.1L2.3 3h6.2l4.3 5.8L17.8 3zm-1.1 16.2h1.7L7.7 4.7H5.9l10.8 14.5z"/></svg></a>
      <a href="https://www.instagram.com/netflixfamily" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.3-3.2a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z"/></svg></a>
      <a href="https://www.youtube.com/watch?v=glgmAwRDP8s" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3-5.2 3z"/></svg></a>
    </div>
  </div>
  <p class="copy">&copy; 2026 SWAPPED fan promotional site. SWAPPED, its characters and artwork are &copy; Skydance Animation / Netflix. This is an unofficial tribute page and is not affiliated with Netflix or Skydance.</p>
</footer>

<?= $overlay ?>

<?php if (!empty($_SESSION['flash'])): ?>
<div class="flash" role="status" aria-live="polite"><?= e($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif; ?>
</body>
</html>
