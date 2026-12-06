<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'home';
$title = 'Claudio Capodifoglia | Digital Delivery & Transformation Lead';
$description = 'Op het kruispunt van business, technologie en mensen. 15+ jaar digital delivery: complexe ideeën omzetten in gestructureerde, werkbare oplossingen.';
require __DIR__ . '/includes/header.php';
?>
<div class="hero-wrap">
  <div class="hero-bg" aria-hidden="true"><span class="blob blob-sun"></span><span class="blob blob-coral"></span><span class="blob blob-accent"></span></div>
  <section class="container hero" id="top">
    <div class="hero-text">
      <p class="eyebrow reveal" style="--d: .05s">Digital delivery &amp; transformatie</p>
      <h1 class="hero-title reveal" style="--d: .15s">Op het <span class="grad-text">kruispunt</span> van business, technologie en mensen.</h1>
      <p class="lead reveal" style="--d: .3s">15+ jaar ervaring in digital delivery. Complexe ideeën zet ik om in gestructureerde, werkbare oplossingen, en ik zorg dat teams met vertrouwen vooruit kunnen.</p>
      <div class="buttons reveal" style="--d: .45s">
        <a class="btn btn-dark" href="#aanpak">Bekijk mijn aanpak</a>
        <a class="btn btn-outline" href="contact.php">Neem contact op</a>
      </div>
    </div>
    <div class="portrait-wrap reveal" style="--d: .35s">
      <svg class="portrait-ring" viewBox="0 0 100 100" aria-hidden="true">
        <defs><path id="ring-path" d="M 50,50 m -44,0 a 44,44 0 1,1 88,0 a 44,44 0 1,1 -88,0"/></defs>
        <text><textPath href="#ring-path" textLength="270" lengthAdjust="spacing">Digital delivery • Transformatie • Business • Technologie • Mensen • </textPath></text>
      </svg>
      <img class="portrait-round" src="assets/img/claudio.jpg" alt="Portret van Claudio Capodifoglia" width="240" height="240">
    </div>
  </section>
</div>

<section class="band" id="aanpak">
  <div class="container section stack-lg">
    <h2 class="section-title">Waar ik het verschil maak</h2>
    <div class="grid grid-2">
      <article class="card card-lg card-on-card">
        <p class="eyebrow">Kleinere organisaties</p>
        <h3>Iemand die het project trekt</h3>
        <p class="body">In een KMO is er vaak niemand die digitale projecten van begin tot einde trekt. Structuur is wat ik breng: scope, planning en budget helder, partners en leveranciers aangestuurd, beslissingen genomen. De technische kant ken ik goed genoeg om voorstellen van developers en leveranciers te challengen, en de marketingkant om te bewaken dat het resultaat ook iets oplevert.</p>
      </article>
      <article class="card card-lg card-on-card">
        <p class="eyebrow">Grotere organisaties</p>
        <h3>Overzicht tussen business en IT</h3>
        <p class="body">In grotere organisaties zit de complexiteit in de mensen tussen business, IT, UX en externe partners. Platformen en trajecten zoals een Drupal-contentplatform, marketing automation-flows en customer journeys over kanalen heen: die leidde ik. Agile, Scrum en Prince2 zijn mijn gereedschap, en ik kies de methode die bij het project past.</p>
      </article>
    </div>
    <div class="clients">
      <p class="label">Projecten via agencies, onder meer voor</p>
      <ul class="client-list">
        <li>Daikin</li><li>Bridgestone</li><li>Atlas Copco</li><li>TotalEnergies</li><li>Etex</li><li>Telenet</li><li>Securitas</li>
      </ul>
    </div>
  </div>
</section>

<section class="container section split" id="ai">
  <div class="split-main">
    <p class="eyebrow">Het AI-verhaal</p>
    <h2 class="section-title">AI vervangt geen projectleider. Het maakt er wel een betere van.</h2>
    <p class="body">AI gebruik ik dagelijks om offertes op te bouwen, briefings en scope te challengen en sneller tot een eerste versie te komen. Daarnaast bouwen we proofs of concept met Claude Code. Wat ik daarbij geleerd heb, geef ik door in een eigen cursus.</p>
  </div>
  <div class="split-side course-teaser">
    <p class="eyebrow">Cursussen voor teams</p>
    <h3>AI praktisch inzetten, in je eigen organisatie</h3>
    <p class="body" style="color: var(--ink)">Hands-on sessies op maat van je team, te beginnen met Claude Design voor beginners.</p>
    <a class="btn btn-dark" href="cursussen.php">Bekijk het aanbod</a>
  </div>
</section>

<section class="band-navy" id="verwachten">
  <div class="container section stack-lg">
    <h2 class="section-title">Wat je van mij kan verwachten</h2>
    <div class="grid grid-4">
      <?php
      $beloftes = [
          ['Structuur, ook onder druk', 'Duidelijke prioriteiten en afspraken, ook als de deadline nadert.'],
          ['Directe communicatie', 'Is iets niet haalbaar, dan hoor je dat vroeg, met opties erbij.'],
          ['Brug tussen business en techniek', 'Zodat beide kanten elkaar begrijpen.'],
          ['Eigenaarschap', 'Verantwoordelijkheid nemen voor het resultaat, niet alleen voor de opvolging.'],
      ];
      foreach ($beloftes as $i => [$kop, $tekst]): ?>
        <div class="card card-navy">
          <p class="num"><?= sprintf('%02d', $i + 1) ?></p>
          <h3><?= e($kop) ?></h3>
          <p><?= e($tekst) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="container section">
  <div class="card card-lg cta-row">
    <div>
      <h2>Wie ik ben, buiten de projectplanning</h2>
      <p class="body">Mijn verhaal, de projecten die me vormden, en wat ik doe naast mijn werk.</p>
    </div>
    <a class="btn btn-outline" href="over-mij.php">Lees meer over mij</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
