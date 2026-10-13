<footer class="site-footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a href="index.php" class="footer-brand" aria-label="<?= e(SITE['name']) ?> home"><?= logo('light') ?></a>
        <p class="mt-4"><?= e(SITE['description']) ?></p>
        <div class="social d-flex gap-2 mt-4">
          <a href="<?= e(SOCIAL['linkedin']) ?>" target="_blank" rel="noopener" aria-label="Pride Group on LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="<?= e(SOCIAL['facebook']) ?>" target="_blank" rel="noopener" aria-label="Pride Group on Facebook"><i class="bi bi-facebook"></i></a>
          <a href="<?= e(SOCIAL['x']) ?>" target="_blank" rel="noopener" aria-label="Pride Group on X"><i class="bi bi-twitter-x"></i></a>
        </div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <h2 class="footer-title">About Us</h2>
        <ul class="list-unstyled footer-links">
          <li><a href="#about">Our Profile</a></li>
          <li><a href="#leadership">Our Leadership</a></li>
          <li><a href="#responsibility">Corporate Governance</a></li>
          <li><a href="#responsibility">Social Responsibility</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <h2 class="footer-title">Group</h2>
        <ul class="list-unstyled footer-links">
          <li><a href="#companies">Affiliates &amp; Subsidiaries</a></li>
          <li><a href="#news">News &amp; Articles</a></li>
          <li><a href="#news">Photo Gallery</a></li>
          <li><a href="#careers">Careers</a></li>
        </ul>
      </div>
      <div class="col-md-4 col-lg-4">
        <h2 class="footer-title">Head Office</h2>
        <address class="footer-links mb-0">
          <?= e(CONTACT['address']) ?>. <?= e(CONTACT['po_box']) ?><br>
          <?php foreach (CONTACT['phones'] as $p): ?>
            <a href="tel:<?= e(tel($p)) ?>"><?= e($p) ?></a><br>
          <?php endforeach; ?>
          <a href="mailto:<?= e(CONTACT['email']) ?>"><?= e(CONTACT['email']) ?></a>
        </address>
      </div>
    </div>
    <div class="footer-bottom d-flex flex-wrap justify-content-between gap-3">
      <span>&copy; <?= date('Y') ?> <?= e(SITE['name']) ?>. All rights reserved.</span>
      <a href="#top" class="js-scroll-top">Back to top <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
