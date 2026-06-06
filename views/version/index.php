<?php
/** @var yii\web\View $this */
/** @var app\models\Version[] $versiones */

use yii\helpers\Html;

$this->title = 'Historial de versiones';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

  .vx-wrap { font-family:'Sora',sans-serif; background:#0a0e1a; min-height:100vh; padding:2rem; color:#e2e8f0; }

  .vx-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem; flex-wrap:wrap; gap:1rem; }
  .vx-title  { font-size:1.8rem; font-weight:700; }
  .vx-title span { background:linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }

  /* Stats */
  .vx-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:1rem; margin-bottom:2rem; }
  .stat-card { background:#0f172a; border:1px solid #1e2d45; border-radius:12px; padding:1.2rem; text-align:center; }
  .stat-num  { font-size:1.8rem; font-weight:700; color:#3b82f6; }
  .stat-lbl  { font-size:.75rem; color:#64748b; margin-top:.3rem; }

  /* Tabla */
  .vx-table-wrap { background:#0f172a; border:1px solid #1e2d45; border-radius:16px; overflow:hidden; }
  table { width:100%; border-collapse:collapse; }
  thead { background:#1e2d45; }
  th { padding:1rem 1.2rem; text-align:left; font-size:.78rem; color:#94a3b8; text-transform:uppercase; letter-spacing:.05em; }
  td { padding:.9rem 1.2rem; border-bottom:1px solid #1e2d45; font-size:.88rem; vertical-align:middle; }
  tr:last-child td { border-bottom:none; }
  tr:hover td { background:rgba(59,130,246,.05); }

  /* Badges */
  .badge { display:inline-block; padding:.25rem .65rem; border-radius:20px; font-size:.75rem; font-weight:600; }
  .badge-v { background:rgba(139,92,246,.15); color:#8b5cf6; font-family:monospace; }

  /* Hash */
  .hash { font-family:monospace; font-size:.72rem; color:#475569; }

  /* Archivo cell */
  .archivo-cell { display:flex; align-items:center; gap:.6rem; }
  .archivo-icon { font-size:1.3rem; }
  .archivo-name { font-weight:600; font-size:.88rem; }
  .archivo-sub  { font-size:.75rem; color:#64748b; }

  /* Acciones */
  .actions { display:flex; gap:.5rem; }
  .btn-act { padding:.4rem .8rem; border-radius:8px; border:none; font-size:.78rem; font-weight:600; cursor:pointer; font-family:inherit; text-decoration:none; transition:opacity .2s; }
  .btn-act:hover { opacity:.8; }
  .btn-view { background:rgba(59,130,246,.15); color:#3b82f6; }
  .btn-del  { background:rgba(239,68,68,.15);  color:#ef4444; }

  /* Empty */
  .empty-state { text-align:center; padding:3rem; color:#64748b; }
  .empty-state .icon { font-size:3rem; margin-bottom:1rem; }
</style>

<div class="vx-wrap">

  <?php if (Yii::$app->session->hasFlash('success')): ?>
    <div style="background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;">
      <?= Yii::$app->session->getFlash('success') ?>
    </div>
  <?php endif; ?>

  <div class="vx-header">
    <div class="vx-title">🕓 Historial de <span>Versiones</span></div>
  </div>

  <!-- Stats -->
  <?php
    $totalVersiones = count($versiones);
    $archivosUnicos = count(array_unique(array_map(fn($v) => $v->archivo_id, $versiones)));
    $tamanoTotal    = array_sum(array_map(fn($v) => $v->tamano_bytes, $versiones));
    $tamanoFmt      = $tamanoTotal >= 1073741824
      ? round($tamanoTotal/1073741824,2).' GB'
      : round($tamanoTotal/1048576,2).' MB';
  ?>
  <div class="vx-stats">
    <div class="stat-card"><div class="stat-num"><?= $totalVersiones ?></div><div class="stat-lbl">Total versiones</div></div>
    <div class="stat-card"><div class="stat-num"><?= $archivosUnicos ?></div><div class="stat-lbl">Archivos con versiones</div></div>
    <div class="stat-card"><div class="stat-num"><?= $tamanoFmt ?></div><div class="stat-lbl">Espacio total</div></div>
  </div>

  <!-- Tabla -->
  <div class="vx-table-wrap">
    <?php if (empty($versiones)): ?>
      <div class="empty-state">
        <div class="icon">🕓</div>
        <p>No hay versiones registradas aún.</p>
      </div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Versión</th>
          <th>Archivo</th>
          <th>Tamaño</th>
          <th>Hash SHA-256</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($versiones as $v): ?>
          <tr>
            <td><span class="badge badge-v">v<?= $v->numero_version ?></span></td>
            <td>
              <div class="archivo-cell">
                <span class="archivo-icon"><?= $v->getIcono() ?></span>
                <div>
                  <div class="archivo-name"><?= Html::encode($v->archivo->nombre ?? 'Archivo eliminado') ?></div>
                  <div class="archivo-sub">ID #<?= $v->archivo_id ?></div>
                </div>
              </div>
            </td>
            <td><?= $v->getTamanoFormateado() ?></td>
            <td><span class="hash"><?= substr($v->hash_sha256, 0, 16) ?>…</span></td>
            <td style="color:#64748b;font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($v->creado_en)) ?></td>
            <td>
              <div class="actions">
                <?= Html::a('Ver versiones', ['view', 'archivo_id' => $v->archivo_id], ['class' => 'btn-act btn-view']) ?>
                <?= Html::a('Eliminar', ['delete', 'id' => $v->id], [
                  'class'        => 'btn-act btn-del',
                  'data-method'  => 'post',
                  'data-confirm' => '¿Eliminar la versión ' . $v->numero_version . '?',
                ]) ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>