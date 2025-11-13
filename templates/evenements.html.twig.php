<?php
$title = 'EcoShare — Événements';
ob_start(); ?>
<div class="layout">
  <?php include __DIR__.'/sidebar.php'; ?>
  <section class="main">
    <div class="container">
      <h2>Événements</h2>
      <p class="subtitle">Gérez et participez aux événements écologiques</p>
      
      <div class="grid" style="margin-top: 2rem;">
        <div class="card">
          <h3>Nettoyage de plage</h3>
          <p class="muted">28 Septembre 2024</p>
          <p>Rejoignez-nous pour nettoyer la plage et protéger l'environnement marin.</p>
          <a href="#" class="btn" style="margin-top: 1rem; display: inline-block;">Participer</a>
        </div>
        <div class="card">
          <h3>Atelier compost</h3>
          <p class="muted">03 Octobre 2024</p>
          <p>Apprenez à créer votre propre compost et réduire vos déchets.</p>
          <a href="#" class="btn" style="margin-top: 1rem; display: inline-block;">Participer</a>
        </div>
        <div class="card">
          <h3>Collecte de plantes</h3>
          <p class="muted">10 Octobre 2024</p>
          <p>Échangez et collectez des plantes pour verdir votre quartier.</p>
          <a href="#" class="btn" style="margin-top: 1rem; display: inline-block;">Participer</a>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/base.html.twig.php';
?>

