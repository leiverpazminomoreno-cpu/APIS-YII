<?php
/** @var yii\web\View $this */
/** @var app\models\Usuario $model */

use yii\helpers\Html;

$this->title = Html::encode($model->nombre);
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");

$badge = $model->getRolBadge();
$pct   = $model->getPorcentajeUso();
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  .uv-wrap {
    font-family: 'Sora', sans-serif;
    background: #0a0e1a;
    min-height: 100vh;
    padding: 2rem;
    color: #e2e8f0;
  }

  .uv-back {
    display: inline-flex; align-items: center; gap: .4rem;
    color: #64748b; text-decoration: none; font-size: .85rem;
    margin-bottom: 1.5rem;
  }
  .uv-back:hover { color: #3b82f6; }

  /* ── Hero card ── */
  .hero-card {
    background: linear-gradient(135deg, #0f172a, #1e2d45);
    border: 1px solid #1e2d45;
    border-radius: 20px;
    padding: 2.5rem;
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
  }
  .hero-avatar {
    width: 90px; height: 90px; border-radius: 50%;
    background: linear-gradient(135deg,#3b82f6,#8b5cf6);
    display: flex; align-items: center; justify-content: center;
    font-size: 2.5rem; font-weight: 700; color: #fff; flex-shrink: 0;
  }
  .hero-info { flex: 1; }
  .hero-name { font-size: 1.6rem; font-weight: 700; margin-bottom: .4rem; }
  .hero-email { color: #64748b; font-size: .9rem; margin-bottom: .8rem; }
  .hero-badges { display: flex; gap: .6rem; flex-wrap: wrap; }

  .badge {
    display: inline-block; padding: .3rem .8rem;
    border-radius: 20px; font-size: .78rem; font-weight: 600;
  }

  .hero-actions { display: flex; gap: .75rem; flex-wrap: wrap; align-items: flex-start; }
  .btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .65rem 1.2rem; border-radius: 10px; border: none;
    font-family: inherit; font-size: .85rem; font-weight: 600;
    cursor: pointer; text-decoration: none; transition: opacity .2s;
  }
  .btn:hover { opacity: .8; }
  .btn-edit { background: rgba(245,158,11,.15); color: #f59e0b; }
  .btn-del  { background: rgba(239,68,68,.15);  color: #ef4444; }

  /* ── Grid de info ── */
  .info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.2rem;
    margin-bottom: 1.5rem;
  }
  .info-card {
    background: #0f172a;
    border: 1px solid #1e2d45;
    border-radius: 16px;
    padding: 1.5rem;
  }
  .info-card-title {
    font-size: .72rem; text-transform: uppercase;
    letter-spacing: .07em; color: #64748b;
    margin-bottom: 1.2rem; padding-bottom: .6rem;
    border-bottom: 1px solid #1e2d45;
  }
  .info-row { display: flex; justify-content: space-between; align-items: center; padding: .5rem 0; }
  .info-row:not(:last-child) { border-bottom: 1px solid #1e2d4530; }
  .info-key { font-size: .82rem; color: #64748b; }
  .info-val { font-size: .88rem; font-weight: 600; }

  /* ── Barra de almacenamiento ── */
  .storage-card {
    background: #0f172a;
    border: 1px solid #1e2d45;
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
  }
  .storage-header { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem; }
  .storage-title { font-size: .72rem; text-transform: uppercase; letter-spacing: .07em; color: #64748b; }
  .storage-pct   { font-size: 1.4rem; font-weight: 700; color: #3b82f6; }
  .storage-bar   { height: 10px; background: #1e2d45; border-radius: 5px; overflow: hidden; margin-bottom: .75rem; }
  .storage-fill  { height: 100%; border-radius: 5px; background: linear-gradient(90deg,#3b82f6,#8b5cf6); }
  .storage-labels { display: flex; justify-content: space-between; font-size: .78rem; color: #64748b; }
</style>

<div class="uv-wrap">

  <?= Html::a('← Volver a usuarios', ['index'], ['class' => 'uv-back']) ?>

  <!-- Hero -->
  <div class="hero-card">
    <div class="hero-avatar" style="overflow:hidden;"><?php if (!empty($model->foto) && file_exists(Yii::getAlias("@webroot/") . $model->foto)): ?><img src="/<?= Html::encode($model->foto) ?>" style="width:100%;height:100%;object-fit:cover;"><? php else: ?><?= strtoupper(substr($model->nombre, 0, 1)) ?><?php endif; ?></div>
    <div class="hero-info">
      <div class="hero-name"><?= Html::encode($model->nombre) ?></div>
      <div class="hero-email"><?= Html::encode($model->email) ?></div>
      <div class="hero-badges">
        <span class="badge" style="background:<?= $badge['color'] ?>22; color:<?= $badge['color'] ?>;"><?= $badge['label'] ?></span>
        <span class="badge" style="<?= $model->activo ? 'background:rgba(16,185,129,.15);color:#10b981' : 'background:rgba(239,68,68,.15);color:#ef4444' ?>">
          <?= $model->activo ? '🟢 Activo' : '🔴 Inactivo' ?>
        </span>
      </div>
    </div>
    <div class="hero-actions">
      <?php if(Yii::$app->user->identity->canEdit()): ?><?php if(Yii::$app->user->identity->canEdit()): ?><?= Html::a('✏️ Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-edit']) ?><?php endif; ?><?php endif; ?>
      <?= Html::a('🗑️ Eliminar', ['delete', 'id' => $model->id], [
        'class'        => 'btn btn-del',
        'data-method'  => 'post',
        'data-confirm' => '¿Eliminar permanentemente a ' . Html::encode($model->nombre) . '?',
      ]) ?>
    </div>
  </div>

  <!-- Almacenamiento -->
  <div class="storage-card">
    <div class="storage-header">
      <span class="storage-title">☁️ Almacenamiento</span>
      <span class="storage-pct"><?= $pct ?>%</span>
    </div>
    <div class="storage-bar">
      <div class="storage-fill" style="width:<?= min($pct,100) ?>%"></div>
    </div>
    <div class="storage-labels">
      <span><?= $model->getUsadoFormateado() ?> usado</span>
      <span><?= $model->getCuotaFormateada() ?> total</span>
    </div>
  </div>

  <!-- Info -->
  <div class="info-grid">
    <div class="info-card">
      <div class="info-card-title">📋 Información de cuenta</div>
      <div class="info-row">
        <span class="info-key">ID</span>
        <span class="info-val">#<?= $model->id ?></span>
      </div>
      <div class="info-row">
        <span class="info-key">Creado</span>
        <span class="info-val"><?= date('d/m/Y H:i', strtotime($model->creado_en)) ?></span>
      </div>
      <div class="info-row">
        <span class="info-key">Último acceso</span>
        <span class="info-val"><?= $model->ultimo_acceso ? date('d/m/Y H:i', strtotime($model->ultimo_acceso)) : '—' ?></span>
      </div>
    </div>
    <div class="info-card">
      <div class="info-card-title">🔐 Permisos</div>
      <div class="info-row">
        <span class="info-key">Rol</span>
        <span class="info-val"><?= $badge['label'] ?></span>
      </div>
      <div class="info-row">
        <span class="info-key">Cuota asignada</span>
        <span class="info-val"><?= $model->getCuotaFormateada() ?></span>
      </div>
      <div class="info-row">
        <span class="info-key">Estado</span>
        <span class="info-val"><?= $model->activo ? 'Activo' : 'Inactivo' ?></span>
      </div>
    </div>
  </div>

</div>