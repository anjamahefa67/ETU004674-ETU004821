<header>
  <nav>
    <a href="/">Accueil</a>
    <a href="/produits">Produits</a>
    <?php foreach ($categories as $c): ?>
      <a href="/produits?cat=<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
    <?php endforeach; ?>
  </nav>
</header>