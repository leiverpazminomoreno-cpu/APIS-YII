<?php
/** @var yii\web\View $this */
/** @var app\models\Usuario $model */

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Nuevo usuario';
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
body { background:#0a0e1a !important; }
.container { background:#0a0e1a !important; max-width:100% !important; }
");
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  .uc-wrap {
    font-family: 'Sora', sans-serif;
    background: #0a0e1a;
    min-height: 100vh;
    padding: 2rem;
    color: #e2e8f0;
  }

  .uc-header { margin-bottom: 2rem; }
  .uc-back {
    display: inline-flex; align-items: center; gap: .4rem;
    color: #64748b; text-decoration: none; font-size: .85rem;
    margin-bottom: 1rem;
  }
  .uc-back:hover { color: #3b82f6; }
  .uc-title { font-size: 1.6rem; font-weight: 700; }
  .uc-title span { background: linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

  /* ── Formulario ── */
  .uc-card {
    background: #0f172a;
    border: 1px solid #1e2d45;
    border-radius: 16px;
    padding: 2rem;
    max-width: 700px;
  }

  .form-section-title {
    font-size: .75rem; text-transform: uppercase;
    letter-spacing: .08em; color: #64748b;
    margin-bottom: 1.2rem; padding-bottom: .5rem;
    border-bottom: 1px solid #1e2d45;
  }

  .uc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
  .uc-full { grid-column: 1 / -1; }

  .field-wrap { display: flex; flex-direction: column; gap: .4rem; }
  .field-wrap label { font-size: .82rem; color: #94a3b8; font-weight: 600; }

  .uc-input, .uc-select {
    width: 100%;
    background: #0a0e1a;
    border: 1px solid #1e2d45;
    border-radius: 10px;
    padding: .75rem 1rem;
    color: #e2e8f0;
    font-family: inherit;
    font-size: .9rem;
    transition: border-color .2s;
    outline: none;
  }
  .uc-input:focus, .uc-select:focus { border-color: #3b82f6; }
  .uc-select option { background: #0f172a; }

  .invalid-feedback { color: #ef4444; font-size: .78rem; margin-top: .3rem; }
  .field-wrap.has-error .uc-input,
  .field-wrap.has-error .uc-select { border-color: #ef4444; }

  /* ── Roles ── */
  .roles-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: .75rem; }
  .rol-option { display: none; }
  .rol-label {
    display: block;
    padding: .85rem 1rem;
    border: 2px solid #1e2d45;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
  }
  .rol-option:checked + .rol-label { border-color: #3b82f6; background: rgba(59,130,246,.12); }
  .rol-icon  { font-size: 1.4rem; display: block; margin-bottom: .3rem; }
  .rol-name  { font-weight: 600; font-size: .85rem; }
  .rol-desc  { font-size: .72rem; color: #64748b; margin-top: .2rem; }

  /* ── Cuota slider ── */
  .cuota-display {
    font-size: 1.2rem; font-weight: 700; color: #3b82f6;
    text-align: center; margin-bottom: .5rem;
  }
  input[type=range] {
    width: 100%; accent-color: #3b82f6;
    height: 6px; cursor: pointer;
  }
  .cuota-labels { display: flex; justify-content: space-between; font-size: .72rem; color: #64748b; margin-top: .3rem; }

  /* ── Switch activo ── */
  .switch-wrap { display: flex; align-items: center; gap: 1rem; padding: .75rem 0; }
  .switch { position: relative; width: 48px; height: 26px; }
  .switch input { opacity: 0; width: 0; height: 0; }
  .slider-sw {
    position: absolute; inset: 0;
    background: #1e2d45; border-radius: 13px; cursor: pointer;
    transition: .3s;
  }
  .slider-sw::before {
    content: '';
    position: absolute; width: 18px; height: 18px;
    border-radius: 50%; background: #fff;
    left: 4px; top: 4px; transition: .3s;
  }
  input:checked + .slider-sw { background: #3b82f6; }
  input:checked + .slider-sw::before { transform: translateX(22px); }
  .switch-lbl { font-size: .88rem; color: #94a3b8; }

  /* ── Botones ── */
  .uc-actions { display: flex; gap: 1rem; margin-top: 2rem; }
  .btn-submit {
    flex: 1; padding: .9rem;
    background: linear-gradient(135deg,#3b82f6,#8b5cf6);
    color: #fff; border: none; border-radius: 12px;
    font-family: inherit; font-size: 1rem; font-weight: 700;
    cursor: pointer; transition: opacity .2s;
  }
  .btn-submit:hover { opacity: .85; }
  .btn-cancel {
    padding: .9rem 1.5rem;
    background: #1e2d45; color: #94a3b8;
    border: none; border-radius: 12px;
    font-family: inherit; font-size: .95rem;
    cursor: pointer; text-decoration: none;
    display: flex; align-items: center;
    transition: background .2s;
  }
  .btn-cancel:hover { background: #263650; color: #e2e8f0; }
</style>

<div class="uc-wrap">
  <div class="uc-header">
    <?= Html::a('← Volver a usuarios', ['index'], ['class' => 'uc-back']) ?>
    <div class="uc-title">➕ Nuevo <span>Usuario</span></div>
  </div>

  <div class="uc-card">
    <?php $form = ActiveForm::begin(['id' => 'usuario-form', 'options' => ['novalidate' => true, 'enctype' => 'multipart/form-data']]); ?>

    <!-- Datos personales -->
    <p class="form-section-title">Datos personales</p>
    <div class="uc-grid">
      <div class="field-wrap uc-full <?= $model->hasErrors('nombre') ? 'has-error' : '' ?>">
        <label>Nombre completo</label>
        <?= $form->field($model, 'nombre', ['template' => '{input}{error}'])
            ->textInput(['class' => 'uc-input', 'placeholder' => 'Ej. María López']) ?>
      </div>
      <div class="field-wrap uc-full <?= $model->hasErrors('email') ? 'has-error' : '' ?>">
        <label>Correo electrónico</label>
        <?= $form->field($model, 'email', ['template' => '{input}{error}'])
            ->input('email', ['class' => 'uc-input', 'placeholder' => 'correo@ejemplo.com']) ?>
      </div>
      <div class="field-wrap uc-full <?= $model->hasErrors('password_nueva') ? 'has-error' : '' ?>">
        <label>Contraseña</label>
        <?= $form->field($model, 'password_nueva', ['template' => '{input}{error}'])
            ->passwordInput(['class' => 'uc-input', 'placeholder' => 'Mínimo 6 caracteres']) ?>
      </div>
    </div>

    <br>

    <!-- Rol -->
    <p class="form-section-title">Rol del usuario</p>
    <div class="roles-grid">
      <?php foreach (['admin' => ['👑','Admin','Acceso total'], 'operador' => ['🔧','Operador','Ver y crear'], 'usuario' => ['👁️','Usuario','Solo ver']] as $val => $info): ?>
        <div>
          <input type="radio" name="Usuario[rol]" id="rol_<?= $val ?>" value="<?= $val ?>"
                 class="rol-option" <?= $model->rol === $val ? 'checked' : '' ?>>
          <label for="rol_<?= $val ?>" class="rol-label">
            <span class="rol-icon"><?= $info[0] ?></span>
            <span class="rol-name"><?= $info[1] ?></span>
            <span class="rol-desc"><?= $info[2] ?></span>
          </label>
        </div>
      <?php endforeach; ?>
    </div>

    <br>

    <!-- Cuota -->
    <p class="form-section-title">Cuota de almacenamiento</p>
    <div id="cuota-display" class="cuota-display">5 GB</div>
    <input type="range" id="cuota-slider" min="1073741824" max="53687091200" step="1073741824"
           value="<?= $model->cuota_bytes ?: 5368709120 ?>"
           oninput="updateCuota(this.value)">
    <?= Html::hiddenInput('Usuario[cuota_bytes]', $model->cuota_bytes ?: 5368709120, ['id' => 'cuota-hidden']) ?>
    <div class="cuota-labels"><span>1 GB</span><span>10 GB</span><span>20 GB</span><span>50 GB</span></div>

    <br>

    <!-- Activo -->
    <p class="form-section-title">Estado</p>
    <p class="form-section-title">Foto de perfil (opcional)</p>
<div class="field-wrap">
    <input type="file" name="Usuario[foto]" accept="image/*" class="uc-input" style="padding:.5rem;" onchange="previewFoto(this)">
    <div id="fotoPreview" style="margin-top:.5rem;display:none;">
        <img id="fotoImg" style="width:80px;height:80px;object-fit:cover;border-radius:50%;border:3px solid #3b82f6;">
    </div>
</div>
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoImg').src = e.target.result;
            document.getElementById('fotoPreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
    <div class="switch-wrap">
      <label class="switch">
        <input type="checkbox" name="Usuario[activo]" value="1" <?= $model->activo ? 'checked' : '' ?>>
        <span class="slider-sw"></span>
      </label>
      <span class="switch-lbl">Usuario activo (puede iniciar sesión)</span>
    </div>
    <?php if ($model->hasErrors()): ?>
    <div style="background:rgba(239,68,68,.15);border:1px solid #ef4444;color:#fca5a5;padding:1rem;border-radius:10px;margin-bottom:1rem;">
        <?php foreach($model->getErrors() as $attr => $errors): ?>
            <p><strong><?= $attr ?>:</strong> <?= implode(', ', $errors) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
    <div class="uc-actions">
      <button type="submit" class="btn-submit">✅ Crear usuario</button>
      <?= Html::a('Cancelar', ['index'], ['class' => 'btn-cancel']) ?>
    </div>

    <?php ActiveForm::end(); ?>
  
  </div>
</div>

<script>
function updateCuota(val) {
  const gb = (val / 1073741824).toFixed(0);
  document.getElementById('cuota-display').textContent = gb + ' GB';
  document.getElementById('cuota-hidden').value = val;
}
updateCuota(document.getElementById('cuota-slider').value);
</script>