<?php
/**
 * Traduction de la politique de confidentialité (modèle). La version anglaise fait foi.
 * @var callable $h @var callable $url @var array $site @var string $app
 */
require N2F_ROOT . '/src/pages/_shared/privacy_vars.php';
?>
<h1>Politique de confidentialité</h1>
<?php if ($isTemplate): ?>
  <p class="pg-warn"><b>Modèle.</b> L'exploitant de ce site n'a pas encore saisi ses coordonnées (config.php → <code>site</code>). D'ici là, cette politique est incomplète.</p>
<?php endif ?>
<p class="pg-lead">Cette politique explique quelles données personnelles <?= $op ?> traite lorsque vous utilisez <?= $h($app) ?> sur ce site, pourquoi, pendant combien de temps, et quels sont vos droits.</p>
<p class="pg-small">Dernière mise à jour : <?= $h(date('d/m/Y', $updated)) ?>. Cette traduction est fournie pour vous faciliter la lecture ; en cas de divergence, seule la <?= $enLink('privacy', 'version anglaise') ?> fait foi.</p>

<h2>1. Responsable du traitement</h2>
<p><?= $op ?>, <?= $h($site['address'] ?? '') ?> est responsable du traitement de vos données personnelles. Questions sur la protection des données : <?= $mail ?>.</p>

<h2>2. Ce que nous traitons, et pourquoi</h2>
<table class="pg-table">
  <thead><tr><th>Données</th><th>Finalité</th><th>Base légale</th><th>Durée de conservation</th></tr></thead>
  <tbody>
    <tr><td><b>Identifiants de connexion au serveur</b> : serveur, port, nom d'utilisateur, mot de passe ou clé, clés Amazon S3</td>
      <td>Se connecter au serveur de votre choix, tant que vous êtes connecté</td><td>Exécution du service que vous demandez (RGPD art. 6, par. 1, let. b)</td>
      <td>Uniquement pendant votre connexion, chiffrés ; supprimés à la déconnexion ou après <?= $idle ?> minutes d'inactivité. <b>Jamais écrits en clair sur le disque ni dans une base de données.</b></td></tr>
    <tr><td><b>Progression des tâches de copie, de déplacement et de suppression, et des envois inachevés</b> : serveur, nom d'utilisateur, noms de dossiers et de fichiers, tailles, progression (aucun mot de passe)</td>
      <td>Reprendre un transfert après une interruption (connexion perdue, navigateur fermé)</td><td>Exécution du service que vous demandez (RGPD art. <bdi dir="ltr" class="pg-nw">6(1)(b)</bdi>)</td>
      <td>7 jours après la dernière activité, puis supprimée automatiquement</td></tr>
    <tr><td><b>Journal des actions</b> : adresse IP, navigateur (user agent), date et heure, serveur, nom d'utilisateur, noms de dossiers et de fichiers, action, volume de données, résultat</td>
      <td>Protéger les propriétaires de serveurs contre les abus (mots de passe volés, défiguration de sites), examiner les signalements d'abus, prévenir les attaques contre ce site</td>
      <td>Intérêt légitime à la sécurité (RGPD art. 6, par. 1, let. f)</td><td><?= $logDays ?> jours, puis suppression automatique</td></tr>
    <tr><td><b>Consommation par adresse IP</b> : date, adresse IP, nombre de requêtes et de connexions, volume de données, temps serveur utilisé</td>
      <td>Appliquer les limites quotidiennes qui gardent le service disponible pour tous</td><td>Intérêt légitime (art. 6, par. 1, let. f)</td>
      <td><?= $days['usage_ip'] ?> jours, puis suppression. Les totaux par serveur (sans adresses IP) sont conservés <?= $days['usage_server'] ?> jours à des fins statistiques</td></tr>
    <tr><td><b>Événements de sécurité</b> : adresse IP, serveur, nom d'utilisateur, ce qui s'est passé (limite atteinte, blocage, échec de connexion de l'administrateur …)</td>
      <td>Détecter et stopper les attaques et les abus</td><td>Intérêt légitime (art. 6, par. 1, let. f)</td><td><?= $days['security'] ?> jours</td></tr>
    <tr><td><b>Liste de blocage</b> : adresses IP et serveurs bloqués après un abus, avec le motif</td>
      <td>Empêcher de nouveaux abus</td><td>Intérêt légitime (art. 6, par. 1, let. f)</td><td>Jusqu'à la fin du blocage, puis <?= $days['blocks'] ?> jours</td></tr>
    <tr><td><b>Rapports d'erreurs</b> : messages d'erreur techniques du logiciel, type de navigateur et adresse IP de la dernière occurrence</td>
      <td>Trouver et corriger les bogues</td><td>Intérêt légitime (art. 6, par. 1, let. f)</td><td><?= $days['errors'] ?> jours après la dernière occurrence de l'erreur ; l'adresse IP est effacée après 30 jours</td></tr>
    <tr><td><b>Fichiers que vous partagez par lien</b>, avec les réglages du lien, votre adresse IP (contre les abus), le nombre de téléchargements et les adresses IP des personnes qui téléchargent (dans le journal des actions)</td>
      <td>Mettre les fichiers à disposition des personnes à qui vous envoyez le lien</td><td>Exécution du service (art. 6, par. 1, let. b)</td>
      <td>Jusqu'à l'expiration du lien (au plus <?= $shareDays ?> jours) ou jusqu'à ce que vous le supprimiez ; puis suppression immédiate</td></tr>
    <tr><td><b>Signalements d'abus et demandes relatives à la protection des données</b> que vous nous envoyez : nom, adresse e-mail, contenu de votre message, adresse IP</td>
      <td>Traiter votre signalement ou votre demande</td><td>Obligation légale (art. 6, par. 1, let. c) et intérêt légitime (art. 6, par. 1, let. f)</td>
      <td>Aussi longtemps que nécessaire pour le traitement, au plus 3 ans</td></tr>
    <tr><td><b>Journaux du serveur web</b> de notre hébergeur : adresse IP, page, date et heure</td><td>Exploiter et sécuriser le site</td>
      <td>Intérêt légitime (art. 6, par. 1, let. f)</td><td>Selon les réglages de l'hébergeur</td></tr>
  </tbody>
</table>
<p>Nous ne consultons pas le contenu de vos fichiers, sauf si vous les partagez par lien et que quelqu'un signale ce lien comme abusif. Nous ne vendons pas de données personnelles et ne les utilisons pas à des fins publicitaires.</p>

<h2>3. Cookies</h2>
<table class="pg-table">
  <thead><tr><th>Cookie</th><th>Utilité</th><th>Catégorie</th><th>Durée de conservation</th></tr></thead>
  <tbody>
    <tr><td class="mono">N2FSESSID</td><td>Vous garde connecté</td><td>Nécessaires</td><td>Jusqu'à la fermeture du navigateur</td></tr>
    <tr><td class="mono">n2f_consent</td><td>Mémorise votre choix concernant les cookies</td><td>Nécessaires</td><td>1 an</td></tr>
    <tr><td class="mono">n2f_dl_*</td><td>Indique quand un téléchargement a commencé</td><td>Nécessaires</td><td>2 minutes</td></tr>
    <tr><td class="mono">n2f_sp_*</td><td>Mémorise que vous avez saisi le mot de passe d'un lien de partage</td><td>Nécessaires</td><td>Jusqu'à l'expiration du lien</td></tr>
    <tr><td class="mono">n2f_lang</td><td>Votre langue</td><td>Préférences (sinon jusqu'à la fermeture du navigateur)</td><td>1 an</td></tr>
    <tr><td class="mono">n2f_saved</td><td>Serveurs mémorisés, y compris le mot de passe et le dernier dossier ouvert, chiffrés avec notre clé et illisibles pour les scripts</td><td>Préférences</td><td><?= $remDays ?> jours</td></tr>
  </tbody>
</table>
<p><?= $h($app) ?> ne dépose <b>aucun cookie statistique ni publicitaire</b>. Vous pouvez modifier votre choix à tout moment avec <i>Paramètres des cookies</i> en bas de la page de connexion ; retirer « Préférences » supprime immédiatement les serveurs mémorisés.</p>

<h2>4. Destinataires des données</h2>
<ul>
  <li><b>Les serveurs auxquels vous vous connectez</b> reçoivent vos identifiants et vos actions, comme avec n'importe quel programme FTP ou SSH. Leurs propriétaires ont leur propre politique de confidentialité.</li>
  <li><b>Notre hébergeur</b> stocke les données pour notre compte, dans le cadre d'un contrat de sous-traitance.</li>
  <li><b>Les personnes à qui vous envoyez un lien de partage</b> peuvent télécharger les fichiers partagés.</li>
  <li><b>Propriétaires de serveurs et autorités</b> : si votre compte est utilisé de manière abusive, nous pouvons transmettre les entrées de journal concernées au propriétaire du serveur touché ou à la police, lorsque la loi le permet ou l'exige.</li>
</ul>
<p>Pays où les données sont stockées : <?= $jurisdiction ?>. Lorsque des données sont transférées dans d'autres pays, cela se fait uniquement avec des garanties appropriées (p. ex. les clauses contractuelles types de l'UE).</p>

<h2>5. Sécurité</h2>
<p>Toutes les connexions à ce site utilisent HTTPS. Les identifiants sont chiffrés dans la session (XSalsa20-Poly1305 ou AES-256-GCM). Les liens de partage contiennent 192 bits aléatoires, ne sont stockés que sous forme d'empreinte (hash) et peuvent être protégés par un mot de passe. L'accès aux journaux est réservé aux administrateurs.</p>

<h2>6. Vos droits</h2>
<p>Vous pouvez demander l'accès à vos données, une copie dans un format lisible par machine, leur rectification, leur effacement, la limitation du traitement, et vous opposer à un traitement fondé sur l'intérêt légitime.
  Utilisez le <a href="<?= $h($url('gdpr')) ?>">formulaire de demande relative à la protection des données</a> ou écrivez à <?= $mail ?>. Nous répondons dans les 30 jours.
  Notez que le journal des actions est organisé par adresse IP, serveur et nom d'utilisateur : indiquez-nous ceux que vous avez utilisés pour que nous puissions retrouver vos entrées.</p>
<p>Vous avez aussi le droit de déposer une plainte auprès d'une autorité de contrôle : en Suisse, <?= $h($site['authority'] ?? 'le PFPDT') ?>, ou dans l'UE, l'autorité de votre pays.</p>

<h2>7. Modifications</h2>
<p>Nous mettons cette politique à jour lorsque le service change. La date en haut de page indique la version en vigueur.</p>
