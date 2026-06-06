<?php
/** @var yii\web\View $this */
/** @var app\models\Carpeta[] $carpetas */

use yii\helpers\Html;

$this->title = 'Carpetas';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");

// Organizar carpetas en árbol
$porPadre = [];
foreach ($carpetas as $c) {
    $porPadre[$c->padre_id ?? 'root'][] = $c;
}
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

  .cf-wrap { font-family:'Sora',sans-serif; background:#0a0e1a; min-height:100vh; padding:2rem; color:#e2e8f0; }

  /* ── Header ── */
  .cf-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem; flex-wrap:wrap; gap:1rem; }
  .cf-title { font-size:1.8rem; font-weight:700; }
  .cf-title span { background:linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }

  /* ── Alertas ── */
  .cf-alert { padding:.85rem 1.2rem; border-radius:10px; margin-bottom:1.5rem; font-size:.9rem; }
  .cf-alert.success { background:rgba(16,185,129,.15); border:1px solid #10b981; color:#6ee7b7; }
  .cf-alert.error   { background:rgba(239,68,68,.15);  border:1px solid #ef4444; color:#fca5a5; }

  /* ── Stats ── */
  .cf-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:1rem; margin-bottom:2rem; }
  .stat-card { background:#0f172a; border:1px solid #1e2d45; border-radius:12px; padding:1.2rem; text-align:center; }
  .stat-num  { font-size:1.8rem; font-weight:700; color:#3b82f6; }
  .stat-lbl  { font-size:.75rem; color:#64748b; margin-top:.3rem; }

  /* ── Layout ── */
  .cf-layout { display:grid; grid-template-columns:320px 1fr; gap:1.5rem; align-items:start; }
  @media(max-width:768px) { .cf-layout { grid-template-columns:1fr; } }

  /* ── Árbol ── */
  .tree-panel { background:#0f172a; border:1px solid #1e2d45; border-radius:16px; overflow:hidden; }
  .tree-header { padding:1rem 1.2rem; background:#1e2d45; font-size:.75rem; text-transform:uppercase; letter-spacing:.06em; color:#94a3b8; }
  .tree-body { padding:.75rem; }

  .tree-node { margin-bottom:.2rem; }
  .tree-item {
    display:flex; align-items:center; gap:.6rem;
    padding:.6rem .8rem; border-radius:10px;
    cursor:pointer; transition:background .15s;
    text-decoration:none; color:#e2e8f0;
  }
  .tree-item:hover { background:rgba(59,130,246,.1); color:#e2e8f0; }
  .tree-item.active { background:rgba(59,130,246,.18); border-left:3px solid #3b82f6; }
  .tree-item-name { flex:1; font-size:.88rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .tree-count { font-size:.72rem; background:#1e2d45; color:#94a3b8; padding:.15rem .5rem; border-radius:10px; }
  .tree-children { padding-left:1.2rem; border-left:1px solid #1e2d4560; margin-left:1rem; margin-top:.2rem; }

  /* ── Tarjetas de carpetas ── */
  .cf-cards { }
  .cf-cards-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem; }
  .cf-cards-title { font-size:1rem; font-weight:600; color:#94a3b8; }

  .cards-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:1rem; }

  .folder-card {
    background:#0f172a; border:1px solid #1e2d45; border-radius:14px;
    padding:1.2rem; transition:all .2s; cursor:pointer;
  }
  .folder-card:hover { border-color:#3b82f6; transform:translateY(-2px); background:#112035; }
  .folder-card-top { display:flex; align-items:center; gap:.75rem; margin-bottom:.8rem; }
  .folder-icon { font-size:2rem; }
  .folder-name { font-weight:600; font-size:.95rem; flex:1; word-break:break-word; }
  .folder-meta { display:flex; justify-content:space-between; font-size:.75rem; color:#64748b; margin-bottom:.8rem; }
  .folder-ruta { font-size:.72rem; color:#334155; font-family:monospace; word-break:break-all; }
  .folder-actions { display:flex; gap:.5rem; margin-top:.8rem; }
  .btn-act {
    padding:.35rem .75rem; border-radius:8px; border:none;
    font-size:.75rem; font-weight:600; cursor:pointer;
    font-family:inherit; text-decoration:none; transition:opacity .2s;
  }
  .btn-act:hover { opacity:.8; }
  .btn-view { background:rgba(59,130,246,.15); color:#3b82f6; }
  .btn-edit { background:rgba(245,158,11,.15);  color:#f59e0b; }
  .btn-sub  { background:rgba(139,92,246,.15);  color:#8b5cf6; }
  .btn-del  { background:rgba(239,68,68,.15);   color:#ef4444; }

  /* ── Nuevo botón ── */
  .btn-nuevo {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.7rem 1.4rem; background:linear-gradient(135deg,#3b82f6,#8b5cf6);
    color:#fff; border:none; border-radius:10px;
    font-family:inherit; font-size:.9rem; font-weight:600;
    cursor:pointer; text-decoration:none; transition:opacity .2s;
  }
  .btn-nuevo:hover { opacity:.85; color:#fff; }

  /* ── Empty ── */
  .empty-state { text-align:center; padding:3rem; color:#64748b; }
  .empty-state .icon { font-size:3rem; margin-bottom:1rem; }
</style>

<div class="cf-wrap">

  <?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="cf-alert success"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <?php if (Yii::$app->session->hasFlash('error')): ?>
    <div class="cf-alert error"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <div class="cf-header">
    <div class="cf-title">🗂️ <span>Carpetas</span></div>
    <?= Html::a('➕ Nueva carpeta', ['create'], ['class' => 'btn-nuevo']) ?>
  </div>

  <!-- Stats -->
  <?php
    $raices   = count(array_filter($carpetas, fn($c) => $c->padre_id === null));
    $total    = count($carpetas);
    $maxNivel = 0;
    foreach ($carpetas as $c) {
      $n = substr_count($c->ruta, '/') - 2;
      if ($n > $maxNivel) $maxNivel = $n;
    }
  ?>
  <div class="cf-stats">
    <div class="stat-card"><div class="stat-num"><?= $total ?></div><div class="stat-lbl">Total carpetas</div></div>
    <div class="stat-card"><div class="stat-num"><?= $raices ?></div><div class="stat-lbl">Carpetas raíz</div></div>
    <div class="stat-card"><div class="stat-num"><?= $maxNivel ?></div><div class="stat-lbl">Nivel máximo</div></div>
  </div>

  <?php if (empty($carpetas)): ?>
    <div class="empty-state">
      <div class="icon">🗂️</div>
      <p>No tienes carpetas aún.</p>
      <?= Html::a('Crear la primera', ['create'], ['class' => 'btn-nuevo', 'style' => 'margin-top:1rem;display:inline-flex;']) ?>
    </div>
  <?php else: ?>

  <div class="cf-layout">

    <!-- Árbol lateral -->
    <div class="tree-panel">
      <div class="tree-header">📂 Árbol de carpetas</div>
      <div class="tree-body">
        <?php
        function renderArbol($porPadre, $padre, $nivel = 0) {
            if (!isset($porPadre[$padre])) return;
            foreach ($porPadre[$padre] as $c) {
                $hijos = isset($porPadre[$c->id]) ? count($porPadre[$c->id]) : 0;
                $icono = $nivel === 0 ? '🗂️' : '📁';
                echo '<div class="tree-node">';
                echo Html::a(
                    $icono . ' <span class="tree-item-name">' . Html::encode($c->nombre) . '</span>'
                    . ($hijos ? '<span class="tree-count">' . $hijos . '</span>' : ''),
                    ['/carpeta/view', 'id' => $c->id],
                    ['class' => 'tree-item']
                );
                if ($hijos) {
                    echo '<div class="tree-children">';
                    renderArbol($porPadre, $c->id, $nivel + 1);
                    echo '</div>';
                }
                echo '</div>';
            }
        }
        renderArbol($porPadre, 'root');
        ?>
      </div>
    </div>

    <!-- Tarjetas -->
    <div class="cf-cards">
      <div class="cf-cards-header">
        <span class="cf-cards-title">Todas las carpetas (<?= $total ?>)</span>
      </div>
      <div class="cards-grid">
        <?php foreach ($carpetas as $c): ?>
          <?php $nivel = substr_count($c->ruta, '/') - 2; ?>
          <div class="folder-card">
            <div class="folder-card-top">
              <span class="folder-icon"><?= $nivel === 0 ? '🗂️' : '📁' ?></span>
              <span class="folder-name"><?= Html::encode($c->nombre) ?></span>
            </div>
            <div class="folder-meta">
              <span><?= date('d/m/Y', strtotime($c->creado_en)) ?></span>
              <span>Nivel <?= $nivel ?></span>
            </div>
            <div class="folder-ruta"><?= Html::encode($c->ruta) ?></div>
            <div class="folder-actions">
              <?= Html::a('Ver',    ['/carpeta/view',   'id' => $c->id], ['class' => 'btn-act btn-view']) ?>
              <?php if(Yii::$app->user->identity->canEdit()): ?><?php if(Yii::$app->user->identity->canEdit()): ?><?= Html::a('Editar', ['/carpeta/update', 'id' => $c->id], ['class' => 'btn-act btn-edit']) ?><?php endif; ?><?php endif; ?>
              <?= Html::a('+ Sub',  ['/carpeta/create', 'padre_id' => $c->id], ['class' => 'btn-act btn-sub']) ?>
              <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->canDelete()): ?>
              <form method="post" action="<?= \yii\helpers\Url::to(['/carpeta/delete', 'id' => $c->id]) ?>" style="display:inline;">
                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                <button type="submit" class="btn-act btn-del" onclick="return confirm('¿Eliminar la carpeta?')">Borrar</button>
              </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
  <?php endif; ?>

</div>