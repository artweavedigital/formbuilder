<?php
$pageId = $this->getUrl(0);
$schema = (array) $this->getData(['module', $pageId, 'schema']);
$cfg = (array) $this->getData(['module', $pageId, 'config']);

function fbEsc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<style>
.fbPublicWrap{max-width:980px;margin:0 auto}
.fbPublicCard{background:rgba(255,255,255,.9);border:1px solid rgba(0,0,0,.08);border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);padding:16px 18px;margin:14px 0}
.fbGrid{display:grid;grid-template-columns:repeat(12,1fr);gap:12px}
.fbFieldWrap{grid-column:span 12}
.fbFieldWrap label{font-weight:800;display:block;margin:0 0 6px}
.fbFieldWrap .req{color:#a11414;margin-left:4px}
.fbInput{width:100%;border:1px solid rgba(0,0,0,.18);border-radius:12px;padding:10px 12px;background:#fff}
.fbPublicCard input[type=file]{display:block !important;max-width:100%}
.fbTextarea{min-height:120px;resize:vertical}
.fbHr{height:1px;background:rgba(0,0,0,.12);margin:10px 0;border:0}
.fbTitle{font-weight:900;font-size:1.2rem}
.fbPara{opacity:.85;line-height:1.45}
.fbActions{margin-top:10px;display:flex;justify-content:flex-start}
.fbSubmit{display:inline-flex;align-items:center;justify-content:center;border-radius:12px;padding:11px 14px;font-weight:800;border:1px solid rgba(0,0,0,.12);background:linear-gradient(135deg,#111,#333);color:#fff}

/* --- Ajustements UI (front) — sans casser le thème --- */
.fbActions{margin-top:12px;display:flex;justify-content:flex-end}
.fbActions input[type=submit]{width:auto;min-width:170px;max-width:100%;padding:10px 14px;font-weight:800;font-size:.95rem;line-height:1.1;border-radius:12px}
@media (max-width: 700px){.fbActions{justify-content:stretch}.fbActions input[type=submit]{width:100%}}
/* Forcer l’affichage et la cliquabilité du sélecteur de fichiers (certains thèmes le masquent) */
.fbPublicCard input[type=file]{display:block !important;opacity:1 !important;visibility:visible !important;pointer-events:auto !important;position:static !important;width:100% !important;height:auto !important;max-width:100% !important;-webkit-appearance:auto !important;appearance:auto !important}

</style>

<div class="fbPublicWrap">
  <div class="fbPublicCard">
    <?php echo template::formOpen('formbuilderPublic', ['enctype' => 'multipart/form-data']); ?>
    <div class="fbGrid">

      <?php if (empty($schema)) : ?>
        <div class="fbFieldWrap">
          <p style="opacity:.75">Formulaire non configuré. (Admin : <?php echo fbEsc('/' . $pageId . '/builder'); ?>)</p>
        </div>
      <?php else : ?>

        <?php foreach ($schema as $item): 
          if (!is_array($item) || empty($item['eid']) || empty($item['type'])) continue;
          $span = isset($item['span']) ? max(1, min(12, (int)$item['span'])) : 12;
          $p = isset($item['props']) && is_array($item['props']) ? $item['props'] : [];
          $eid = $item['eid'];
          $id = 'fb_' . $eid;
          $label = $p['label'] ?? '';
          $placeholder = $p['placeholder'] ?? '';
          $required = !empty($p['required']);
        ?>
          <div class="fbFieldWrap" style="grid-column:span <?php echo $span; ?>">
            <?php if ($item['type'] === 'separator'): ?>
              <hr class="fbHr">
            <?php elseif ($item['type'] === 'title'): ?>
              <div class="fbTitle"><?php echo fbEsc($p['text'] ?? ''); ?></div>
            <?php elseif ($item['type'] === 'paragraph'): ?>
              <div class="fbPara"><?php echo nl2br(fbEsc($p['text'] ?? '')); ?></div>
            <?php elseif (in_array($item['type'], ['select','radio','checkbox'], true)): ?>
              <label for="<?php echo fbEsc($id); ?>"><?php echo fbEsc($label); ?><?php echo $required ? '<span class="req">*</span>' : ''; ?></label>
              <?php $opts = isset($p['options']) && is_array($p['options']) ? $p['options'] : []; ?>
              <?php if ($item['type'] === 'select'): ?>
                <select class="fbInput" id="<?php echo fbEsc($id); ?>" name="<?php echo fbEsc($id); ?>" <?php echo $required ? 'required' : ''; ?>>
                  <option value="">—</option>
                  <?php foreach ($opts as $o): ?>
                    <option value="<?php echo fbEsc($o); ?>"><?php echo fbEsc($o); ?></option>
                  <?php endforeach; ?>
                </select>
              <?php elseif ($item['type'] === 'radio'): ?>
                <div style="display:grid;gap:6px">
                  <?php foreach ($opts as $k => $o): $rid = $id . '_' . $k; ?>
                    <label style="font-weight:600">
                      <input type="radio" name="<?php echo fbEsc($id); ?>" value="<?php echo fbEsc($o); ?>" <?php echo $required ? 'required' : ''; ?>>
                      <?php echo fbEsc($o); ?>
                    </label>
                  <?php endforeach; ?>
                </div>
              <?php else: /* checkbox */ ?>
                <div style="display:grid;gap:6px">
                  <?php foreach ($opts as $k => $o): $cid = $id . '_' . $k; ?>
                    <label style="font-weight:600">
                      <input type="checkbox" name="<?php echo fbEsc($id); ?>[]" value="<?php echo fbEsc($o); ?>">
                      <?php echo fbEsc($o); ?>
                    </label>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            <?php elseif ($item['type'] === 'upload'): ?>
              <label for="<?php echo fbEsc($id); ?>"><?php echo fbEsc($label); ?><?php echo $required ? '<span class="req">*</span>' : ''; ?></label>
              <?php
                $accept = '';
                if (!empty($p['allowedExt'])) {
                  $exts = array_values(array_filter(array_map('trim', explode(',', strtolower((string)$p['allowedExt'])))));
                  $accept = implode(',', array_map(function($e){ return '.' . $e; }, $exts));
                }
                $multiple = !empty($p['multiple']);
              ?>
              <input class="fbInput" id="<?php echo fbEsc($id); ?>" name="<?php echo fbEsc($id); ?><?php echo $multiple ? '[]' : ''; ?>" type="file" <?php echo $multiple ? 'multiple' : ''; ?> <?php echo $accept ? 'accept="' . fbEsc($accept) . '"' : ''; ?> <?php echo $required ? 'required' : ''; ?>>
              <div style="opacity:.7;font-size:.9rem;margin-top:6px">Extensions : <?php echo fbEsc($p['allowedExt'] ?? ($cfg['allowedUploadExt'] ?? '')); ?> · Taille max : <?php echo (int)($p['maxSizeMb'] ?? ($cfg['maxUploadSizeMb'] ?? 8)); ?> Mo</div>

            <?php else: ?>
              <label for="<?php echo fbEsc($id); ?>"><?php echo fbEsc($label); ?><?php echo $required ? '<span class="req">*</span>' : ''; ?></label>
              <?php
                $type = 'text';
                if ($item['type'] === 'email') $type = 'email';
                if ($item['type'] === 'tel') $type = 'tel';
                if ($item['type'] === 'number') $type = 'number';
                if ($item['type'] === 'password') $type = 'password';
                if ($item['type'] === 'date') $type = 'date';
              ?>
              <?php if ($item['type'] === 'textarea'): ?>
                <textarea class="fbInput fbTextarea" id="<?php echo fbEsc($id); ?>" name="<?php echo fbEsc($id); ?>" placeholder="<?php echo fbEsc($placeholder); ?>" <?php echo $required ? 'required' : ''; ?>></textarea>
              <?php else: ?>
                <input class="fbInput" id="<?php echo fbEsc($id); ?>" name="<?php echo fbEsc($id); ?>" type="<?php echo fbEsc($type); ?>" placeholder="<?php echo fbEsc($placeholder); ?>" <?php echo $required ? 'required' : ''; ?>>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <?php if (!empty($cfg['captcha'])): ?>
          <div class="fbFieldWrap" style="grid-column:span 12">
            <?php echo template::captcha('formbuilderCaptcha', [
              'limit' => $this->getData(['config','connect','captchaStrong']),
              'type'  => $this->getData(['config','connect','captchaType'])
            ]); ?>
          </div>
        <?php endif; ?>

        <div class="fbFieldWrap fbActions">
          <button class="fbSubmit" type="submit"><?php echo fbEsc($cfg['buttonLabel'] ?? 'Envoyer'); ?></button>
        </div>

      <?php endif; ?>

    </div>
    <?php echo template::formClose(); ?>
  </div>
</div>
