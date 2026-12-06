<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'contact';
$title = 'Contact | Claudio Capodifoglia';
$description = 'Over een digitaal project, een cursus voor je team of AI in je organisatie: stuur me een bericht.';

$onderwerpen = ['Een digitaal project', 'Een cursus voor mijn team', 'AI in mijn organisatie', 'Iets anders'];
$form = handle_form([
    'naam'      => ['label' => 'Naam', 'required' => true],
    'bedrijf'   => ['label' => 'Organisatie'],
    'email'     => ['label' => 'E-mailadres', 'required' => true, 'type' => 'email'],
    'telefoon'  => ['label' => 'Telefoon'],
    'onderwerp' => ['label' => 'Onderwerp', 'required' => true, 'options' => $onderwerpen],
    'bericht'   => ['label' => 'Bericht', 'required' => true],
], 'Bericht via de website', $config);
$old = $form['old'];

require __DIR__ . '/includes/header.php';
?>
<section class="container section split" style="padding-top: 72px; gap: 56px">
  <div class="split-side stack" style="gap: 24px">
    <p class="eyebrow">Contact</p>
    <h1 class="page-title">Zin om eens van gedachten te wisselen?</h1>
    <p class="lead">Over een digitaal project, een cursus voor je team of hoe je AI zinvol inzet in je organisatie. Stuur me een bericht, dan neem ik zo snel mogelijk contact op.</p>
    <div class="contact-lines">
      <a href="mailto:<?= e($config['email_to']) ?>"><?= e($config['email_to']) ?></a>
      <a href="<?= e($config['linkedin']) ?>">LinkedIn</a>
      <p class="small">Regio Antwerpen</p>
    </div>
  </div>
  <form class="form split-main" method="post" action="contact.php" novalidate style="align-self: flex-start">
    <?php render_notice($form, 'Bedankt voor je bericht. Zo snel mogelijk neem ik contact met je op.'); ?>
    <?php form_guard(); ?>
    <div class="field"><label for="naam">Naam</label><input id="naam" name="naam" type="text" autocomplete="name" required value="<?= e($old['naam'] ?? '') ?>"></div>
    <div class="field"><label for="bedrijf">Organisatie</label><input id="bedrijf" name="bedrijf" type="text" autocomplete="organization" value="<?= e($old['bedrijf'] ?? '') ?>"></div>
    <div class="field"><label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email'] ?? '') ?>"></div>
    <div class="field"><label for="telefoon">Telefoon (optioneel)</label><input id="telefoon" name="telefoon" type="tel" autocomplete="tel" value="<?= e($old['telefoon'] ?? '') ?>"></div>
    <div class="field field-full"><label for="onderwerp">Waarover gaat het?</label>
      <select id="onderwerp" name="onderwerp">
        <?php foreach ($onderwerpen as $o): ?>
          <option<?= ($old['onderwerp'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field field-full"><label for="bericht">Je bericht</label><textarea id="bericht" name="bericht" rows="5" required><?= e($old['bericht'] ?? '') ?></textarea></div>
    <button class="btn btn-primary" type="submit">Verstuur je bericht</button>
  </form>
</section>
<?php $showCta = false; require __DIR__ . '/includes/footer.php'; ?>
