<?php
/** @var yii\web\View $this */
/** @var app\models\Archivo $model */
/** @var app\models\Version[] $versiones */
/** @var app\models\Etiqueta[] $etiquetasArchivo */
/** @var app\models\Etiqueta[] $todasEtiquetas */
use yii\helpers\Html;
$this->title = Html::encode($model->nombre);
$this->params['breadcrumbs'][] = ['label' => 'Archivos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
$etiquetasIds = array_map(fn($e) => $e->id, $etiquetasArchivo);
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.av-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.av-back{display:inline-flex;align-items:center;gap:.4rem;color:#64748b;text-decoration:none;font-size:.85rem;margin-bottom:1.5rem;}
.av-back:hover{color:#3b82f6;}
/* Hero */
.hero{background:linear-gradient(135deg,#0f172a,#1e2d45);border:1px solid #1e2d45;border-radius:20px;padding:2rem;display:flex;align-items:center;gap:1.5rem;margin-bottom:1.5rem;flex-wrap:wrap;}
.hero-icon{font-size:4rem;}
.hero-info{flex:1;}
.hero-name{font-size:1.5rem;font-weight:700;margin-bottom:.4rem;}
.hero-meta{display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:.6rem;}
.meta-pill{background:#1e2d45;border-radius:20px;padding:.3rem .8rem;font-size:.75rem;color:#94a3b8;}
.hero-etiquetas{display:flex;gap:.5rem;flex-wrap:wrap;}
.et-badge{display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;border-radius:20px;font-size:.75rem;font-weight:600;}
.et-dot{width:8px;height:8px;border-radius:50%;}
.hero-actions{display:flex;gap:.6rem;flex-wrap:wrap;align-self:flex-start;}
.btn{display:inline-flex;align-items:center;gap:.4rem;padding:.65rem 1.1rem;border-radius:10px;border:none;font-family:inherit;font-size:.82rem;font-weight:600;cursor:pointer;text-decoration:none;transition:opacity .2s;}
.btn:hover{opacity:.8;}
.btn-dl  {background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;}
.btn-edit{background:rgba(245,158,11,.15);color:#f59e0b;}
.btn-del {background:rgba(239,68,68,.15);color:#ef4444;}
/* Grid */
.av-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;margin-bottom:1.2rem;}
@media(max-width:700px){.av-grid{grid-template-columns:1fr;}}
.info-card{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;padding:1.4rem;}
.ic-title{font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#64748b;margin-bottom:1rem;padding-bottom:.5rem;border-bottom:1px solid #1e2d45;}
.ic-row{display:flex;justify-content:space-between;align-items:center;padding:.45rem 0;}
.ic-row:not(:last-child){border-bottom:1px solid #1e2d4530;}
.ic-key{font-size:.8rem;color:#64748b;}
.ic-val{font-size:.85rem;font-weight:600;}
.ic-hash{font-family:monospace;font-size:.72rem;color:#475569;word-break:break-all;}
/* Versiones timeline */
.ver-card{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;padding:1.4rem;margin-bottom:1.2rem;}
.timeline{position:relative;padding-left:1.8rem;}
.timeline::before{content:'';position:absolute;left:.5rem;top:0;bottom:0;width:2px;background:linear-gradient(180deg,#3b82f6,#1e2d45);border-radius:2px;}
.tl-item{position:relative;margin-bottom:1rem;}
.tl-dot{position:absolute;left:-1.6rem;top:.9rem;width:12px;height:12px;border-radius:50%;background:#3b82f6;border:2px solid #0a0e1a;}
.tl-dot.cur{background:linear-gradient(135deg,#3b82f6,#8b5cf6);width:16px;height:16px;left:-1.8rem;box-shadow:0 0 8px #3b82f650;}
.tl-row{background:#0a0e1a;border:1px solid #1e2d4560;border-radius:10px;padding:.8rem 1rem;display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;}
.badge-v{background:rgba(139,92,246,.15);color:#8b5cf6;font-family:monospace;padding:.2rem .6rem;border-radius:8px;font-size:.8rem;font-weight:700;}
.badge-cur{background:rgba(59,130,246,.15);color:#3b82f6;font-size:.72rem;padding:.15rem .5rem;border-radius:8px;}
.tl-size{font-size:.78rem;color:#64748b;flex:1;}
.tl-date{font-size:.75rem;color:#64748b;}
</style>

<div class="av-wrap">
  <?= Html::a('← Volver', ['index'], ['class' => 'av-back']) ?>

  <!-- Hero -->
  <div class="hero">
    <div class="hero-icon">
<?php
$ext2 = strtolower(pathinfo($model->nombre, PATHINFO_EXTENSION));
if (in_array($ext2, ['jpg','jpeg','png','gif','webp']) && file_exists(Yii::getAlias('@webroot/').$model->ruta_storage)):
?>
  <img src="/<?= Html::encode($model->ruta_storage) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:12px;">
<?php else: ?>
  <?= $model->getIcono() ?>
<?php endif; ?>
</div>
    <div class="hero-info">
      <div class="hero-name"><?= Html::encode($model->nombre) ?></div>
      <div class="hero-meta">
        <span class="meta-pill"><?= $model->getTamanoFormateado() ?></span>
        <span class="meta-pill"><?= strtoupper($model->getExtension()) ?></span>
        <span class="meta-pill">v<?= $model->getTotalVersiones() ?> versiones</span>
        <span class="meta-pill">📅 <?= date('d/m/Y H:i', strtotime($model->creado_en)) ?></span>
        <?php if($model->carpeta): ?>
          <span class="meta-pill">📁 <?= Html::encode($model->carpeta->nombre) ?></span>
        <?php endif; ?>
      </div>
      <?php if(!empty($etiquetasArchivo)): ?>
      <div class="hero-etiquetas">
        <?php foreach($etiquetasArchivo as $e): ?>
          <span class="et-badge" style="background:<?= $e->color ?>22;color:<?= $e->color ?>;">
            <span class="et-dot" style="background:<?= $e->color ?>;"></span>
            <?= Html::encode($e->nombre) ?>
          </span>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="hero-actions">
      <?= Html::a('⬇️ Descargar', ['download', 'id' => $model->id], ['class' => 'btn btn-dl']) ?>
      <?php if(Yii::$app->user->identity->canEdit()): ?><?php if(Yii::$app->user->identity->canEdit()): ?><?= Html::a('✏️ Editar',    ['update',   'id' => $model->id], ['class' => 'btn btn-edit']) ?><?php endif; ?><?php endif; ?>
      <?= Html::a('🗑️ Eliminar',  ['delete',   'id' => $model->id], [
        'class' => 'btn btn-del', 'data-method' => 'post',
        'data-confirm' => '¿Mover a la papelera?'
      ]) ?>
    </div>
  </div>

  <!-- Info + Hash -->
  <div class="av-grid">
    <div class="info-card">
      <div class="ic-title">📋 Detalles del archivo</div>
      <div class="ic-row"><span class="ic-key">ID</span><span class="ic-val">#<?= $model->id ?></span></div>
      <div class="ic-row"><span class="ic-key">Tipo MIME</span><span class="ic-val" style="font-size:.78rem;"><?= Html::encode($model->tipo_mime) ?></span></div>
      <div class="ic-row"><span class="ic-key">Tamaño</span><span class="ic-val"><?= $model->getTamanoFormateado() ?></span></div>
      <div class="ic-row"><span class="ic-key">Subido</span><span class="ic-val"><?= date('d/m/Y H:i', strtotime($model->creado_en)) ?></span></div>
      <div class="ic-row"><span class="ic-key">Modificado</span><span class="ic-val"><?= date('d/m/Y H:i', strtotime($model->modificado_en)) ?></span></div>
    </div>
    <div class="info-card">
      <div class="ic-title">🔐 Integridad</div>
      <div class="ic-row" style="flex-direction:column;align-items:flex-start;gap:.4rem;">
        <span class="ic-key">Hash SHA-256</span>
        <span class="ic-hash"><?= $model->hash_sha256 ?></span>
      </div>
      <div class="ic-row"><span class="ic-key">Ruta</span><span class="ic-val" style="font-size:.72rem;color:#64748b;"><?= Html::encode($model->ruta_storage) ?></span></div>
    </div>
  </div>

  <!-- Versiones -->
  <div class="ver-card">
    <div class="ic-title" style="display:flex;justify-content:space-between;align-items:center;">
      🕓 Historial de versiones
      <?= Html::a('+ Nueva versión', ['/version/create', 'archivo_id' => $model->id], ['style' => 'color:#3b82f6;font-size:.8rem;text-decoration:none;font-weight:600;']) ?>
    </div>
    <?php if(empty($versiones)): ?>
      <p style="color:#64748b;font-size:.85rem;">Sin versiones registradas.</p>
    <?php else: ?>
    <div class="timeline">
      <?php foreach($versiones as $i => $v): ?>
        <div class="tl-item">
          <div class="tl-dot <?= $i===0 ? 'cur' : '' ?>"></div>
          <div class="tl-row">
            <span class="badge-v">v<?= $v->numero_version ?></span>
            <?php if($i===0): ?><span class="badge-cur">⭐ Actual</span><?php endif; ?>
            <span class="tl-size"><?= $v->getTamanoFormateado() ?></span>
            <span class="tl-date"><?= date('d/m/Y H:i', strtotime($v->creado_en)) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

</div>