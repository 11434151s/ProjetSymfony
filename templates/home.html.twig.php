<?php
$title = 'EcoShare — Landing Page';
ob_start(); ?>
<section class="landing-page">
  <div class="landing-container">
    <div class="landing-hero">
      <div class="landing-content">
        <h1 class="landing-title">Bienvenue sur <span class="accent-text">EcoShare</span></h1>
        <p class="landing-description">Gérez vos événements écologiques, partagez des outils et suivez l'impact de votre communauté en un seul endroit.</p>
        <a class="landing-btn" href="/dashboard">Commencer</a>
      </div>
      <div class="landing-illustration">
        <div class="illustration-card">
          <div class="card-icon">📊</div>
          <h3>Dashboard</h3>
          <p>Vue d'ensemble complète</p>
        </div>
        <div class="illustration-card">
          <div class="card-icon">🌱</div>
          <h3>Événements</h3>
          <p>Organisez et participez</p>
        </div>
        <div class="illustration-card">
          <div class="card-icon">🔧</div>
          <h3>Outils</h3>
          <p>Partagez vos ressources</p>
        </div>
      </div>
    </div>
    
    <div class="landing-features">
      <div class="feature-card">
        <div class="feature-icon purple-bg">📈</div>
        <h3>Statistiques</h3>
        <p>Suivez l'impact de vos actions</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon blue-bg">👥</div>
        <h3>Communauté</h3>
        <p>Connectez-vous avec d'autres</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon orange-bg">📍</div>
        <h3>Localisation</h3>
        <p>Trouvez des événements près de vous</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon teal-bg">🔒</div>
        <h3>Sécurité</h3>
        <p>Vos données sont protégées</p>
      </div>
    </div>
  </div>
</section>
<?php $content = ob_get_clean(); 
include __DIR__.'/base.html.twig.php';
?>
