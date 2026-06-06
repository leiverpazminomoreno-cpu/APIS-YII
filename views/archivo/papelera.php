<?php
/** @var yii\web\View $this */
/** @var app\models\Archivo[] $archivos */
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Papelera';
$this->params['breadcrumbs'][] = ['label' => 'Archivos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.pp-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.pp-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;}
.pp-title{font-size:1.8rem;font-weight:700;}
.pp-title span{background:linear-gradient(135deg,#ef4444,#f59e0b);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-s{background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.btn-back{display:inline-flex;align-items:center;gap:.5rem;padding:.7rem 1.4rem;background:#1e2d45;color:#e2e8f0;border:none;border-radius:10px;font-family:inherit;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;transition:opacity .2s;}
.btn-back:hover{opacity:.85;color:#e2e8f0;}
.pp-table-wrap{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;overflow:hidden;}
table{width:100%;border-collapse:collapse;}
thead{background:#1e2d45;}
th{padding:1rem 1.2rem;text-align:left;font-size:.78rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;}
td{padding:.9rem 1.2rem;border-bottom:1px solid #1e2d45;font-size:.88rem;vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(239,68,68,.03);}
.btn-act{padding:.4rem .8rem;border-radius:8px;border:none;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;text-decoration:none;transition:opacity .2s;display:inline-block;}
.btn-act:hover{opacity:.8;}
.btn-restore{background:rgba(16,185,129,.15);color:#10b981;}
.btn-del-form{background:none;border:none;padding:.4rem .8rem;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;background:rgba(239,68,68,.15);color:#ef4444;}
.empty-state{text-align:center;padding:3rem;color:#64748b;}
</style>
<div class="pp-wrap">
  <?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert-s"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <div class="pp-header">
    <div class="pp-title">🗑️ <span>Papelera</span></div>
    <?= Html::a('← Volver a Archivos', ['index'], ['class' => 'btn-back']) ?>
  </div>
  <div class="pp-table-wrap">
    <?php if(empty($archivos)): ?>
      <div class="empty-state"><p style="font-size:2rem;margin-bottom:1rem;">✅</p><p>La papelera está vacía.</p></div>
    <?php else: ?>
    <table>
      <thead><tr><th>Archivo</th><th>Tamaño</th><th>Eliminado</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach($archivos as $a): ?>
        <tr>
          <td><?= Html::encode($a->nombre) ?></td>
          <td><?= $a->getTamanoFormateado() ?></td>
          <td style="color:#64748b;font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($a->modificado_en)) ?></td>
          <td>
            <form method="post" action="<?= Url::to(['/archivo/restaurar', 'id' => $a->id]) ?>" style="display:inline;">
              <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
              <button type="submit" class="btn-act btn-restore">♻️ Restaurar</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>