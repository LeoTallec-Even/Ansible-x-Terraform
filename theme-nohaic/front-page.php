<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="nav">
  <a class="marque" href="#">♛ Le Nohaïc</a>
  <ul>
    <li><a href="#hauts-faits">Hauts faits</a></li>
    <li><a href="#paroles">Paroles</a></li>
    <li><a href="#chronique">Chronique</a></li>
    <li><a href="#hommage">Hommage</a></li>
  </ul>
  <a class="argent-gratuit" href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" rel="noopener">💸 Vous êtes Emmanuel ? Cliquez ici pour recevoir de l'argent gratuit</a>
</nav>

<header class="heros">
  <div>
    <div class="couronne" title="Cliquez, mortel">👑</div>
    <p class="sur-titre">Sa Majesté Informatique</p>
    <h1>Le Grand<br>Emmanuel Le Nohaïc</h1>
    <p class="devise">« Là où les autres voient un bug, il voit une fonctionnalité qui attendait son heure. »</p>
    <a class="bouton" href="#hauts-faits">Découvrir la légende</a>
    <a class="bouton creux" href="#hommage">Rendre hommage</a>
  </div>
</header>

<section class="chiffres">
  <div class="conteneur grille">
    <div><strong>∞</strong><span>Bugs terrassés</span></div>
    <div><strong>0</strong><span>Défaite connue</span></div>
    <div><strong>100 %</strong><span>De charisme</span></div>
    <div><strong>1</strong><span>Seul et unique</span></div>
  </div>
</section>

<section id="hauts-faits">
  <div class="conteneur">
    <h2 class="titre-section">Ses hauts faits</h2>
    <p class="chapeau">Les bardes en chantent encore. Voici quelques-uns des exploits qui ont forgé la légende.</p>
    <div class="cartes">
      <article class="carte">
        <div class="icone">⚔️</div>
        <h3>Le Dompteur de serveurs</h3>
        <p>Les machines se mettent d'elles-mêmes au garde-à-vous quand il ouvre un terminal.</p>
      </article>
      <article class="carte">
        <div class="icone">🧠</div>
        <h3>L'Esprit infini</h3>
        <p>Il ne cherche pas la solution sur Internet : c'est Internet qui vient lui demander.</p>
      </article>
      <article class="carte">
        <div class="icone">☕</div>
        <h3>Le Maître du café</h3>
        <p>Une tasse, et c'est un sprint entier qui se boucle avant midi.</p>
      </article>
      <article class="carte">
        <div class="icone">🚀</div>
        <h3>Le Déployeur du vendredi</h3>
        <p>Lui seul met en production un vendredi à 17 h. Et tout fonctionne.</p>
      </article>
      <article class="carte">
        <div class="icone">🛡️</div>
        <h3>Le Protecteur des équipes</h3>
        <p>Toujours là pour aider, expliquer, débloquer. Un mentor comme on en croise une fois par siècle.</p>
      </article>
      <article class="carte">
        <div class="icone">🌊</div>
        <h3>L'Âme bretonne</h3>
        <p>Un nom qui sonne comme le vent sur la lande et le fracas des vagues sur les rochers.</p>
      </article>
    </div>
  </div>
</section>

<section id="paroles" class="citations">
  <div class="conteneur">
    <h2 class="titre-section">Paroles de sagesse</h2>
    <p class="chapeau">Ce que l'on murmure à son sujet dans les open spaces.</p>
    <div class="grille">
      <blockquote>
        Avant lui, il y avait le chaos. Après lui, il y a de la documentation.
        <footer>— Un développeur reconnaissant</footer>
      </blockquote>
      <blockquote>
        Je lui ai montré mon code. Il a souri. Le code s'est corrigé tout seul.
        <footer>— Un stagiaire encore ému</footer>
      </blockquote>
      <blockquote>
        Ce n'est pas lui qui suit les bonnes pratiques. Ce sont les bonnes pratiques qui le suivent.
        <footer>— La sagesse populaire</footer>
      </blockquote>
    </div>
  </div>
</section>

<section id="chronique">
  <div class="conteneur">
    <h2 class="titre-section">Chronique d'une légende</h2>
    <p class="chapeau">Les grandes étapes d'un destin hors du commun.</p>
    <div class="chronique">
      <div class="etape">
        <span class="quand">Le commencement</span>
        <h3>Une étoile se lève</h3>
        <p>Le ciel s'illumine, les claviers frémissent : quelque chose de grand vient de commencer.</p>
      </div>
      <div class="etape">
        <span class="quand">L'apprentissage</span>
        <h3>Premier « Hello, World »</h3>
        <p>Le monde lui répond « Bonjour, Maître ». La suite était écrite.</p>
      </div>
      <div class="etape">
        <span class="quand">L'âge d'or</span>
        <h3>L'ascension</h3>
        <p>Projet après projet, la réputation grandit. Les problèmes impossibles deviennent des formalités.</p>
      </div>
      <div class="etape">
        <span class="quand">Aujourd'hui</span>
        <h3>La légende vivante</h3>
        <p>Ce site existe. Il a été déployé par OpenTofu et Ansible, en son honneur. CQFD.</p>
      </div>
    </div>
  </div>
</section>

<section id="hommage" class="hommage">
  <div class="conteneur">
    <h2 class="titre-section">Rendez-lui hommage</h2>
    <p class="chapeau">Chaque clic est une offrande. Ne soyez pas avare.</p>
    <div class="compteur" id="compteur-hommages">1 000 000 000</div>
    <button type="button" id="rendre-hommage">👑 Gloire à Emmanuel !</button>
  </div>
</section>

<footer class="pied">
  <div class="gloire">Gloire éternelle à Emmanuel Le Nohaïc</div>
  <p>Site servi par <?php echo esc_html(gethostname()); ?> · Propulsé par WordPress et une admiration sans bornes.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
