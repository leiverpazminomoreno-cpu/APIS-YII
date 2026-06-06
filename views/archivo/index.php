<?php
/** @var yii\web\View $this */
/** @var app\models\Archivo[] $archivos */
/** @var app\models\Etiqueta[] $etiquetas */
use yii\helpers\Html;
use yii\helpers\Url;
$this->title = 'Archivos';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
$canDelete = !Yii::$app->user->isGuest && Yii::$app->user->identity->canDelete();
$canEdit   = !Yii::$app->user->isGuest && Yii::$app->user->identity->canEdit();
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.af-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.af-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;}
.af-title{font-size:1.8rem;font-weight:700;}
.af-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-s{background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.alert-e{background:rgba(239,68,68,.15);border:1px solid #ef4444;color:#fca5a5;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.btn-nuevo{display:inline-flex;align-items:center;gap:.5rem;padding:.7rem 1.4rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none;transition:opacity .2s;}
.btn-nuevo:hover{opacity:.85;color:#fff;}
.af-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1rem;margin-bottom:2rem;}
.stat-card{background:#0f172a;border:1px solid #1e2d45;border-radius:12px;padding:1.2rem;text-align:center;}
.stat-num{font-size:1.8rem;font-weight:700;color:#3b82f6;}
.stat-lbl{font-size:.75rem;color:#64748b;margin-top:.3rem;}
.af-table-wrap{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;overflow:hidden;}
table{width:100%;border-collapse:collapse;}
thead{background:#1e2d45;}
th{padding:1rem 1.2rem;text-align:left;font-size:.78rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;}
td{padding:.9rem 1.2rem;border-bottom:1px solid #1e2d45;font-size:.88rem;vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(59,130,246,.05);}
.file-cell{display:flex;align-items:center;gap:.75rem;}
.file-icon{font-size:1.5rem;}
.file-name{font-weight:600;font-size:.88rem;}
.file-meta{font-size:.75rem;color:#64748b;}
.badge{display:inline-flex;align-items:center;gap:.35rem;padding:.25rem .65rem;border-radius:20px;font-size:.75rem;font-weight:600;}
.badge-priv{background:rgba(239,68,68,.15);color:#ef4444;}
.badge-pub{background:rgba(16,185,129,.15);color:#10b981;}
.et-dot{width:8px;height:8px;border-radius:50%;}
.actions{display:flex;gap:.4rem;flex-wrap:wrap;align-items:center;}
.btn-act{padding:.4rem .8rem;border-radius:8px;border:none;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;text-decoration:none;transition:opacity .2s;display:inline-block;}
.btn-act:hover{opacity:.8;}
.btn-view{background:rgba(59,130,246,.15);color:#3b82f6;}
.btn-edit{background:rgba(245,158,11,.15);color:#f59e0b;}
.btn-dl{background:rgba(16,185,129,.15);color:#10b981;}
.btn-del{background:rgba(239,68,68,.15);color:#ef4444;}
.btn-del-form{background:none;border:none;padding:.4rem .8rem;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;background:rgba(239,68,68,.15);color:#ef4444;transition:opacity .2s;}
.btn-del-form:hover{opacity:.8;}
.empty-state{text-align:center;padding:3rem;color:#64748b;}
</style>

<div class="af-wrap">
  <?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert-s"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <?php if(Yii::$app->session->hasFlash('error')): ?>
    <div class="alert-e"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <div class="af-header">
    <div class="af-title">📄 <span>Archivos</span></div>
    <?php if(Yii::$app->user->identity->canCreate()): ?>
      <?= Html::a('📤 Subir archivo', ['create'], ['class' => 'btn-nuevo']) ?>
    <?php endif; ?>
  </div>

  <?php
    $total  = count($archivos);
    $imgs   = count(array_filter($archivos, fn($a) => in_array(strtolower(pathinfo($a->nombre, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp'])));
    $privados = count(array_filter($archivos, fn($a) => $a->privado));
    $tamano = array_sum(array_map(fn($a) => $a->tamano_bytes, $archivos));
    $tamFmt = $tamano >= 1073741824 ? round($tamano/1073741824,1).' GB' : round($tamano/1048576,1).' MB';
  ?>
  <div class="af-stats">
    <div class="stat-card"><div class="stat-num"><?= $total ?></div><div class="stat-lbl">Total archivos</div></div>
    <div class="stat-card"><div class="stat-num"><?= $imgs ?></div><div class="stat-lbl">Imágenes</div></div>
    <div class="stat-card"><div class="stat-num"><?= $privados ?></div><div class="stat-lbl">Privados</div></div>
    <div class="stat-card"><div class="stat-num"><?= $tamFmt ?></div><div class="stat-lbl">Espacio usado</div></div>
  </div>

  <div class="af-table-wrap">
    <?php if(empty($archivos)): ?>
      <div class="empty-state"><p style="font-size:2rem;margin-bottom:1rem;">📄</p><p>No hay archivos aún.</p></div>
    <?php else: ?>
    <table>
      <thead>
        <tr><th>Archivo</th><th>Tipo</th><th>Tamaño</th><th>Etiquetas</th><th>Visibilidad</th><th>Fecha</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php foreach($archivos as $a):
          $ext  = strtolower(pathinfo($a->nombre, PATHINFO_EXTENSION));
          $icon = match(true){
            in_array($ext,['jpg','jpeg','png','gif','webp']) => '🖼️',
            in_array($ext,['pdf']) => '📕',
            in_array($ext,['xlsx','xls','csv']) => '📊',
            in_array($ext,['docx','doc']) => '📝',
            in_array($ext,['zip','rar','7z']) => '📦',
            in_array($ext,['mp4','avi','mov']) => '🎬',
            in_array($ext,['mp3','wav']) => '🎵',
            default => '📄'
          };
        ?>
        <tr>
          <td>
            <div class="file-cell">
              <?php if(in_array($ext,['jpg','jpeg','png','gif','webp']) && file_exists(Yii::getAlias('@webroot/').$a->ruta_storage)): ?>
                <img src="/<?= Html::encode($a->ruta_storage) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
              <?php else: ?>
                <span class="file-icon"><?= $icon ?></span>
              <?php endif; ?>
              <div>
                <div class="file-name"><?= Html::encode($a->nombre) ?></div>
                <div class="file-meta"><?= $a->carpeta ? '📁 '.$a->carpeta->nombre : '— raíz' ?></div>
              </div>
            </div>
          </td>
          <td style="color:#64748b;font-size:.78rem;"><?= strtoupper($ext) ?></td>
          <td style="font-size:.82rem;"><?= $a->getTamanoFormateado() ?></td>
          <td>
            <?php foreach($a->etiquetas as $et): ?>
              <span class="badge" style="background:<?= $et->color ?>22;color:<?= $et->color ?>;">
                <span class="et-dot" style="background:<?= $et->color ?>;"></span>
                <?= Html::encode($et->nombre) ?>
              </span>
            <?php endforeach; ?>
          </td>
          <td>
            <span class="badge <?= $a->privado ? 'badge-priv' : 'badge-pub' ?>">
              <?= $a->privado ? '🔒 Privado' : '🌐 Público' ?>
            </span>
          </td>
          <td style="color:#64748b;font-size:.8rem;"><?= date('d/m/Y', strtotime($a->creado_en)) ?></td>
          <td>
            <div class="actions">
              <?= Html::a('Ver',     ['/archivo/view',     'id' => $a->id], ['class' => 'btn-act btn-view']) ?>
              <?= Html::a('⬇️',      ['/archivo/download', 'id' => $a->id], ['class' => 'btn-act btn-dl', 'title' => 'Descargar']) ?>
              <?php if($canEdit): ?>
                <?php if(Yii::$app->user->identity->canEdit()): ?><?php if(Yii::$app->user->identity->canEdit()): ?><?= Html::a('✏️', ['/archivo/update', 'id' => $a->id], ['class' => 'btn-act btn-edit', 'title' => 'Editar']) ?><?php endif; ?><?php endif; ?>
              <?php endif; ?>
              <?php if($canDelete): ?>
                <form method="post" action="<?= Url::to(['/archivo/delete', 'id' => $a->id]) ?>" style="display:inline;">
                  <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                  <button type="submit" class="btn-del-form" onclick="return confirm('¿Eliminar <?= Html::encode($a->nombre) ?>?')">🗑️</button>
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