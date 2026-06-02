  </main>

  <footer class="site-footer bg-dark text-light mt-auto">
    <div class="container py-4">
      <div class="row gy-4">
        <div class="col-md-4">
          <h2 class="h6">Mon site</h2>
          <p class="small text-secondary mb-0">Un site cree avec PHP & Bootstrap.</p>
        </div>
        <div class="col-md-4">
          <h2 class="h6">Navigation</h2>
          <ul class="list-unstyled small mb-0">
            <?php foreach (getNavLinks() as $page => $link): ?>
              <?php if (in_array($page, ['accueil', 'menu', 'contact'], true)): ?>
                <li><a class="footer-link" href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="col-md-4">
          <h2 class="h6">A propos</h2>
          <p class="small text-secondary mb-0">Cours de PHP 2026</p>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <p class="small text-secondary text-center mb-0">&copy; <?= date('Y') ?> Mon site</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

