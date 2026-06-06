<?php
/** @var yii\web\View $this */
/** @var app\models\Archivo $archivo */
/** @var app\models\Version[] $versiones */

use yii\helpers\Html;

$this->title = 'Versiones: ' . Html::encode($archivo->nombre);
$this->params['breadcrumbs'][] = ['label' => 'Versiones', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

  .vv-wrap { font-family:'Sora',sans-serif; background:#0a0e1a; min-height:100vh; padding:2rem; color:#e2e8f0; }
  .vv-back { display:inline-flex; align-items:center; gap:.4rem; color:#64748b; text-decoration:none; font-size:.85rem; margin-bottom:1.5rem; }
  .vv-back:hover { color:#3b82f6; }

  /* Hero */
  .hero-card { background:linear-gradient(135deg,#0f172a,#1e2d45); border:1px solid #1e2d45; border-radius:20px; padding:2rem; display:flex; align-items:center; gap:1.5rem; margin-bottom:2rem; flex-wrap:wrap; }
  .hero-icon { font-size:3.5rem; }
  .hero-info { flex:1; }
  .hero-name  { font-size:1.4rem; font-weight:700; margin-bottom:.4rem; }
  .hero-meta  { display:flex; gap:.75rem; flex-wrap:wrap; }
  .meta-pill  { background:#1e2d45; border-radius:20px; padding:.3rem .8rem; font-size:.78rem; color:#94a3b8; }

  .btn-nuevo { display:inline-flex; align-items:center; gap:.5rem; padding:.7rem 1.4rem; background:linear-gradient(135deg,#3b82f6,#8b5cf6); color:#fff; border:none; border-radius:10px; font-family:inherit; font-size:.9rem; font-weight:600; cursor:pointer; text-decoration:none; transition:opacity .2s; }
  .btn-nuevo:hover { opacity:.85; color:#fff; }

  /* Timeline */
  .timeline { position:relative; padding-left:2rem; }
  .timeline::before { content:''; position:absolute; left:.6rem; top:0; bottom:0; width:2px; background:linear-gradient(180deg,#3b82f6,#8b5cf620); border-radius:2px; }

  .tl-item { position:relative; margin-bottom:1.2rem; }
  .tl-dot {
    position:absolute; left:-1.85rem; top:1.2rem;
    width:14px; height:14px; border-radius:50%;
    background:#3b82f6; border:2px solid #0a0e1a;
    z-index:1;
  }
  .tl-dot.latest { background:linear-gradient(135deg,#3b82f6,#8b5cf6); width:18px; height:18px; left:-2rem; box-shadow:0 0 10px #3b82f660; }

  .tl-card { background:#0f172a; border:1px solid #1e2d45; border-radius:14px; padding:1.2rem 1.5rem; transition:border-color .2s; }
  .tl-card:hover { border-color:#3b82f6; }
  .tl-card.latest { border-color:#3b82f640; background:linear-gradient(135deg,#0f172a,#112035); }

  .tl-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:.8rem; flex-wrap:wrap; gap:.5rem; }
  .tl-ver { display:flex; align-items:center; gap:.75rem; }

  .badge { display:inline-block; padding:.25rem .65rem; border-radius:20px; font-size:.78rem; font-weight:600; }
  .badge-v { background:rgba(139,92,246,.15); color:#8b5cf6; font-family:monospace; font-size:.85rem; }
  .badge-latest { background:rgba(59,130,246,.2); color:#3b82f6; font-size:.72rem; }

  .tl-date { font-size:.78rem; color:#64748b; }

  .tl-body { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:.75rem; }
  .tl-info { }
  .tl-key { font-size:.72rem; color:#64748b; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.2rem; }
  .tl-val { font-size:.85rem; font-weight:600; }
  .tl-hash { font-family:monospace; font-size:.75rem; color:#475569; word-break:break-all; }

  .tl-actions { display:flex; gap:.5rem; margin-top:1rem; flex-wrap:wrap; }
  .btn-act { padding:.4rem .9rem; border-radius:8px; border:none; font-size:.78rem; font-weight:600; cursor:pointer; font-family:inherit; text-decoration:none; transition:opacity .2s; }
  .btn-act:hover { opacity:.8; }
  .btn-del { background:rgba(239,68,68,.15); color:#ef4444; }

  /* Empty */
  .empty-state { text-align:center; padding:3rem; color:#64748b; }
</style>

<div class="vv-wrap">
  <?= Html::a('← Volver al historial', ['index'], ['class' => 'vv-back']) ?>

  <!-- Hero -->
  <?php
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
  <div class="hero-card">
    <div class="hero-icon"><?= $icon ?></div>
    <div class="hero-info">
      <div class="hero-name"><?= Html::encode($archivo->nombre) ?></div>
      <div class="hero-meta">
        <span class="meta-pill"><?= count($versiones) ?> versiones</span>
        <span class="meta-pill"><?= strtoupper($ext) ?></span>
        <span class="meta-pill">📅 <?= date('d/m/Y', strtotime($archivo->creado_en)) ?></span>
      </div>
    </div>
    <?= Html::a('➕ Nueva versión', ['create', 'archivo_id' => $archivo->id], ['class' => 'btn-nuevo']) ?>
  </div>

  <!-- Timeline -->
  <?php if (empty($versiones)): ?>
    <div class="empty-state"><p>No hay versiones para este archivo.</p></div>
  <?php else: ?>
  <div class="timeline">
    <?php foreach ($versiones as $i => $v): ?>
      <div class="tl-item">
        <div class="tl-dot <?= $i === 0 ? 'latest' : '' ?>"></div>
        <div class="tl-card <?= $i === 0 ? 'latest' : '' ?>">
          <div class="tl-header">
            <div class="tl-ver">
              <span class="badge badge-v">v<?= $v->numero_version ?></span>
              <?php if ($i === 0): ?>
                <span class="badge badge-latest">⭐ Versión actual</span>
              <?php endif; ?>
            </div>
            <span class="tl-date"><?= date('d/m/Y H:i', strtotime($v->creado_en)) ?></span>
          </div>
          <div class="tl-body">
            <div class="tl-info">
              <div class="tl-key">Tamaño</div>
              <div class="tl-val"><?= $v->getTamanoFormateado() ?></div>
            </div>
            <div class="tl-info">
              <div class="tl-key">Ruta</div>
              <div class="tl-val" style="font-size:.78rem;color:#64748b;"><?= Html::encode($v->ruta_storage) ?></div>
            </div>
            <div class="tl-info" style="grid-column:1/-1;">
              <div class="tl-key">Hash SHA-256</div>
              <div class="tl-hash"><?= $v->hash_sha256 ?></div>
            </div>
          </div>
          <?php if ($i !== 0): ?>
          <div class="tl-actions">
            <?= Html::a('🗑️ Eliminar versión', ['delete', 'id' => $v->id], [
              'class'        => 'btn-act btn-del',
              'data-method'  => 'post',
              'data-confirm' => '¿Eliminar la versión ' . $v->numero_version . '? Esta acción no se puede deshacer.',
            ]) ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div>