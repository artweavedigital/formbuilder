<?php
$pageId = $this->getUrl(0);
?>
<style>
.fbSubWrap{max-width:1200px;margin:0 auto}
.fbSubCard{background:rgba(255,255,255,.86);border:1px solid rgba(0,0,0,.08);border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);padding:16px 18px;margin:14px 0}
.fbBtnRow{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-start;margin:10px 0}
.fbTableWrap{overflow:auto}
.fbSubItem{white-space:normal;line-height:1.35}

.fbSubCard table.table{width:100%;border-collapse:separate;border-spacing:0 10px}
.fbSubCard table.table td, .fbSubCard table.table th{display:table-cell !important;vertical-align:top}
.fbSubCard table.table td:last-child{white-space:nowrap;width:96px}
</style>

<div class="fbSubWrap">
  <div class="fbBtnRow">
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/builder'; ?>">Constructeur</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/config'; ?>">Configuration</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId; ?>">Voir la page</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/exportcsv'; ?>">Exporter CSV</a>
  </div>

  <div class="fbSubCard">
    <b>Soumissions</b>
    <div style="margin-top:12px" class="fbTableWrap">
      <?php
      if (!empty(formbuilder::$submissions)) {
        echo template::table(
          [ 'auto', '80px' ],
          formbuilder::$submissions,
          [ 'Contenu', 'Action' ],
          [ 'class' => 'table' ]
        );
      } else {
        echo '<p style="opacity:.75">Aucune soumission pour le moment.</p>';
      }
      ?>
    </div>

    <?php if (!empty(formbuilder::$pages)) : ?>
      <div style="margin-top:12px">
        <?php echo formbuilder::$pages; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
