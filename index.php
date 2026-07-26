<?php
declare(strict_types=1);
require __DIR__ . '/config/bootstrap.php';
$allOffers = offers();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Trouvez l'offre Internet Tunisie Telecom adaptée à vos besoins.">
  <title>TT Smart Choice — Comparateur d'offres Internet</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="brand" href="#accueil" aria-label="TT Smart Choice, accueil">
      <span class="brand-mark">TT</span><span>Smart <strong>Choice</strong></span>
    </a>
    <button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false">☰</button>
    <nav class="nav" aria-label="Navigation principale">
      <a href="#fonctionnement">Comment ça marche</a>
      <a href="#offres">Nos offres</a>
      <a href="#faq">FAQ</a>
      <a href="#contact">Contact</a>
      <a class="btn btn-small" href="#questionnaire">Comparer</a>
    </nav>
  </header>

  <main>
    <section class="hero" id="accueil">
      <div class="hero-content reveal">
        <span class="eyebrow">Le bon débit. Le bon prix. Pour vous.</span>
        <h1>Trouvez l'offre Internet idéale en <em>moins d'une minute</em></h1>
        <p>Répondez à quelques questions simples et découvrez l'offre qui correspond à vos usages, à votre foyer et à votre budget.</p>
        <div class="hero-actions">
          <a class="btn btn-yellow" href="#questionnaire">Commencer la comparaison <span>→</span></a>
          <a class="btn btn-ghost" href="#offres">Découvrir les offres</a>
        </div>
        <div class="hero-trust"><span>✓ Gratuit</span><span>✓ Sans engagement</span><span>✓ Résultat immédiat</span></div>
      </div>
      <div class="hero-visual reveal" aria-hidden="true">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="device laptop"><span class="screen"><i></i><i></i><i></i></span></div>
        <div class="device phone">▥</div><div class="device tv">▶</div>
        <div class="wifi">⌁<span>)))</span></div>
        <span class="floating-card speed"><b>300</b> Méga<br><small>Ultra rapide</small></span>
        <span class="floating-card connected"><b>6</b> appareils<br><small>Connectés</small></span>
      </div>
    </section>

    <section class="section how" id="fonctionnement">
      <div class="section-heading reveal"><span class="kicker">Simple et rapide</span><h2>Comment ça fonctionne ?</h2><p>Trois étapes suffisent pour identifier votre offre idéale.</p></div>
      <div class="steps">
        <article class="step-card reveal"><span class="step-number">01</span><div class="step-icon">✎</div><h3>Répondez</h3><p>Précisez votre budget, votre foyer et vos habitudes numériques.</p></article>
        <article class="step-card reveal"><span class="step-number">02</span><div class="step-icon">✦</div><h3>Nous analysons</h3><p>Notre moteur compare vos besoins avec les caractéristiques des offres.</p></article>
        <article class="step-card reveal"><span class="step-number">03</span><div class="step-icon">✓</div><h3>Choisissez</h3><p>Recevez une recommandation expliquée et deux alternatives pertinentes.</p></article>
      </div>
    </section>

    <section class="section quiz-section" id="questionnaire">
      <div class="section-heading light reveal"><span class="kicker">Votre profil Internet</span><h2>Quelle offre est faite pour vous ?</h2><p>6 questions · environ 45 secondes</p></div>
      <div class="quiz-card reveal">
        <div class="progress-wrap"><div class="progress-meta"><span id="stepLabel">Question 1 sur 6</span><span id="progressPercent">17%</span></div><div class="progress-track"><span id="progressBar"></span></div></div>
        <form id="quizForm">
          <fieldset class="quiz-step active" data-field="budget"><legend>Quel est votre budget mensuel ?</legend><p class="question-help">Choisissez la tranche qui vous convient le mieux.</p><div class="option-grid">
            <label class="option"><input type="radio" name="budget" value="under30"><span><b>Moins de 30 DT</b><small>Le prix avant tout</small></span></label>
            <label class="option"><input type="radio" name="budget" value="30to50"><span><b>30 à 50 DT</b><small>Un bon équilibre</small></span></label>
            <label class="option"><input type="radio" name="budget" value="50to80"><span><b>50 à 80 DT</b><small>Plus de performance</small></span></label>
            <label class="option"><input type="radio" name="budget" value="over80"><span><b>Plus de 80 DT</b><small>Le meilleur débit</small></span></label>
          </div></fieldset>
          <fieldset class="quiz-step" data-field="connection"><legend>Quel type de connexion recherchez-vous ?</legend><p class="question-help">La Fibre dépend de l'éligibilité de votre adresse.</p><div class="option-grid three">
            <label class="option"><input type="radio" name="connection" value="fibre"><span><b>Fibre Optique</b><small>Vitesse maximale</small></span></label>
            <label class="option"><input type="radio" name="connection" value="adsl"><span><b>ADSL</b><small>Large couverture</small></span></label>
            <label class="option"><input type="radio" name="connection" value="any"><span><b>Peu importe</b><small>Selon mes besoins</small></span></label>
          </div></fieldset>
          <fieldset class="quiz-step" data-field="people"><legend>Combien de personnes utilisent Internet ?</legend><div class="option-grid">
            <label class="option"><input type="radio" name="people" value="1"><span><b>1 personne</b></span></label><label class="option"><input type="radio" name="people" value="2-3"><span><b>2 à 3 personnes</b></span></label><label class="option"><input type="radio" name="people" value="4-6"><span><b>4 à 6 personnes</b></span></label><label class="option"><input type="radio" name="people" value="6+"><span><b>Plus de 6</b></span></label>
          </div></fieldset>
          <fieldset class="quiz-step" data-field="uses"><legend>Quels sont vos principaux usages ?</legend><p class="question-help">Plusieurs réponses possibles.</p><div class="option-grid compact">
            <label class="option"><input type="checkbox" name="uses" value="browse"><span><b>Navigation</b></span></label><label class="option"><input type="checkbox" name="uses" value="social"><span><b>Réseaux sociaux</b></span></label><label class="option"><input type="checkbox" name="uses" value="streaming"><span><b>Streaming</b></span></label><label class="option"><input type="checkbox" name="uses" value="gaming"><span><b>Jeux en ligne</b></span></label><label class="option"><input type="checkbox" name="uses" value="remote"><span><b>Télétravail</b></span></label><label class="option"><input type="checkbox" name="uses" value="video"><span><b>Visioconférence</b></span></label><label class="option"><input type="checkbox" name="uses" value="download"><span><b>Téléchargement</b></span></label>
          </div></fieldset>
          <fieldset class="quiz-step" data-field="devices"><legend>Combien d'appareils sont connectés simultanément ?</legend><div class="option-grid three">
            <label class="option"><input type="radio" name="devices" value="1-2"><span><b>1 à 2 appareils</b></span></label><label class="option"><input type="radio" name="devices" value="3-5"><span><b>3 à 5 appareils</b></span></label><label class="option"><input type="radio" name="devices" value="5+"><span><b>Plus de 5</b></span></label>
          </div></fieldset>
          <fieldset class="quiz-step" data-field="priority"><legend>Quelle est votre priorité ?</legend><div class="option-grid">
            <label class="option"><input type="radio" name="priority" value="price"><span><b>Prix le plus bas</b></span></label><label class="option"><input type="radio" name="priority" value="speed"><span><b>Vitesse</b></span></label><label class="option"><input type="radio" name="priority" value="stability"><span><b>Stabilité</b></span></label><label class="option"><input type="radio" name="priority" value="unlimited"><span><b>Données illimitées</b></span></label>
          </div></fieldset>
          <p class="form-error" id="quizError" role="alert"></p>
          <div class="quiz-nav"><button type="button" class="btn btn-back" id="prevBtn" disabled>← Précédent</button><button type="button" class="btn" id="nextBtn">Continuer →</button></div>
        </form>
        <div class="analyzing" id="analyzing" hidden><div class="loader"></div><h3>Analyse de votre profil…</h3><p>Nous comparons les offres selon vos réponses.</p></div>
      </div>
    </section>

    <section class="section results" id="resultats" hidden><div class="section-heading"><span class="kicker">Notre recommandation</span><h2>Voici l'offre qui vous correspond</h2></div><div id="resultContent"></div></section>

    <section class="section offers" id="offres">
      <div class="section-heading reveal"><span class="kicker">Toutes les possibilités</span><h2>Comparez nos offres Internet</h2><p>Des solutions pour chaque foyer et chaque usage.</p></div>
      <div class="offer-grid">
        <?php foreach ($allOffers as $index => $offer): ?>
        <article class="offer-card reveal <?= $index === 2 ? 'featured' : '' ?>">
          <?php if ($index === 2): ?><span class="popular">Le plus populaire</span><?php endif; ?>
          <span class="tech"><?= htmlspecialchars((string) $offer['technologie']) ?></span>
          <h3><?= htmlspecialchars((string) $offer['nom_offre']) ?></h3>
          <div class="speed-value"><b><?= (int) $offer['debit'] ?></b><span>Méga<br><small>jusqu'à</small></span></div>
          <div class="price"><b><?= number_format((float) $offer['prix'], 1, ',', ' ') ?></b><span>DT<br><small>/ mois</small></span></div>
          <ul><?php foreach ($offer['avantages'] as $advantage): ?><li>✓ <?= htmlspecialchars((string) $advantage) ?></li><?php endforeach; ?></ul>
          <button class="btn compare-add" data-offer='<?= htmlspecialchars(json_encode($offer, JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>'>Ajouter au comparateur</button>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="section compare-section" id="comparaison" hidden><div class="section-heading"><span class="kicker">Face à face</span><h2>Votre comparaison</h2></div><div class="table-wrap"><table id="compareTable"></table></div></section>

    <section class="section faq" id="faq"><div class="section-heading reveal"><span class="kicker">Besoin d'aide ?</span><h2>Questions fréquentes</h2></div><div class="faq-list reveal">
      <details><summary>Quelle est la différence entre la Fibre et l'ADSL ? <span>+</span></summary><p>La Fibre transmet les données par signal lumineux et offre un débit nettement supérieur ainsi qu'une meilleure stabilité. L'ADSL utilise le réseau téléphonique en cuivre et reste plus largement disponible.</p></details>
      <details><summary>Puis-je changer d'offre plus tard ? <span>+</span></summary><p>Oui. Le changement dépend de votre contrat, de l'éligibilité de votre ligne et de l'offre choisie. Un conseiller peut vérifier votre situation.</p></details>
      <details><summary>Quels sont les frais d'installation ? <span>+</span></summary><p>Ils varient selon la technologie et les promotions en cours. Le détail est confirmé avant toute souscription.</p></details>
      <details><summary>Combien de temps prend l'activation ? <span>+</span></summary><p>Le délai dépend de la technologie et de la disponibilité dans votre zone. L'activation ADSL est généralement plus rapide qu'une nouvelle installation Fibre.</p></details>
    </div></section>

    <section class="section contact" id="contact"><div class="contact-copy reveal"><span class="kicker">Parlons de vos besoins</span><h2>Une question ?<br>Nous sommes à votre écoute.</h2><p>Laissez-nous vos coordonnées. Un conseiller pourra vous accompagner dans le choix de votre offre.</p><div class="contact-points"><span>☎ 12 98</span><span>◷ Lun–Sam, 8h–20h</span><span>⌖ Tunisie</span></div></div>
      <form class="contact-form reveal" id="contactForm"><label>Nom complet<input name="name" autocomplete="name" required placeholder="Votre nom"></label><div class="form-row"><label>Email<input type="email" name="email" autocomplete="email" required placeholder="nom@exemple.com"></label><label>Téléphone<input type="tel" name="phone" autocomplete="tel" required placeholder="+216 XX XXX XXX"></label></div><label>Message<textarea name="message" required rows="4" placeholder="Comment pouvons-nous vous aider ?"></textarea></label><button class="btn" type="submit">Envoyer ma demande →</button><p id="contactStatus" role="status"></p></form>
    </section>
  </main>

  <aside class="compare-bar" id="compareBar" hidden><span><b id="compareCount">0</b>/3 offres sélectionnées</span><button class="btn btn-yellow" id="showCompare">Comparer maintenant</button></aside>
  <footer><a class="brand" href="#accueil"><span class="brand-mark">TT</span><span>Smart <strong>Choice</strong></span></a><p>Projet pédagogique — Les offres et tarifs présentés sont des données de démonstration.</p><p>© <?= date('Y') ?> TT Smart Choice</p></footer>
</body>
</html>

