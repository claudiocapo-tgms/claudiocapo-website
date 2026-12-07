<?php
require __DIR__ . '/../bootstrap.php';
$page = 'contact';
$title = tp('contact.title');
$description = tp('contact.description');

$topics = ta('contact.topics');
$form = handle_form([
    'naam'      => ['label' => tp('contact.fields.name'), 'required' => true],
    'bedrijf'   => ['label' => tp('contact.fields.org')],
    'email'     => ['label' => tp('contact.fields.email'), 'required' => true, 'type' => 'email'],
    'telefoon'  => ['label' => tp('contact.fields.phone')],
    'onderwerp' => ['label' => tp('contact.fields.topic'), 'required' => true, 'options' => $topics],
    'bericht'   => ['label' => tp('contact.fields.message'), 'required' => true],
], tp('contact.subject'), $config);
$old = $form['old'];

require __DIR__ . '/../header.php';
?>
<section class="container section split" style="padding-top: 72px; gap: 56px">
  <div class="split-side stack" style="gap: 24px">
    <p class="eyebrow"><?= t('contact.eyebrow') ?></p>
    <h1 class="page-title"><?= t('contact.h1') ?></h1>
    <p class="lead"><?= t('contact.lead') ?></p>
    <div class="contact-lines">
      <a href="mailto:<?= e($config['email_to']) ?>"><?= e($config['email_to']) ?></a>
      <a href="tel:<?= e($config['company']['phone']) ?>"><?= e($config['company']['phone_display']) ?></a>
      <a href="<?= e($config['linkedin']) ?>">LinkedIn</a>
      <p class="small"><?= t('contact.region') ?></p>
    </div>
  </div>
  <form class="form split-main" method="post" action="<?= e(route('contact', $lang)) ?>" novalidate style="align-self: flex-start">
    <?php render_notice($form, tp('contact.ok')); ?>
    <?php form_guard(); ?>
    <div class="field"><label for="naam"><?= t('contact.fields.name') ?></label><input id="naam" name="naam" type="text" autocomplete="name" required value="<?= e($old['naam'] ?? '') ?>"></div>
    <div class="field"><label for="bedrijf"><?= t('contact.fields.org') ?></label><input id="bedrijf" name="bedrijf" type="text" autocomplete="organization" value="<?= e($old['bedrijf'] ?? '') ?>"></div>
    <div class="field"><label for="email"><?= t('contact.fields.email') ?></label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email'] ?? '') ?>"></div>
    <div class="field"><label for="telefoon"><?= t('contact.fields.phone_optional') ?></label><input id="telefoon" name="telefoon" type="tel" autocomplete="tel" value="<?= e($old['telefoon'] ?? '') ?>"></div>
    <div class="field field-full"><label for="onderwerp"><?= t('contact.fields.topic_label') ?></label>
      <select id="onderwerp" name="onderwerp">
        <?php foreach ($topics as $o): ?>
          <option<?= ($old['onderwerp'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field field-full"><label for="bericht"><?= t('contact.fields.message_label') ?></label><textarea id="bericht" name="bericht" rows="5" required><?= e($old['bericht'] ?? '') ?></textarea></div>
    <button class="btn btn-primary" type="submit"><?= t('contact.button') ?></button>
  </form>
</section>
<?php $showCta = false; require __DIR__ . '/../footer.php'; ?>
