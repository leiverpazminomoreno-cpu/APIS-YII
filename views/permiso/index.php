<?php
/** @var yii\web\View $this */
/** @var app\models\Permiso[] $permisos */
use yii\helpers\Html;
$this->title = 'Permisos';
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.pm-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.pm-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;}
.pm-title{font-size:1.8rem;font-weight:700;}
.pm-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-s{background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.btn-nuevo{display:inline-flex;align-items:center;gap:.5rem;padding:.7rem 1.4rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;transition:opacity .2s;}
.btn-nuevo:hover{opacity:.85;color:#fff;}
.pm-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1rem;margin-bottom:2rem;}
.stat-card{background:#0f172a;border:1px solid #1e2d45;border-radius:12px;padding:1.2rem;text-align:center;}
.stat-num{font-size:1.8rem;font-weight:700;color:#3b82f6;}
.stat-lbl{font-size:.75rem;color:#64748b;margin-top:.3rem;}
.pm-table-wrap{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;overflow:hidden;}
table{width:100%;border-collapse:collapse;}
thead{background:#1e2d45;}
th{padding:1rem 1.2rem;text-align:left;font-size:.78rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;}
td{padding:.9rem 1.2rem;border-bottom:1px solid #1e2d45;font-size:.88rem;vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(59,130,246,.05);}
.badge{display:inline-block;padding:.25rem .65rem;border-radius:20px;font-size:.75rem;font-weight:600;}
.actions{display:flex;gap:.5rem;}
.btn-act{padding:.4rem .8rem;border-radius:8px;border:none;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;text-decoration:none;transition:opacity .2s;}
.btn-act:hover{opacity:.8;}
.btn-edit{background:rgba(245,158,11,.15);color:#f59e0b;}
.btn-del{background:rgba(239,68,68,.15);color:#ef4444;}
.empty-state{text-align:center;padding:3rem;color:#64748b;}
.expired{opacity:.5;}
</style>
<div class="pm-wrap">
  <?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert-s"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <div class="pm-header">
    <div class="pm-title">🔒 <span>Permisos</span></div>
    <?= Html::a('➕ Nuevo permiso', ['create'], ['class' => 'btn-nuevo']) ?>
  </div>
  <?php
    $total    = count($permisos);
    $activos  = count(array_filter($permisos, fn($p) => !$p->isExpirado()));
    $expirados= $total - $activos;
  ?>
  <div class="pm-stats">
    <div class="stat-card"><div class="stat-num"><?= $total ?></div><div class="stat-lbl">Total permisos</div></div>
    <div class="stat-card"><div class="stat-num"><?= $activos ?></div><div class="stat-lbl">Activos</div></div>
    <div class="stat-card"><div class="stat-num"><?= $expirados ?></div><div class="stat-lbl">Expirados</div></div>
  </div>
  <div class="pm-table-wrap">
    <?php if(empty($permisos)): ?>
      <div class="empty-state"><p style="font-size:2rem;margin-bottom:1rem;">🔒</p><p>No hay permisos otorgados aún.</p></div>
    <?php else: ?>
    <table>
      <thead>
        <tr><th>Archivo</th><th>Usuario</th><th>Nivel</th><th>Expira</th><th>Otorgado</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach($permisos as $p): $badge = $p->getNivelBadge(); ?>
          <tr class="<?= $p->isExpirado() ? 'expired' : '' ?>">
            <td><?= Html::encode($p->archivo->nombre ?? '—') ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:.6rem;">
                <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;">
                  <?= strtoupper(substr($p->usuario->nombre ?? '?', 0, 1)) ?>
                </div>
                <span><?= Html::encode($p->usuario->nombre ?? '—') ?></span>
              </div>
            </td>
            <td><span class="badge" style="background:<?= $badge['bg'] ?>;color:<?= $badge['color'] ?>;"><?= $badge['label'] ?></span></td>
            <td style="color:#64748b;font-size:.8rem;">
              <?php if($p->expira_en): ?>
                <?= $p->isExpirado() ? '⚠️ ' : '' ?><?= date('d/m/Y', strtotime($p->expira_en)) ?>
              <?php else: echo '<span style="color:#10b981;">Sin límite</span>'; endif; ?>
            </td>
            <td style="color:#64748b;font-size:.8rem;"><?= date('d/m/Y', strtotime($p->otorgado_en)) ?></td>
            <td>
              <div class="actions">
                <?= Html::a('Editar',   ['update', 'id' => $p->id], ['class' => 'btn-act btn-edit']) ?>
                <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->canDelete()): ?>
                <form method="post" action="<?= \yii\helpers\Url::to(['delete', 'id' => $p->id]) ?>" style="display:inline;">
                  <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                  <button type="submit" class="btn-act btn-del" onclick="return confirm('¿Revocar este permiso?')">Revocar</button>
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