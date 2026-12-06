<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'cursussen';
$title = 'Cursussen voor teams | Claudio Capodifoglia';
$description = 'Hands-on cursussen om AI praktisch in te zetten, op maat van je team. Bij jullie op locatie of online.';

$cursussen = ['Claude Design voor beginners', 'Iets op maat, ik licht het toe'];
$form = handle_form([
    'naam'     => ['label' => 'Naam', 'required' => true],
    'bedrijf'  => ['label' => 'Organisatie', 'required' => true],
    'email'    => ['label' => 'E-mailadres', 'required' => true, 'type' => 'email'],
    'aantal'   => ['label' => 'Aantal deelnemers'],
    'cursus'   => ['label' => 'Cursus', 'required' => true, 'options' => $cursussen],
    'vraag'    => ['label' => 'Wat willen jullie bereiken'],
], 'Cursusaanvraag', $config);
$old = $form['old'];

require __DIR__ . '/includes/header.php';
?>
<section class="container section stack" style="padding-top: 72px; padding-bottom: 80px; gap: 24px">
  <p class="eyebrow">Cursussen voor teams</p>
  <h1 class="page-title">AI praktisch leren inzetten, op maat van je team.</h1>
  <p class="lead" style="max-width: 720px">Geen theorie over wat AI ooit zal kunnen, wel concrete vaardigheden die je team de dag erna gebruikt. Elke cursus wordt afgestemd op jullie organisatie, gaat door bij jullie op locatie of online, en gebruikt voorbeelden uit jullie eigen werk.</p>
</section>

<section class="band">
  <div class="container section stack" style="gap: 32px">
    <h2 class="section-title">Het aanbod</h2>
    <article class="card card-lg card-on-card course">
      <div class="course-body">
      <div class="course-main">
        <span class="badge">Beschikbaar</span>
        <h3 style="font-size: 32px">Claude Design voor beginners</h3>
        <p class="body">Voor marketing-, communicatie- en projectteams die zelf sneller visuals willen maken: affiches, social posts en eenvoudige ontwerpen, zonder telkens te wachten op een designer.</p>
        <p class="small"><strong style="color: var(--ink)">Formaat:</strong> 3 uur · max. 10 deelnemers · bij jullie of online</p>
        <p class="small"><strong style="color: var(--ink)">Prijs:</strong> op aanvraag</p>
      </div>
      <div class="course-side">
        <p class="eyebrow">Wat je leert</p>
        <ul>
          <li>Je eerste ontwerp in tien minuten</li>
          <li>Een goede prompt schrijven met de CRAFTER-methode</li>
          <li>Een mini brand guide: logo, kleuren en lettertypes</li>
          <li>Bijsturen als een art director</li>
          <li>Eigen project: van affiche naar social post</li>
          <li>Delen en nalezen met je team</li>
        </ul>
      </div>
      </div>
      <img class="course-art" src="assets/img/cursus-claude-design.png" alt="" width="548" height="740" loading="lazy">
    </article>
    <!-- Volgende cursus: kopieer het article-blok hierboven en zet de badge op "In voorbereiding" (class="badge badge-muted"). -->
  </div>
</section>

<section class="container section split" id="aanvraag">
  <div class="split-side stack">
    <h2 class="section-title">Een cursus aanvragen</h2>
    <p class="lead">Vertel kort wie je team is en wat jullie willen bereiken. Zo snel mogelijk neem ik contact op om de inhoud, timing en prijs af te stemmen.</p>
  </div>
  <form class="form split-main" method="post" action="cursussen.php#aanvraag" novalidate>
    <?php render_notice($form, 'Bedankt voor je aanvraag. Zo snel mogelijk neem ik contact met je op.'); ?>
    <?php form_guard(); ?>
    <div class="field"><label for="naam">Naam</label><input id="naam" name="naam" type="text" autocomplete="name" required value="<?= e($old['naam'] ?? '') ?>"></div>
    <div class="field"><label for="bedrijf">Organisatie</label><input id="bedrijf" name="bedrijf" type="text" autocomplete="organization" required value="<?= e($old['bedrijf'] ?? '') ?>"></div>
    <div class="field"><label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email'] ?? '') ?>"></div>
    <div class="field"><label for="aantal">Aantal deelnemers</label><input id="aantal" name="aantal" type="number" min="1" value="<?= e($old['aantal'] ?? '') ?>"></div>
    <div class="field field-full"><label for="cursus">Cursus</label>
      <select id="cursus" name="cursus">
        <?php foreach ($cursussen as $c): ?>
          <option<?= ($old['cursus'] ?? '') === $c ? ' selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field field-full"><label for="vraag">Wat willen jullie bereiken?</label><textarea id="vraag" name="vraag" rows="4"><?= e($old['vraag'] ?? '') ?></textarea></div>
    <button class="btn btn-primary" type="submit">Vraag een cursus aan</button>
  </form>
</section>
<?php $showCta = false; require __DIR__ . '/includes/footer.php'; ?>
