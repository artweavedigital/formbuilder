<?php
$pageId = $this->getUrl(0);
$cfg = (array) $this->getData(['module', $pageId, 'config']);
?>
<style>
.fbConfWrap{max-width:980px;margin:0 auto}
.fbConfCard{background:rgba(255,255,255,.86);border:1px solid rgba(0,0,0,.08);border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);padding:16px 18px;margin:14px 0}
.fbConfGrid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fbConfGrid .span2{grid-column:1 / -1}
.fbConfLabel{font-weight:800;margin-bottom:6px}
.fbConfHint{opacity:.75;font-size:.9rem;line-height:1.35;margin-top:6px}
.fbBtnRow{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-start;margin:10px 0}
@media (max-width: 800px){.fbConfGrid{grid-template-columns:1fr}}
</style>

<div class="fbConfWrap">

  <div class="fbBtnRow">
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/builder'; ?>">Constructeur</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/submissions'; ?>">Soumissions</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId; ?>">Voir la page</a>
  </div>

  <?php echo template::formOpen('formbuilderConfig'); ?>

  <div class="fbConfCard">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
      <b>Réglages</b><span class="tag">Sécurité &amp; notifications</span>
    </div>

    <div class="fbConfGrid" style="margin-top:12px">
      <div>
        <div class="fbConfLabel">Captcha Zwii</div>
        <?php echo template::checkbox('fbConfCaptcha', true, 'Activer le captcha', [
          'checked' => !empty($cfg['captcha'])
        ]); ?>
        <div class="fbConfHint">Utilise le captcha natif de Zwii (type “alpha”/“num” selon la config du site).</div>
      </div>

      <div>
        <div class="fbConfLabel">Enregistrer les soumissions</div>
        <?php echo template::checkbox('fbConfStore', true, 'Conserver les réponses', [
          'checked' => !empty($cfg['storeSubmissions'])
        ]); ?>
        <div class="fbConfHint">Recommandé si tu veux l’export CSV.</div>
      </div>

      <div class="span2">
        <div class="fbConfLabel">Emails de notification</div>
        <?php echo template::text('fbConfNotify', [
          'value' => $cfg['notifyEmails'] ?? '',
          'placeholder' => 'ex : contact@domaine.tld; autre@domaine.tld'
        ]); ?>
        <div class="fbConfHint">Sépare par ; ou par espace. L’email est envoyé si la soumission est valide.</div>
      </div>

      <div>
        <div class="fbConfLabel">Libellé du bouton</div>
        <?php echo template::text('fbConfButtonLabel', [
          'value' => $cfg['buttonLabel'] ?? 'Envoyer',
          'required' => true
        ]); ?>
      </div>

      <div>
        <div class="fbConfLabel">Upload — taille max (Mo)</div>
        <?php echo template::number('fbConfMaxUpload', [
          'value' => (int)($cfg['maxUploadSizeMb'] ?? 8),
          'min' => 1,
          'max' => 64
        ]); ?>
        <div class="fbConfHint">Appliqué aux champs “fichier”.</div>
      </div>

      <div>
        <div class="fbConfLabel">Upload — fichiers max</div>
        <?php echo template::number('fbConfMaxUploadFiles', [
          'value' => (int)($cfg['maxUploadFiles'] ?? 3),
          'min' => 1,
          'max' => 20
        ]); ?>
        <div class="fbConfHint">Nombre maximum de fichiers par champ (par défaut).</div>
      </div>

      <div class="span2">
        <div class="fbConfLabel">Upload — extensions autorisées</div>
        <?php echo template::text('fbConfAllowedExt', [
          'value' => $cfg['allowedUploadExt'] ?? 'jpg,jpeg,png,pdf',
          'placeholder' => 'jpg,jpeg,png,pdf'
        ]); ?>
      </div>

      <div class="span2">
        <div class="fbConfLabel">Message de succès</div>
        <?php echo template::textarea('fbConfSuccessMessage', [
          'value' => $cfg['successMessage'] ?? 'Merci, votre message a bien été envoyé.'
        ]); ?>
      </div>
    </div>
  </div>

  <div class="fbBtnRow">
    <?php echo template::submit('fbConfSave', [ 'value' => 'Enregistrer' ]); ?>
  </div>

  <?php echo template::formClose(); ?>
</div>
