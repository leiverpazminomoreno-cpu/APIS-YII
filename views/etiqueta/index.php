<?php
/** @var yii\web\View $this */
/** @var app\models\Etiqueta[] $etiquetas */
use yii\helpers\Html;
$this->title = 'Etiquetas';
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.et-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.et-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;}
.et-title{font-size:1.8rem;font-weight:700;}
.et-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-success{background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.btn-nuevo{display:inline-flex;align-items:center;gap:.5rem;padding:.7rem 1.4rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;transition:opacity .2s;}
.btn-nuevo:hover{opacity:.85;color:#fff;}
.et-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;}
.et-card{background:#0f172a;border:1px solid #1e2d45;border-radius:14px;padding:1.2rem;transition:all .2s;}
.et-card:hover{transform:translateY(-2px);}
.et-top{display:flex;align-items:center;gap:.75rem;margin-bottom:.8rem;}
.et-dot{width:18px;height:18px;border-radius:50%;flex-shrink:0;}
.et-name{font-weight:700;font-size:1rem;}
.et-count{font-size:.78rem;color:#64748b;}
.et-actions{display:flex;gap:.5rem;margin-top:.8rem;}
.btn-act{padding:.4rem .8rem;border-radius:8px;border:none;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;text-decoration:none;transition:opacity .2s;}
.btn-act:hover{opacity:.8;}
.btn-edit{background:rgba(245,158,11,.15);color:#f59e0b;}
.btn-del{background:rgba(239,68,68,.15);color:#ef4444;}
.empty-state{text-align:center;padding:3rem;color:#64748b;}
</style>
<div class="et-wrap">
  <?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert-success"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <div class="et-header">
    <div class="et-title">🏷️ <span>Etiquetas</span></div>
    <?= Html::a('➕ Nueva etiqueta', ['create'], ['class' => 'btn-nuevo']) ?>
  </div>
  <?php if(empty($etiquetas)): ?>
    <div class="empty-state"><p style="font-size:2rem;margin-bottom:1rem;">🏷️</p><p>No hay etiquetas aún.</p></div>
  <?php else: ?>
  <div class="et-grid">
    <?php foreach($etiquetas as $e): ?>
      <div class="et-card" style="border-left:4px solid <?= Html::encode($e->color) ?>;">
        <div class="et-top">
          <div class="et-dot" style="background:<?= Html::encode($e->color) ?>;"></div>
          <span class="et-name"><?= Html::encode($e->nombre) ?></span>
        </div>
        <div class="et-count"><?= $e->getTotalArchivos() ?> archivos etiquetados</div>
        <?php if($e->getTotalArchivos() > 0): ?>
        <div style="margin-top:.5rem;">
          <?php foreach($e->archivos as $a): ?>
            <div style="font-size:.75rem;color:#94a3b8;padding:.2rem 0;border-top:1px solid #1e2d4530;">
              📄 <?= Html::encode($a->nombre) ?>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="et-actions">
          <?php if(Yii::$app->user->identity->canEdit()): ?><?= Html::a('Editar',   ['update', 'id' => $e->id], ['class' => 'btn-act btn-edit']) ?><?php endif; ?>
          <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->canDelete()): ?>
          <form method="post" action="<?= \yii\helpers\Url::to(['delete', 'id' => $e->id]) ?>" style="display:inline;">
            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
            <button type="submit" class="btn-act btn-del" onclick="return confirm('¿Eliminar etiqueta?')">Eliminar</button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>