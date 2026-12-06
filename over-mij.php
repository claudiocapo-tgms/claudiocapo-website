<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'over-mij';
$title = 'Over mij | Claudio Capodifoglia';
$description = 'Een regisseur die structuur brengt in complexiteit. Ervaring met Bridgestone, Daikin, TotalEnergies, Atlas Copco en Etex, met teams over heel Europa.';
require __DIR__ . '/includes/header.php';

$projecten = [
    ['Telenet', 'Drupal-contentplatform', 'Bouw van een contentplatform en mee vormgeven aan de eerste versie van Streams.'],
    ['Daikin', 'Marketing automation in Salesforce', 'Veel flows in Pardot, bijgestuurd op open- en kliktracking, A/B-tests en herschreven copy.'],
    ['Atlas Copco', 'Customer journeys', 'Klantreizen over kanalen heen in kaart gebracht en vertaald naar concrete requirements.'],
    ['Bridgestone', 'Transformation platforms', 'Digitale platformen voor de transformatie van het merk, afgestemd tussen business, IT en marketing.'],
];
$referenties = [
    ['Podcast', 'The System', 'Voor wie een onafhankelijk elektronisch label runt. Eén probleem, één framework, één aflevering.', $config['spotify'], 'Luister op Spotify'],
    ['Playbook', 'The Independent Label Playbook', 'Tien frameworks uit de podcast op papier, met vijf werkbladen en een releasekalender van 57 dagen die zichzelf dateert.', $config['playbook'], 'Bekijk op Gumroad'],
    ['Ebook', 'Wild Liqueurs', 'Twaalf recepten over vier seizoenen, van vlierbes tot tamme kastanje, gemaakt met wat je buiten vindt.', $config['wild_liqueurs'], 'Bekijk op Gumroad'],
];
?>
<section class="container hero">
  <img class="portrait-tall" src="assets/img/claudio.jpg" alt="Portret van Claudio Capodifoglia" width="360" height="450">
  <div class="hero-text">
    <p class="eyebrow">Over mij</p>
    <h1 class="page-title">Een regisseur tussen business, techniek en creatie.</h1>
    <p class="lead">Hallo, ik ben Claudio. Al meer dan 15 jaar leid ik digitale projecten, van websites en contentplatformen tot marketing automation en customer journeys.</p>
  </div>
</section>

<section class="band">
  <div class="container section split">
    <h2 class="section-title split-side" style="flex-basis: 280px">Mijn verhaal</h2>
    <div class="split-main body" style="font-size: 18px; line-height: 1.7">
      <p>Bij digitale en creatieve agencies leerde ik projecten trekken voor merken als Bridgestone, Daikin, TotalEnergies, Atlas Copco, Etex, Telenet en Securitas. Dat betekende telkens hetzelfde: begrijpen wat de business wil, vertalen naar wat technisch kan, en zorgen dat iedereen dezelfde kant op kijkt.</p>
      <p>Mijn sterkte zit niet in het luidst zijn aan tafel. De touwtjes houd ik in handen, het team krijgt ruimte, en waar het moet luister ik en stuur ik bij. Duidelijkheid vind ik belangrijk: heldere scope, heldere afspraken, en vroeg benoemen wat niet haalbaar is.</p>
      <p>De volgende stap die ik wil zetten, is meer eigenaarschap: dichter bij de uitvoering en verdere ontwikkeling van digitale projecten, en mensen helpen groeien in hun rol.</p>
    </div>
  </div>
</section>

<section class="container section stack-lg">
  <h2 class="section-title">Projecten die me vormden</h2>
  <p class="body" style="max-width: 720px">Alle projecten hieronder deed ik via agencies, voor hun klanten.</p>
  <div class="grid grid-4">
    <?php foreach ($projecten as [$klant, $kop, $tekst]): ?>
      <article class="card">
        <p class="eyebrow"><?= e($klant) ?></p>
        <h3><?= e($kop) ?></h3>
        <p class="body" style="font-size: 16px"><?= e($tekst) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="more-link"><a href="<?= e($config['linkedin']) ?>" target="_blank" rel="noopener">&hellip; en meer op LinkedIn <span aria-hidden="true">&rarr;</span></a></p>
</section>

<section class="band-navy">
  <div class="container section stack-lg">
    <div class="stack" style="max-width: 760px">
      <p class="eyebrow">Naast mijn werk</p>
      <h2 class="section-title">Muziek, community en zelf bouwen</h2>
      <p style="font-size: 18px; line-height: 1.7; color: var(--navy-text)">Sinds mijn 18 organiseer ik events. Vandaag run ik drie platenlabels en het online muziekmagazine <a class="text-link" href="https://www.tanzgemeinschaft.com" target="_blank" rel="noopener">Tanzgemeinschaft</a>, waarvoor ik ook zelf tools en WordPress-plugins bouw. Het houdt me scherp in wat ik ook in mijn werk doe: publiek opbouwen, content plannen en internationaal samenwerken. Daarnaast kook en pluk ik graag met de seizoenen mee, en schrijf ik op wat werkt.</p>
      <p style="font-size: 18px; line-height: 1.7; color: var(--navy-text)">Benieuwd naar de muziek? Luister naar de playlists:
        <?php $links = []; foreach ($config['playlists'] as $naam => $url) { $links[] = '<a class="text-link" href="' . e($url) . '" target="_blank" rel="noopener">' . e($naam) . '</a>'; } echo implode(' &middot; ', $links); ?>.</p>
    </div>
    <div class="grid grid-3">
      <?php foreach ($referenties as [$soort, $naam, $tekst, $url, $actie]): ?>
        <a class="card card-navy card-link" href="<?= e($url) ?>" target="_blank" rel="noopener">
          <p class="eyebrow"><?= e($soort) ?></p>
          <h3><?= e($naam) ?></h3>
          <p><?= e($tekst) ?></p>
          <span class="more"><?= e($actie) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
