<?php
/** @var yii\web\View $this */
/** @var app\models\Carpeta $model */
/** @var array $listaCarpetas */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$isNew = $model->isNewRecord;
$this->title = $isNew ? 'Nueva carpeta' : 'Editar: ' . Html::encode($model->nombre);
$this->params['breadcrumbs'][] = ['label' => 'Carpetas', 'url' => ['index']];
if (!$isNew) $this->params['breadcrumbs'][] = ['label' => Html::encode($model->nombre), 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $isNew ? 'Nueva' : 'Editar';

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

  .cform-wrap { font-family:'Sora',sans-serif; background:#0a0e1a; min-height:100vh; padding:2rem; color:#e2e8f0; }
  .cform-back { display:inline-flex; align-items:center; gap:.4rem; color:#64748b; text-decoration:none; font-size:.85rem; margin-bottom:1rem; }
  .cform-back:hover { color:#3b82f6; }
  .cform-title { font-size:1.6rem; font-weight:700; margin-bottom:2rem; }
  .cform-title span { background:linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }

  .cform-card { background:#0f172a; border:1px solid #1e2d45; border-radius:16px; padding:2rem; max-width:600px; }

  .sec-title { font-size:.75rem; text-transform:uppercase; letter-spacing:.08em; color:#64748b; margin-bottom:1.2rem; padding-bottom:.5rem; border-bottom:1px solid #1e2d45; }

  .field-wrap { display:flex; flex-direction:column; gap:.4rem; margin-bottom:1.4rem; }
  .field-wrap label { font-size:.82rem; color:#94a3b8; font-weight:600; }

  .cf-input, .cf-select {
    width:100%; background:#0a0e1a; border:1px solid #1e2d45;
    border-radius:10px; padding:.75rem 1rem; color:#e2e8f0;
    font-family:inherit; font-size:.9rem; transition:border-color .2s; outline:none;
  }
  .cf-input:focus, .cf-select:focus { border-color:#3b82f6; }
  .cf-select option { background:#0f172a; }
  .invalid-feedback { color:#ef4444; font-size:.78rem; margin-top:.3rem; }

  /* Preview de ruta */
  .ruta-preview {
    background:#0a0e1a; border:1px dashed #1e2d45;
    border-radius:10px; padding:.75rem 1rem;
    font-family:monospace; font-size:.85rem; color:#64748b;
    margin-top:.5rem;
  }
  .ruta-preview span { color:#3b82f6; }

  /* Colores */
  .color-grid { display:flex; gap:.6rem; flex-wrap:wrap; margin-top:.5rem; }
  .color-opt { display:none; }
  .color-dot {
    width:32px; height:32px; border-radius:50%;
    cursor:pointer; border:3px solid transparent;
    transition:all .2s;
  }
  .color-opt:checked + .color-dot { border-color:#fff; transform:scale(1.2); }

  .cf-actions { display:flex; gap:1rem; margin-top:2rem; }
  .btn-submit { flex:1; padding:.9rem; background:linear-gradient(135deg,#3b82f6,#8b5cf6); color:#fff; border:none; border-radius:12px; font-family:inherit; font-size:1rem; font-weight:700; cursor:pointer; transition:opacity .2s; }
  .btn-submit:hover { opacity:.85; }
  .btn-cancel { padding:.9rem 1.5rem; background:#1e2d45; color:#94a3b8; border:none; border-radius:12px; font-family:inherit; font-size:.95rem; cursor:pointer; text-decoration:none; display:flex; align-items:center; transition:background .2s; }
  .btn-cancel:hover { background:#263650; color:#e2e8f0; }
</style>

<div class="cform-wrap">
  <?= Html::a('← Volver', ['index'], ['class' => 'cform-back']) ?>
  <div class="cform-title">
    <?= $isNew ? '📁 Nueva' : '✏️ Editar' ?> <span>Carpeta</span>
  </div>

  <div class="cform-card">
    <?php $form = ActiveForm::begin(['id' => 'carpeta-form', 'options' => ['novalidate' => true]]); ?>

    <p class="sec-title">Información de la carpeta</p>

    <!-- Nombre -->
    <div class="field-wrap <?= $model->hasErrors('nombre') ? 'has-error' : '' ?>">
      <label>Nombre de la carpeta</label>
      <?= $form->field($model, 'nombre', ['template' => '{input}{error}'])
          ->textInput(['class' => 'cf-input', 'placeholder' => 'Ej. Proyectos 2025', 'id' => 'cf-nombre']) ?>

      <!-- Preview de ruta dinámica -->
      <div class="ruta-preview" id="ruta-preview">
        📂 Ruta: <span id="ruta-texto">/</span>
      </div>
    </div>

    <!-- Carpeta padre -->
    <div class="field-wrap <?= $model->hasErrors('padre_id') ? 'has-error' : '' ?>">
      <label>Carpeta padre</label>
      <?= $form->field($model, 'padre_id', ['template' => '{input}{error}'])
          ->dropDownList($listaCarpetas, [
              'class'    => 'cf-select',
              'id'       => 'cf-padre',
              'prompt'   => '— Sin carpeta padre (raíz) —',
          ]) ?>
    </div>

    <div class="cf-actions">
      <button type="submit" class="btn-submit">
        <?= $isNew ? '✅ Crear carpeta' : '💾 Guardar cambios' ?>
      </button>
      <?= Html::a('Cancelar', ['index'], ['class' => 'btn-cancel']) ?>
    </div>

    <?php ActiveForm::end(); ?>
  </div>
</div>

<script>
// Mapa de rutas de las carpetas padre disponibles
const rutasPadre = <?= json_encode(
    array_combine(
        array_keys($listaCarpetas),
        array_map(fn($k) => $k === '' ? '' : (isset($carpeta) ? '' : ''), array_keys($listaCarpetas))
    )
) ?>;

// Construir mapa id -> ruta desde los options del select
const selectPadre = document.getElementById('cf-padre');
const nombreInput = document.getElementById('cf-nombre');
const rutaTexto   = document.getElementById('ruta-texto');

const rutasMap = {};
<?php foreach ($listaCarpetas as $id => $label):
    if ($id === '') continue;
    $c = \app\models\Carpeta::findOne($id);
    if ($c): ?>
rutasMap[<?= $id ?>] = <?= json_encode($c->ruta) ?>;
    <?php endif; ?>
<?php endforeach; ?>

function actualizarRuta() {
    const padreId = selectPadre.value;
    const nombre  = nombreInput.value.trim() || '…';
    const base    = padreId && rutasMap[padreId] ? rutasMap[padreId] : '/';
    rutaTexto.textContent = base + nombre + '/';
}

nombreInput.addEventListener('input',  actualizarRuta);
selectPadre.addEventListener('change', actualizarRuta);
actualizarRuta();
</script>