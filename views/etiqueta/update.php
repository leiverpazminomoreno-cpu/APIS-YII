<?php
/** @var yii\web\View $this */
/** @var app\models\Etiqueta $model */
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
$isNew = $model->isNewRecord;
$this->title = $isNew ? 'Nueva etiqueta' : 'Editar: '.$model->nombre;
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.ef-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.ef-back{display:inline-flex;align-items:center;gap:.4rem;color:#64748b;text-decoration:none;font-size:.85rem;margin-bottom:1rem;}
.ef-back:hover{color:#3b82f6;}
.ef-title{font-size:1.6rem;font-weight:700;margin-bottom:2rem;}
.ef-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.ef-card{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;padding:2rem;max-width:500px;}
.sec-title{font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:1.2rem;padding-bottom:.5rem;border-bottom:1px solid #1e2d45;}
.field-wrap{display:flex;flex-direction:column;gap:.4rem;margin-bottom:1.4rem;}
.field-wrap label{font-size:.82rem;color:#94a3b8;font-weight:600;}
.ef-input{width:100%;background:#0a0e1a;border:1px solid #1e2d45;border-radius:10px;padding:.75rem 1rem;color:#e2e8f0;font-family:inherit;font-size:.9rem;transition:border-color .2s;outline:none;}
.ef-input:focus{border-color:#3b82f6;}
/* Paleta de colores */
.color-palette{display:flex;flex-wrap:wrap;gap:.6rem;margin-top:.5rem;}
.color-opt{display:none;}
.color-dot{width:34px;height:34px;border-radius:50%;cursor:pointer;border:3px solid transparent;transition:all .2s;}
.color-opt:checked + .color-dot{border-color:#fff;transform:scale(1.2);}
/* Preview */
.et-preview{display:flex;align-items:center;gap:.75rem;background:#0a0e1a;border:1px solid #1e2d45;border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.5rem;}
.preview-dot{width:20px;height:20px;border-radius:50%;}
.preview-name{font-weight:700;font-size:1rem;}
/* Acciones */
.ef-actions{display:flex;gap:1rem;margin-top:1.5rem;}
.btn-submit{flex:1;padding:.9rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:1rem;font-weight:700;cursor:pointer;transition:opacity .2s;}
.btn-submit:hover{opacity:.85;}
.btn-cancel{padding:.9rem 1.5rem;background:#1e2d45;color:#94a3b8;border:none;border-radius:12px;font-family:inherit;font-size:.95rem;cursor:pointer;text-decoration:none;display:flex;align-items:center;transition:background .2s;}
.btn-cancel:hover{background:#263650;color:#e2e8f0;}
.invalid-feedback{color:#ef4444;font-size:.78rem;margin-top:.3rem;}
</style>

<div class="ef-wrap">
  <?= Html::a('← Volver', ['index'], ['class' => 'ef-back']) ?>
  <div class="ef-title"><?= $isNew ? '🏷️ Nueva' : '✏️ Editar' ?> <span>Etiqueta</span></div>

  <div class="ef-card">
    <!-- Preview en tiempo real -->
    <div class="et-preview">
      <div class="preview-dot" id="previewDot" style="background:<?= $model->color ?: '#6366F1' ?>;"></div>
      <span class="preview-name" id="previewName"><?= $model->nombre ?: 'Vista previa' ?></span>
    </div>

    <?php $form = ActiveForm::begin(['options' => ['novalidate' => true]]); ?>

    <p class="sec-title">Nombre</p>
    <div class="field-wrap">
      <?= $form->field($model, 'nombre', ['template' => '{input}{error}'])
          ->textInput(['class' => 'ef-input', 'placeholder' => 'Ej. urgente, trabajo, personal', 'id' => 'et-nombre']) ?>
    </div>

    <p class="sec-title">Color</p>
    <?php
    $colores = ['#ef4444','#f97316','#f59e0b','#10b981','#3b82f6','#8b5cf6','#ec4899','#06b6d4','#6366f1','#64748b'];
    ?>
    <div class="color-palette">
      <?php foreach($colores as $c): ?>
        <input type="radio" name="Etiqueta[color]" id="color_<?= ltrim($c,'#') ?>"
               value="<?= $c ?>" class="color-opt" <?= $model->color === $c ? 'checked' : '' ?>
               onchange="document.getElementById('previewDot').style.background='<?= $c ?>'">
        <label for="color_<?= ltrim($c,'#') ?>" class="color-dot" style="background:<?= $c ?>;"></label>
      <?php endforeach; ?>
    </div>
    <?= Html::hiddenInput('Etiqueta[color]', $model->color ?: '#6366f1', ['id' => 'colorHidden']) ?>

    <div class="ef-actions">
      <button type="submit" class="btn-submit"><?= $isNew ? '✅ Crear' : '💾 Guardar' ?></button>
      <?= Html::a('Cancelar', ['index'], ['class' => 'btn-cancel']) ?>
    </div>
    <?php ActiveForm::end(); ?>
  </div>
</div>
<script>
document.getElementById('et-nombre').addEventListener('input', function() {
  document.getElementById('previewName').textContent = this.value || 'Vista previa';
});
document.querySeusuarioAll('.color-opt').forEach(r => {
  r.addEventListener('change', function() {
    document.getElementById('colorHidden').value = this.value;
  });
});
</script>