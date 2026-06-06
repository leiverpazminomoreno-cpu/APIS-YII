<?php
/** @var yii\web\View $this */
/** @var app\models\Archivo $model */
/** @var app\models\Etiqueta[] $etiquetas */
/** @var app\models\Carpeta[] $carpetas */
use yii\helpers\Html;
$this->title = 'Subir archivo';
$this->params['breadcrumbs'][] = ['label' => 'Archivos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.cr-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.cr-back{display:inline-flex;align-items:center;gap:.4rem;color:#64748b;text-decoration:none;font-size:.85rem;margin-bottom:1rem;}
.cr-back:hover{color:#3b82f6;}
.cr-title{font-size:1.6rem;font-weight:700;margin-bottom:2rem;}
.cr-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-e{background:rgba(239,68,68,.15);border:1px solid #ef4444;color:#fca5a5;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.cr-card{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;padding:2rem;max-width:700px;}
.sec-title{font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:1.2rem;padding-bottom:.5rem;border-bottom:1px solid #1e2d45;}
/* Drop zone */
.drop-zone{border:2px dashed #1e2d45;border-radius:14px;padding:3rem;text-align:center;cursor:pointer;transition:all .2s;background:#0a0e1a;margin-bottom:1.5rem;}
.drop-zone:hover,.drop-zone.over{border-color:#3b82f6;background:rgba(59,130,246,.05);}
.drop-icon{font-size:3rem;margin-bottom:.75rem;}
.drop-title{font-size:1rem;font-weight:600;margin-bottom:.4rem;}
.drop-sub{font-size:.82rem;color:#64748b;}
.file-preview{background:#0a0e1a;border:1px solid #3b82f640;border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.5rem;display:none;align-items:center;gap:.75rem;}
.preview-icon{font-size:1.5rem;}
.preview-name{font-size:.9rem;font-weight:600;flex:1;}
.preview-size{font-size:.78rem;color:#64748b;}
/* Select carpeta */
.cr-select{width:100%;background:#0a0e1a;border:1px solid #1e2d45;border-radius:10px;padding:.75rem 1rem;color:#e2e8f0;font-family:inherit;font-size:.9rem;outline:none;transition:border-color .2s;margin-bottom:1.5rem;}
.cr-select:focus{border-color:#3b82f6;}
.cr-select option{background:#0f172a;}
/* Etiquetas */
.et-grid{display:flex;flex-wrap:wrap;gap:.6rem;margin-bottom:1.5rem;}
.et-opt{display:none;}
.et-lbl{display:inline-flex;align-items:center;gap:.4rem;padding:.4rem .9rem;border:2px solid #1e2d45;border-radius:20px;cursor:pointer;font-size:.82rem;font-weight:600;transition:all .2s;}
.et-opt:checked + .et-lbl{border-color:var(--c);background:color-mix(in srgb,var(--c) 15%,transparent);}
.et-dot{width:10px;height:10px;border-radius:50%;}
/* Acciones */
.cr-actions{display:flex;gap:1rem;margin-top:.5rem;}
.btn-submit{flex:1;padding:.9rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:1rem;font-weight:700;cursor:pointer;transition:opacity .2s;}
.btn-submit:hover{opacity:.85;}
.btn-cancel{padding:.9rem 1.5rem;background:#1e2d45;color:#94a3b8;border:none;border-radius:12px;font-family:inherit;font-size:.95rem;cursor:pointer;text-decoration:none;display:flex;align-items:center;transition:background .2s;}
.btn-cancel:hover{background:#263650;color:#e2e8f0;}
/* Resumen */
.resumen{background:#0a0e1a;border:1px solid #1e2d4560;border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.5rem;font-size:.82rem;color:#64748b;}
.resumen strong{color:#e2e8f0;}
</style>

<div class="cr-wrap">
  <?= Html::a('← Volver', ['index'], ['class' => 'cr-back']) ?>
  <div class="cr-title">📤 Subir <span>Archivo</span></div>

  <?php if(Yii::$app->session->hasFlash('error')): ?>
    <div class="alert-e"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <div class="cr-card">
    <form method="post" enctype="multipart/form-data" action="<?= \yii\helpers\Url::to(['/archivo/create']) ?>">
      <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">

      <!-- 1. Archivo -->
      <p class="sec-title">1. Selecciona el archivo</p>
      <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
        <div class="drop-icon">☁️</div>
        <div class="drop-title">Arrastra el archivo aquí</div>
        <div class="drop-sub">o haz clic para seleccionarlo · Máx. 50MB</div>
      </div>
      <input type="file" name="archivo_upload" id="fileInput" style="display:none">

      <div class="file-preview" id="filePreview">
        <span class="preview-icon" id="previewIcon">📄</span>
        <span class="preview-name" id="previewName"></span>
        <span class="preview-size" id="previewSize"></span>
      </div>

      <!-- 2. Carpeta -->
      <p class="sec-title">2. Carpeta destino (opcional)</p>
      <select name="carpeta_id" class="cr-select">
        <option value="">— Sin carpeta (raíz) —</option>
        <?php foreach($carpetas as $c): ?>
          <?php $nivel = substr_count($c->ruta, '/') - 2; ?>
          <option value="<?= $c->id ?>"><?= str_repeat('　', $nivel) ?>📁 <?= Html::encode($c->nombre) ?></option>
        <?php endforeach; ?>
      </select>

      <!-- 3. Etiquetas -->
      <p class="sec-title">3. Etiquetas (opcional)</p>
      <?php if(empty($etiquetas)): ?>
        <p style="color:#64748b;font-size:.85rem;margin-bottom:1.5rem;">
          No hay etiquetas aún. <?= Html::a('Crear etiquetas', ['/etiqueta/create'], ['style' => 'color:#3b82f6;']) ?>
        </p>
      <?php else: ?>
      <div class="et-grid">
        <?php foreach($etiquetas as $e): ?>
          <input type="checkbox" name="etiquetas[]" id="et_<?= $e->id ?>" value="<?= $e->id ?>" class="et-opt">
          <label for="et_<?= $e->id ?>" class="et-lbl" style="--c:<?= $e->color ?>;">
            <span class="et-dot" style="background:<?= $e->color ?>;"></span>
            <?= Html::encode($e->nombre) ?>
          </label>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- Resumen -->
      <div class="resumen" id="resumen" style="display:none;">
        📋 Se subirá <strong id="rNombre">—</strong> ·
        🕓 Se creará la <strong>versión 1</strong> automáticamente ·
        📋 Se registrará en el <strong>historial de actividad</strong>
      </div>

      <!-- Visibilidad -->
      <p class="sec-title" style="margin-top:1.5rem;">4. Visibilidad</p>
      <div style="display:flex;align-items:center;gap:1rem;padding:.75rem 0;margin-bottom:1rem;">
        <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;">
          <input type="checkbox" name="privado" value="1" style="width:18px;height:18px;accent-color:#3b82f6;cursor:pointer;">
          <span style="font-size:.88rem;color:#94a3b8;">🔒 Archivo privado (operadores no lo verán)</span>
        </label>
      </div>
      <div class="cr-actions">
        <button type="submit" class="btn-submit" id="btnSubmit" disabled>📤 Subir archivo</button>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn-cancel']) ?>
      </div>
    </form>
  </div>
</div>

<script>
const dropZone  = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');
const preview   = document.getElementById('filePreview');
const resumen   = document.getElementById('resumen');
const btnSubmit = document.getElementById('btnSubmit');

function fmt(b){
  if(b>=1048576) return (b/1048576).toFixed(1)+' MB';
  if(b>=1024)    return (b/1024).toFixed(1)+' KB';
  return b+' B';
}

function showFile(file){
  const ext   = file.name.split('.').pop().toLowerCase();
  const icons = {jpg:'🖼️',jpeg:'🖼️',png:'🖼️',gif:'🖼️',pdf:'📕',xlsx:'📊',xls:'📊',csv:'📊',docx:'📝',doc:'📝',zip:'📦',rar:'📦',mp4:'🎬',mp3:'🎵'};
  document.getElementById('previewIcon').textContent = icons[ext] || '📄';
  // Mostrar miniatura si es imagen
  if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
    var reader = new FileReader();
    reader.onload = function(e) {
      var img = document.createElement('img');
      img.src = e.target.result;
      img.style = 'width:60px;height:60px;object-fit:cover;border-radius:8px;margin-right:.5rem;';
      var icon = document.getElementById('previewIcon');
      icon.innerHTML = '';
      icon.appendChild(img);
    };
    reader.readAsDataURL(file);
  }
  document.getElementById('previewName').textContent = file.name;
  document.getElementById('previewSize').textContent = fmt(file.size);
  document.getElementById('rNombre').textContent     = file.name;
  preview.style.display = 'flex';
  resumen.style.display = 'block';
  btnSubmit.disabled    = false;
  dropZone.style.borderColor = '#3b82f6';
}

fileInput.addEventListener('change', () => { if(fileInput.files[0]) showFile(fileInput.files[0]); });

dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('over'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('over'));
dropZone.addEventListener('drop', e => {
  e.preventDefault(); dropZone.classList.remove('over');
  const file = e.dataTransfer.files[0];
  if(file){ const dt = new DataTransfer(); dt.items.add(file); fileInput.files = dt.files; showFile(file); }
});
</script>