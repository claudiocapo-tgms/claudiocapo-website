<?php
// De cursussen worden alleen in het Nederlands aangeboden (wrapper zet $lang = 'nl').
require __DIR__ . '/../bootstrap.php';
$page = 'courses';
$title = tp('courses.title');
$description = tp('courses.description');

$options = ta('courses.options');
$form = handle_form([
    'naam'     => ['label' => tp('courses.fields.name'), 'required' => true],
    'bedrijf'  => ['label' => tp('courses.fields.org'), 'required' => true],
    'email'    => ['label' => tp('courses.fields.email'), 'required' => true, 'type' => 'email'],
    'aantal'   => ['label' => tp('courses.fields.count')],
    'cursus'   => ['label' => tp('courses.fields.course'), 'required' => true, 'options' => $options],
    'vraag'    => ['label' => tp('courses.fields.goal')],
], tp('courses.subject'), $config);
$old = $form['old'];

require __DIR__ . '/../header.php';
?>
<section class="container section stack" style="padding-top: 72px; padding-bottom: 80px; gap: 24px">
  <p class="eyebrow"><?= t('courses.eyebrow') ?></p>
  <h1 class="page-title"><?= t('courses.h1') ?></h1>
  <p class="lead" style="max-width: 720px"><?= t('courses.lead') ?></p>
</section>

<section class="band">
  <div class="container section stack" style="gap: 32px">
    <h2 class="section-title"><?= t('courses.offer') ?></h2>
    <article class="card card-lg card-on-card course">
      <div class="course-body">
      <div class="course-main">
        <span class="badge"><?= t('courses.badge') ?></span>
        <h3 style="font-size: 32px"><?= t('courses.course_title') ?></h3>
        <p class="body"><?= t('courses.course_body') ?></p>
        <p class="small"><strong style="color: var(--ink)"><?= t('courses.format_label') ?></strong> <?= t('courses.format') ?></p>
        <p class="small"><strong style="color: var(--ink)"><?= t('courses.price_label') ?></strong> <?= t('courses.price') ?></p>
      </div>
      <div class="course-side">
        <p class="eyebrow"><?= t('courses.learn_title') ?></p>
        <ul>
          <?php foreach (ta('courses.learn') as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
        </ul>
      </div>
      </div>
      <img class="course-art" src="/assets/img/cursus-claude-design.png" alt="" width="548" height="740" loading="lazy">
    </article>
    <article class="card card-lg card-on-card course">
      <div class="course-body">
      <div class="course-main">
        <span class="badge"><?= t('courses.badge') ?></span>
        <h3 style="font-size: 32px"><?= t('courses.skills.title') ?></h3>
        <p class="body"><?= t('courses.skills.body') ?></p>
        <p class="small"><strong style="color: var(--ink)"><?= t('courses.format_label') ?></strong> <?= t('courses.skills.format') ?></p>
        <p class="small"><strong style="color: var(--ink)"><?= t('courses.skills.needs_label') ?></strong> <?= t('courses.skills.needs') ?></p>
        <p class="small"><strong style="color: var(--ink)"><?= t('courses.price_label') ?></strong> <?= t('courses.price') ?></p>
      </div>
      <div class="course-side">
        <p class="eyebrow"><?= t('courses.learn_title') ?></p>
        <ul>
          <?php foreach (ta('courses.skills.learn') as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
        </ul>
      </div>
      </div>
      <img class="course-art" src="/assets/img/cursus-skills.png" alt="" width="548" height="740" loading="lazy">
    </article>
    <!-- Volgende cursus: kopieer het article-blok hierboven en zet de badge op "In voorbereiding" (class="badge badge-muted"). -->
  </div>
</section>

<section class="container section split" id="aanvraag">
  <div class="split-side stack">
    <h2 class="section-title"><?= t('courses.request_title') ?></h2>
    <p class="lead"><?= t('courses.request_lead') ?></p>
  </div>
  <form class="form split-main" method="post" action="<?= e(route('courses', $lang)) ?>#aanvraag" novalidate>
    <?php render_notice($form, tp('courses.ok')); ?>
    <?php form_guard(); ?>
    <div class="field"><label for="naam"><?= t('courses.fields.name') ?></label><input id="naam" name="naam" type="text" autocomplete="name" required value="<?= e($old['naam'] ?? '') ?>"></div>
    <div class="field"><label for="bedrijf"><?= t('courses.fields.org') ?></label><input id="bedrijf" name="bedrijf" type="text" autocomplete="organization" required value="<?= e($old['bedrijf'] ?? '') ?>"></div>
    <div class="field"><label for="email"><?= t('courses.fields.email') ?></label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email'] ?? '') ?>"></div>
    <div class="field"><label for="aantal"><?= t('courses.fields.count') ?></label><input id="aantal" name="aantal" type="number" min="1" value="<?= e($old['aantal'] ?? '') ?>"></div>
    <div class="field field-full"><label for="cursus"><?= t('courses.fields.course') ?></label>
      <select id="cursus" name="cursus">
        <?php foreach ($options as $c): ?>
          <option<?= ($old['cursus'] ?? '') === $c ? ' selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field field-full"><label for="vraag"><?= t('courses.fields.goal_label') ?></label><textarea id="vraag" name="vraag" rows="4"><?= e($old['vraag'] ?? '') ?></textarea></div>
    <button class="btn btn-primary" type="submit"><?= t('courses.button') ?></button>
  </form>
</section>
<?php $showCta = false; require __DIR__ . '/../footer.php'; ?>
