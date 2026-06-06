<?php
/** @var yii\web\View $this */
/** @var app\models\Version $model */
/** @var app\models\Archivo $archivo */

use yii\helpers\Html;

$this->title = 'Nueva versión';
$this->params['breadcrumbs'][] = ['label' => 'Versiones', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => Html::encode($archivo->nombre), 'url' => ['view', 'archivo_id' => $archivo->id]];
$this->params['breadcrumbs'][] = 'Nueva versión';

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");

$ext  = strtolower(pathinfo($archivo->nombre, PATHINFO_EXTENSION));
$icon = match(true) {
    in_array($ext, ['jpg','jpeg','png','gif','webp']) => '🖼️',
    in_array($ext, ['pdf'])                          => '📕',
    in_array($ext, ['xlsx','xls','csv'])             => '📊',
    in_array($ext, ['docx','doc'])                   => '📝',
    in_array($ext, ['zip','rar','7z'])               => '📦',
    default                                          => '📄',
};
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

  .vc-wrap { font-family:'Sora',sans-serif; background:#0a0e1a; min-height:100vh; padding:2rem; color:#e2e8f0; }
  .vc-back { display:inline-flex; align-items:center; gap:.4rem; color:#64748b; text-decoration:none; font-size:.85rem; margin-bottom:1rem; }
  .vc-back:hover { color:#3b82f6; }
  .vc-title { font-size:1.6rem; font-weight:700; margin-bottom:2rem; }
  .vc-title span { background:linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }

  /* Info del archivo */
  .file-info { background:#0f172a; border:1px solid #1e2d45; border-radius:14px; padding:1.2rem 1.5rem; margin-bottom:2rem; display:flex; align-items:center; gap:1rem; }
  .file-icon { font-size:2.5rem; }
  .file-name { font-weight:600; font-size:1rem; }
  .file-meta { font-size:.78rem; color:#64748b; margin-top:.2rem; }
  .badge-v { background:rgba(139,92,246,.15); color:#8b5cf6; font-family:monospace; font-size:.8rem; padding:.2rem .6rem; border-radius:10px; }

  /* Formulario */
  .vc-card { background:#0f172a; border:1px solid #1e2d45; border-radius:16px; padding:2rem; max-width:600px; }
  .sec-title { font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:#64748b; margin-bottom:1.2rem; padding-bottom:.5rem; border-bottom:1px solid #1e2d45; }

  /* Drop zone */
  .drop-zone {
    border:2px dashed #1e2d45; border-radius:14px;
    padding:2.5rem; text-align:center; cursor:pointer;
    transition:all .2s; background:#0a0e1a;
  }
  .drop-zone:hover, .drop-zone.dragover { border-color:#3b82f6; background:rgba(59,130,246,.05); }
  .drop-icon { font-size:2.5rem; margin-bottom:.75rem; }
  .drop-title { font-size:1rem; font-weight:600; margin-bottom:.4rem; }
  .drop-sub   { font-size:.82rem; color:#64748b; }
  .drop-file  { display:none; }

  /* Preview */
  .file-preview { background:#0a0e1a; border:1px solid #3b82f640; border-radius:12px; padding:1rem 1.2rem; margin-top:1rem; display:flex; align-items:center; gap:.75rem; }
  .preview-icon { font-size:1.5rem; }
  .preview-name { font-size:.9rem; font-weight:600; flex:1; }
  .preview-size { font-size:.78rem; color:#64748b; }

  /* Botones */
  .vc-actions { display:flex; gap:1rem; margin-top:2rem; }
  .btn-submit { flex:1; padding:.9rem; background:linear-gradient(135deg,#3b82f6,#8b5cf6); color:#fff; border:none; border-radius:12px; font-family:inherit; font-size:1rem; font-weight:700; cursor:pointer; transition:opacity .2s; }
  .btn-submit:hover { opacity:.85; }
  .btn-cancel { padding:.9rem 1.5rem; background:#1e2d45; color:#94a3b8; border:none; border-radius:12px; font-family:inherit; font-size:.95rem; cursor:pointer; text-decoration:none; display:flex; align-items:center; transition:background .2s; }
  .btn-cancel:hover { background:#263650; color:#e2e8f0; }

  /* Alerta */
  .alert-error { background:rgba(239,68,68,.15); border:1px solid #ef4444; color:#fca5a5; padding:.85rem 1.2rem; border-radius:10px; margin-bottom:1.5rem; }
</style>

<div class="vc-wrap">
  <?= Html::a('← Volver', ['view', 'archivo_id' => $archivo->id], ['class' => 'vc-back']) ?>
  <div class="vc-title">➕ Nueva <span>Versión</span></div>

  <?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="alert-error"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <!-- Info archivo actual -->
  <div class="file-info">
    <span class="file-icon"><?= $icon ?></span>
    <div>
      <div class="file-name"><?= Html::encode($archivo->nombre) ?></div>
      <div class="file-meta">
        Versión actual: <span class="badge-v">v<?= $model->numero_version - 1 ?></span>
        &nbsp;→&nbsp; Nueva versión: <span class="badge-v">v<?= $model->numero_version ?></span>
      </div>
    </div>
  </div>

  <div class="vc-card">
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">

      <p class="sec-title">Selecciona el nuevo archivo</p>

      <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
        <div class="drop-icon">📤</div>
        <div class="drop-title">Arrastra el archivo aquí</div>
        <div class="drop-sub">o haz clic para seleccionarlo</div>
      </div>
      <input type="file" name="archivo_nuevo" id="fileInput" class="drop-file">

      <div id="filePreview" style="display:none;" class="file-preview">
        <span class="preview-icon" id="previewIcon">📄</span>
        <span class="preview-name" id="previewName"></span>
        <span class="preview-size" id="previewSize"></span>
      </div>

      <div class="vc-actions">
        <button type="submit" class="btn-submit">⬆️ Subir versión <?= $model->numero_version ?></button>
        <?= Html::a('Cancelar', ['view', 'archivo_id' => $archivo->id], ['class' => 'btn-cancel']) ?>
      </div>
    </form>
  </div>
</div>

<script>
const dropZone  = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');
const preview   = document.getElementById('filePreview');

function formatBytes(b) {
  if (b >= 1048576) return (b/1048576).toFixed(1)+' MB';
  if (b >= 1024)    return (b/1024).toFixed(1)+' KB';
  return b+' B';
}

function showPreview(file) {
  const ext = file.name.split('.').pop().toLowerCase();
  const icons = {jpg:'🖼️',jpeg:'🖼️',png:'🖼️',pdf:'📕',xlsx:'📊',xls:'📊',csv:'📊',docx:'📝',doc:'📝',zip:'📦',rar:'📦'};
  document.getElementById('previewIcon').textContent = icons[ext] || '📄';
  document.getElementById('previewName').textContent = file.name;
  document.getElementById('previewSize').textContent = formatBytes(file.size);
  preview.style.display = 'flex';
}

fileInput.addEventListener('change', () => { if (fileInput.files[0]) showPreview(fileInput.files[0]); });

dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('dragover'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
dropZone.addEventListener('drop', e => {
  e.preventDefault();
  dropZone.classList.remove('dragover');
  const file = e.dataTransfer.files[0];
  if (file) {
    const dt = new DataTransfer();
    dt.items.add(file);
    fileInput.files = dt.files;
    showPreview(file);
  }
});
</script>