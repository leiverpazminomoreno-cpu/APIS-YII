<?php
/** @var yii\web\View $this */
/** @var app\models\Usuario[] $usuarios */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Usuarios';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  .ug-wrap {
    font-family: 'Sora', sans-serif;
    background: #0a0e1a;
    min-height: 100vh;
    padding: 2rem;
    color: #e2e8f0;
  }

  /* ── Header ── */
  .ug-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
  }
  .ug-title { font-size: 1.8rem; font-weight: 700; }
  .ug-title span { background: linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

  /* ── Alertas ── */
  .ug-alert {
    padding: .85rem 1.2rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    font-size: .9rem;
  }
  .ug-alert.success { background: rgba(16,185,129,.15); border: 1px solid #10b981; color: #6ee7b7; }
  .ug-alert.error   { background: rgba(239,68,68,.15);  border: 1px solid #ef4444; color: #fca5a5; }

  /* ── Estadísticas ── */
  .ug-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px,1fr));
    gap: 1rem;
    margin-bottom: 2rem;
  }
  .stat-card {
    background: #0f172a;
    border: 1px solid #1e2d45;
    border-radius: 12px;
    padding: 1.2rem;
    text-align: center;
  }
  .stat-num  { font-size: 1.8rem; font-weight: 700; color: #3b82f6; }
  .stat-lbl  { font-size: .75rem; color: #64748b; margin-top: .3rem; }

  /* ── Botón nuevo ── */
  .btn-nuevo {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .7rem 1.4rem;
    background: linear-gradient(135deg,#3b82f6,#8b5cf6);
    color: #fff; border: none; border-radius: 10px;
    font-family: inherit; font-size: .9rem; font-weight: 600;
    cursor: pointer; text-decoration: none;
    transition: opacity .2s;
  }
  .btn-nuevo:hover { opacity: .85; color: #fff; }

  /* ── Tabla ── */
  .ug-table-wrap {
    background: #0f172a;
    border: 1px solid #1e2d45;
    border-radius: 16px;
    overflow: hidden;
  }
  table { width: 100%; border-collapse: collapse; }
  thead { background: #1e2d45; }
  th { padding: 1rem 1.2rem; text-align: left; font-size: .78rem; color: #94a3b8; text-transform: uppercase; letter-spacing: .05em; }
  td { padding: .9rem 1.2rem; border-bottom: 1px solid #1e2d45; font-size: .88rem; vertical-align: middle; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(59,130,246,.05); }

  /* ── Avatar ── */
  .avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg,#3b82f6,#8b5cf6);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: .9rem; color: #fff; flex-shrink: 0;
  }
  .user-cell { display: flex; align-items: center; gap: .75rem; }
  .user-name  { font-weight: 600; }
  .user-email { font-size: .78rem; color: #64748b; }

  /* ── Badges ── */
  .badge {
    display: inline-block;
    padding: .25rem .65rem;
    border-radius: 20px;
    font-size: .75rem; font-weight: 600;
  }

  /* ── Barra de uso ── */
  .uso-bar-wrap { display: flex; align-items: center; gap: .6rem; }
  .uso-bar { flex: 1; height: 6px; background: #1e2d45; border-radius: 3px; overflow: hidden; }
  .uso-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg,#3b82f6,#8b5cf6); }
  .uso-pct  { font-size: .75rem; color: #94a3b8; width: 38px; text-align: right; }

  /* ── Acciones ── */
  .actions { display: flex; gap: .5rem; }
  .btn-act {
    padding: .4rem .8rem; border-radius: 8px; border: none;
    font-size: .78rem; font-weight: 600; cursor: pointer;
    font-family: inherit; text-decoration: none;
    transition: opacity .2s;
  }
  .btn-act:hover { opacity: .8; }
  .btn-view   { background: rgba(59,130,246,.15); color: #3b82f6; }
  .btn-edit   { background: rgba(245,158,11,.15);  color: #f59e0b; }
  .btn-toggle-on  { background: rgba(16,185,129,.15); color: #10b981; }
  .btn-toggle-off { background: rgba(239,68,68,.15);  color: #ef4444; }
  .btn-del    { background: rgba(239,68,68,.15);  color: #ef4444; }

  /* ── Empty ── */
  .empty-state { text-align: center; padding: 3rem; color: #64748b; }
  .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }
</style>

<div class="ug-wrap">

  <!-- Alertas -->
  <?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="ug-alert success"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="ug-alert error"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <!-- Header -->
  <div class="ug-header">
    <div class="ug-title">👥 <span>Usuarios</span> del sistema</div>
    <?= Html::a('➕ Nuevo usuario', ['create'], ['class' => 'btn-nuevo']) ?>
  </div>

  <!-- Stats -->
  <?php
    $total   = count($usuarios);
    $admins  = count(array_filter($usuarios, fn($u) => $u->rol === 'admin'));
    $activos = count(array_filter($usuarios, fn($u) => $u->activo));
    $operadores= count(array_filter($usuarios, fn($u) => $u->rol === 'operador'));
  ?>
  <div class="ug-stats">
    <div class="stat-card"><div class="stat-num"><?= $total ?></div><div class="stat-lbl">Total usuarios</div></div>
    <div class="stat-card"><div class="stat-num"><?= $activos ?></div><div class="stat-lbl">Activos</div></div>
    <div class="stat-card"><div class="stat-num"><?= $admins ?></div><div class="stat-lbl">Administradores</div></div>
    <div class="stat-card"><div class="stat-num"><?= $operadores ?></div><div class="stat-lbl">Operadores</div></div>
  </div>

  <!-- Tabla -->
  <div class="ug-table-wrap">
    <?php if (empty($usuarios)): ?>
      <div class="empty-state">
        <div class="icon">👤</div>
        <p>No hay usuarios registrados aún.</p>
        <?= Html::a('Crear el primero', ['create'], ['class' => 'btn-nuevo', 'style' => 'margin-top:1rem;display:inline-flex;']) ?>
      </div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Usuario</th>
          <th>Rol</th>
          <th>Almacenamiento</th>
          <th>Estado</th>
          <th>Creado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <?php $badge = $u->getRolBadge(); $pct = $u->getPorcentajeUso(); ?>
          <tr>
            <td>
              <div class="user-cell">
                <div class="avatar" style="overflow:hidden;">
<?php if (!empty($u->foto) && file_exists(Yii::getAlias('@webroot/') . $u->foto)): ?>
  <img src="/<?= Html::encode($u->foto) ?>" style="width:100%;height:100%;object-fit:cover;">
<?php else: ?>
  <?= strtoupper(substr($u->nombre, 0, 1)) ?>
<?php endif; ?>
</div>
                <div>
                  <div class="user-name"><?= Html::encode($u->nombre) ?></div>
                  <div class="user-email"><?= Html::encode($u->email) ?></div>
                </div>
              </div>
            </td>
            <td>
              <span class="badge" style="background:<?= $badge['color'] ?>22; color:<?= $badge['color'] ?>;">
                <?= $badge['label'] ?>
              </span>
            </td>
            <td>
              <div class="uso-bar-wrap">
                <div class="uso-bar"><div class="uso-fill" style="width:<?= min($pct,100) ?>%"></div></div>
                <span class="uso-pct"><?= $pct ?>%</span>
              </div>
              <small style="color:#64748b;font-size:.72rem;"><?= $u->getUsadoFormateado() ?> / <?= $u->getCuotaFormateada() ?></small>
            </td>
            <td>
              <span class="badge" style="<?= $u->activo ? 'background:rgba(16,185,129,.15);color:#10b981' : 'background:rgba(239,68,68,.15);color:#ef4444' ?>">
                <?= $u->activo ? '🟢 Activo' : '🔴 Inactivo' ?>
              </span>
            </td>
            <td style="color:#64748b;font-size:.8rem;"><?= date('d/m/Y', strtotime($u->creado_en)) ?></td>
            <td>
              <div class="actions">
                <?= Html::a('Ver',   ['view',   'id' => $u->id], ['class' => 'btn-act btn-view']) ?>
                <?= Html::a('Editar',['update', 'id' => $u->id], ['class' => 'btn-act btn-edit']) ?>
                <?= Html::a(
                  $u->activo ? 'Desactivar' : 'Activar',
                  ['toggle', 'id' => $u->id],
                  [
                    'class' => 'btn-act ' . ($u->activo ? 'btn-toggle-on' : 'btn-toggle-off'),
                    'data-method' => 'post',
                    'data-confirm' => $u->activo ? '¿Desactivar este usuario?' : '¿Activar este usuario?',
                  ]
                ) ?>
                <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->canDelete()): ?>
                <form method="post" action="<?= \yii\helpers\Url::to(['delete', 'id' => $u->id]) ?>" style="display:inline;">
                  <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                  <button type="submit" class="btn-act btn-del" onclick="return confirm('¿Eliminar a <?= Html::encode($u->nombre) ?>?')">Eliminar</button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>