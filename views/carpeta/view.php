<?php
/** @var yii\web\View $this */
/** @var app\models\Carpeta $model */
/** @var app\models\Carpeta[] $subcarpetas */
/** @var app\models\Archivo[] $archivos */

use yii\helpers\Html;

$this->title = Html::encode($model->nombre);
$this->params['breadcrumbs'][] = ['label' => 'Carpetas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");

$nivel = substr_count($model->ruta, '/') - 2;
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

  .cv-wrap { font-family:'Sora',sans-serif; background:#0a0e1a; min-height:100vh; padding:2rem; color:#e2e8f0; }

  .cv-back { display:inline-flex; align-items:center; gap:.4rem; color:#64748b; text-decoration:none; font-size:.85rem; margin-bottom:1.5rem; }
  .cv-back:hover { color:#3b82f6; }

  /* ── Hero ── */
  .hero-card {
    background:linear-gradient(135deg,#0f172a,#1e2d45);
    border:1px solid #1e2d45; border-radius:20px;
    padding:2rem; display:flex; align-items:center;
    gap:1.5rem; margin-bottom:1.5rem; flex-wrap:wrap;
  }
  .hero-icon { font-size:4rem; }
  .hero-info { flex:1; }
  .hero-name  { font-size:1.6rem; font-weight:700; margin-bottom:.3rem; }
  .hero-ruta  { font-family:monospace; font-size:.82rem; color:#64748b; margin-bottom:.8rem; }
  .hero-meta  { display:flex; gap:1rem; flex-wrap:wrap; }
  .meta-pill  { background:#1e2d45; border-radius:20px; padding:.3rem .8rem; font-size:.78rem; color:#94a3b8; }

  .hero-actions { display:flex; gap:.75rem; flex-wrap:wrap; align-self:flex-start; }
  .btn { display:inline-flex; align-items:center; gap:.4rem; padding:.65rem 1.2rem; border-radius:10px; border:none; font-family:inherit; font-size:.85rem; font-weight:600; cursor:pointer; text-decoration:none; transition:opacity .2s; }
  .btn:hover { opacity:.8; }
  .btn-edit { background:rgba(245,158,11,.15); color:#f59e0b; }
  .btn-sub  { background:rgba(139,92,246,.15);  color:#8b5cf6; }
  .btn-del  { background:rgba(239,68,68,.15);   color:#ef4444; }

  /* ── Secciones ── */
  .sec-card { background:#0f172a; border:1px solid #1e2d45; border-radius:16px; padding:1.5rem; margin-bottom:1.2rem; }
  .sec-title { font-size:.72rem; text-transform:uppercase; letter-spacing:.07em; color:#64748b; margin-bottom:1.2rem; padding-bottom:.6rem; border-bottom:1px solid #1e2d45; display:flex; align-items:center; justify-content:space-between; }
  .sec-count { background:#1e2d45; color:#94a3b8; border-radius:10px; padding:.2rem .6rem; font-size:.75rem; }

  /* Subcarpetas */
  .sub-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:.75rem; }
  .sub-card { background:#0a0e1a; border:1px solid #1e2d45; border-radius:12px; padding:1rem; text-decoration:none; color:#e2e8f0; transition:all .2s; display:flex; align-items:center; gap:.75rem; }
  .sub-card:hover { border-color:#3b82f6; background:#112035; color:#e2e8f0; }
  .sub-icon { font-size:1.4rem; }
  .sub-name { font-size:.88rem; font-weight:600; }

  /* Archivos */
  .file-list { display:flex; flex-direction:column; gap:.5rem; }
  .file-row { display:flex; align-items:center; gap:.75rem; padding:.65rem .75rem; background:#0a0e1a; border-radius:10px; border:1px solid #1e2d4560; }
  .file-icon { font-size:1.2rem; }
  .file-name { flex:1; font-size:.85rem; font-weight:500; }
  .file-size { font-size:.75rem; color:#64748b; }
  .file-date { font-size:.75rem; color:#64748b; }

  /* Vacío */
  .empty-sub { text-align:center; color:#64748b; font-size:.85rem; padding:1rem; }

  .badge { display:inline-block; padding:.25rem .65rem; border-radius:20px; font-size:.75rem; font-weight:600; }
</style>

<div class="cv-wrap">
  <?= Html::a('← Volver a carpetas', ['index'], ['class' => 'cv-back']) ?>

  <!-- Hero -->
  <div class="hero-card">
    <div class="hero-icon"><?= $nivel === 0 ? '🗂️' : '📁' ?></div>
    <div class="hero-info">
      <div class="hero-name"><?= Html::encode($model->nombre) ?></div>
      <div class="hero-ruta"><?= Html::encode($model->ruta) ?></div>
      <div class="hero-meta">
        <span class="meta-pill">Nivel <?= $nivel ?></span>
        <span class="meta-pill"><?= count($subcarpetas) ?> subcarpetas</span>
        <span class="meta-pill"><?= count($archivos) ?> archivos</span>
        <span class="meta-pill">📅 <?= date('d/m/Y', strtotime($model->creado_en)) ?></span>
        <?php if ($model->padre): ?>
          <span class="meta-pill">📂 En: <?= Html::encode($model->padre->nombre) ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero-actions">
      <?php if(Yii::$app->user->identity->canEdit()): ?><?= Html::a('✏️ Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-edit']) ?><?php endif; ?>
      <?= Html::a('➕ Subcarpeta', ['create', 'padre_id' => $model->id], ['class' => 'btn btn-sub']) ?>
      <?= Html::a('🗑️ Eliminar', ['delete', 'id' => $model->id], [
        'class'        => 'btn btn-del',
        'data-method'  => 'post',
        'data-confirm' => '¿Eliminar la carpeta "' . Html::encode($model->nombre) . '"?',
      ]) ?>
    </div>
  </div>

  <!-- Subcarpetas -->
  <div class="sec-card">
    <div class="sec-title">
      📁 Subcarpetas
      <span class="sec-count"><?= count($subcarpetas) ?></span>
    </div>
    <?php if (empty($subcarpetas)): ?>
      <div class="empty-sub">Sin subcarpetas — <?= Html::a('Crear una', ['create', 'padre_id' => $model->id]) ?></div>
    <?php else: ?>
      <div class="sub-grid">
        <?php foreach ($subcarpetas as $s): ?>
          <?= Html::a(
            '<span class="sub-icon">📁</span><span class="sub-name">' . Html::encode($s->nombre) . '</span>',
            ['view', 'id' => $s->id],
            ['class' => 'sub-card']
          ) ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Archivos -->
  <div class="sec-card">
    <div class="sec-title">
      📄 Archivos en esta carpeta
      <span class="sec-count"><?= count($archivos) ?></span>
    </div>
    <?php if (empty($archivos)): ?>
      <div class="empty-sub">Sin archivos en esta carpeta.</div>
    <?php else: ?>
      <div class="file-list">
        <?php foreach ($archivos as $a): ?>
          <?php
            $ext  = pathinfo($a->nombre, PATHINFO_EXTENSION);
            $icon = match(true) {
              in_array($ext, ['jpg','jpeg','png','gif','webp']) => '🖼️',
              in_array($ext, ['pdf'])                          => '📕',
              in_array($ext, ['xlsx','xls','csv'])             => '📊',
              in_array($ext, ['docx','doc'])                   => '📝',
              in_array($ext, ['zip','rar','7z'])               => '📦',
              default                                          => '📄',
            };
            $kb = $a->tamano_bytes >= 1048576
              ? round($a->tamano_bytes/1048576,1).' MB'
              : round($a->tamano_bytes/1024,1).' KB';
          ?>
          <div class="file-row">
            <span class="file-icon"><?= $icon ?></span>
            <span class="file-name"><?= Html::encode($a->nombre) ?></span>
            <span class="file-size"><?= $kb ?></span>
            <span class="file-date"><?= date('d/m/Y', strtotime($a->creado_en)) ?></span>
            <?= Html::a('Ver', ['/archivo/view', 'id' => $a->id], ['class' => 'badge', 'style' => 'background:rgba(59,130,246,.15);color:#3b82f6;']) ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>