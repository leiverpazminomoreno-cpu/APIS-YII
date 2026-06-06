<?php
/** @var yii\web\View $this */
/** @var app\models\Actividad[] $actividades */
/** @var array $stats */
use yii\helpers\Html;
$this->title = 'Actividad';
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
// Mapa de stats
$statsMap = [];
foreach($stats as $s) $statsMap[$s['accion']] = $s['total'];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.ac-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.ac-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;}
.ac-title{font-size:1.8rem;font-weight:700;}
.ac-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-s{background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.btn-clear{display:inline-flex;align-items:center;gap:.5rem;padding:.7rem 1.4rem;background:rgba(239,68,68,.15);color:#ef4444;border:1px solid #ef444440;border-radius:10px;font-family:inherit;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;transition:opacity .2s;}
.btn-clear:hover{opacity:.8;color:#ef4444;}
/* Stats acciones */
.ac-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:.75rem;margin-bottom:2rem;}
.stat-pill{background:#0f172a;border:1px solid #1e2d45;border-radius:12px;padding:.9rem;text-align:center;}
.stat-icon{font-size:1.4rem;margin-bottom:.3rem;}
.stat-num{font-size:1.3rem;font-weight:700;color:#3b82f6;}
.stat-lbl{font-size:.7rem;color:#64748b;margin-top:.2rem;}
/* Timeline */
.ac-timeline{display:flex;flex-direction:column;gap:.6rem;}
.ac-item{display:flex;align-items:flex-start;gap:1rem;background:#0f172a;border:1px solid #1e2d45;border-radius:12px;padding:1rem 1.2rem;transition:border-color .2s;}
.ac-item:hover{border-color:#1e3a5f;}
.ac-badge{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
.ac-body{flex:1;}
.ac-row{display:flex;align-items:center;justify-content:space-between;gap:.5rem;flex-wrap:wrap;}
.ac-accion{font-weight:600;font-size:.9rem;}
.ac-fecha{font-size:.75rem;color:#64748b;}
.ac-sub{font-size:.78rem;color:#64748b;margin-top:.25rem;}
.ac-ip{font-family:monospace;font-size:.72rem;color:#334155;}
/* Empty */
.empty-state{text-align:center;padding:3rem;color:#64748b;}
</style>
<div class="ac-wrap">
  <?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert-s"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <div class="ac-header">
    <div class="ac-title">📋 <span>Actividad</span> del sistema</div>
    <?= Html::a('🧹 Limpiar historial', ['clear'], [
      'class' => 'btn-clear',
      'data-method' => 'post',
      'data-confirm' => '¿Limpiar todo el historial de actividad?'
    ]) ?>
  </div>

  <!-- Stats por acción -->
  <?php
  $accionesInfo = [
    'subida'           => ['📤','Subidas'],
    'descarga'         => ['📥','Descargas'],
    'visualizacion'    => ['👁️','Vistas'],
    'edicion'          => ['✏️','Ediciones'],
    'eliminacion'      => ['🗑️','Eliminados'],
    'restauracion'     => ['♻️','Restaurados'],
    'compartido'       => ['🔗','Compartidos'],
    'permiso_revocado' => ['🔒','Revocados'],
  ];
  ?>
  <div class="ac-stats">
    <?php foreach($accionesInfo as $key => $info): ?>
      <div class="stat-pill">
        <div class="stat-icon"><?= $info[0] ?></div>
        <div class="stat-num"><?= $statsMap[$key] ?? 0 ?></div>
        <div class="stat-lbl"><?= $info[1] ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Lista de actividades -->
  <?php if(empty($actividades)): ?>
    <div class="empty-state"><p style="font-size:2rem;margin-bottom:1rem;">📋</p><p>No hay actividad registrada aún.</p></div>
  <?php else: ?>
  <div class="ac-timeline">
    <?php foreach($actividades as $a): $badge = $a->getAccionBadge(); ?>
      <div class="ac-item">
        <div class="ac-badge" style="background:<?= $badge['bg'] ?>;color:<?= $badge['color'] ?>;">
          <?= $badge['icon'] ?>
        </div>
        <div class="ac-body">
          <div class="ac-row">
            <span class="ac-accion" style="color:<?= $badge['color'] ?>;"><?= ucfirst($a->accion) ?></span>
            <span class="ac-fecha"><?= date('d/m/Y H:i', strtotime($a->fecha)) ?></span>
          </div>
          <div class="ac-sub">
            <?php if($a->archivo): ?>
              📄 <?= Html::encode($a->archivo->nombre) ?>
            <?php else: ?>
              <span style="color:#334155;">Archivo no disponible</span>
            <?php endif; ?>
            <?php if($a->ip_address): ?>
              &nbsp;·&nbsp; <span class="ac-ip"><?= Html::encode($a->ip_address) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>