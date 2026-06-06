<?php
/** @var yii\web\View $this */
/** @var app\models\Permiso $model */
/** @var app\models\Archivo[] $archivos */
/** @var app\models\Usuario[] $usuarios */
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
$isNew = $model->isNewRecord;
$this->title = $isNew ? 'Nuevo permiso' : 'Editar permiso';
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.pf-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.pf-back{display:inline-flex;align-items:center;gap:.4rem;color:#64748b;text-decoration:none;font-size:.85rem;margin-bottom:1rem;}
.pf-back:hover{color:#3b82f6;}
.pf-title{font-size:1.6rem;font-weight:700;margin-bottom:2rem;}
.pf-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.pf-card{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;padding:2rem;max-width:600px;}
.sec-title{font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:1.2rem;padding-bottom:.5rem;border-bottom:1px solid #1e2d45;}
.field-wrap{display:flex;flex-direction:column;gap:.4rem;margin-bottom:1.4rem;}
.field-wrap label{font-size:.82rem;color:#94a3b8;font-weight:600;}
.pf-select,.pf-input{width:100%;background:#0a0e1a;border:1px solid #1e2d45;border-radius:10px;padding:.75rem 1rem;color:#e2e8f0;font-family:inherit;font-size:.9rem;transition:border-color .2s;outline:none;}
.pf-select:focus,.pf-input:focus{border-color:#3b82f6;}
.pf-select option{background:#0f172a;}
.nivel-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;}
.nivel-opt{display:none;}
.nivel-lbl{display:block;padding:.85rem 1rem;border:2px solid #1e2d45;border-radius:12px;text-align:center;cursor:pointer;transition:all .2s;}
.nivel-opt:checked + .nivel-lbl{border-color:#3b82f6;background:rgba(59,130,246,.12);}
.nivel-icon{font-size:1.4rem;display:block;margin-bottom:.3rem;}
.nivel-name{font-weight:600;font-size:.85rem;}
.nivel-desc{font-size:.72rem;color:#64748b;margin-top:.2rem;}
.pf-actions{display:flex;gap:1rem;margin-top:2rem;}
.btn-submit{flex:1;padding:.9rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:1rem;font-weight:700;cursor:pointer;transition:opacity .2s;}
.btn-submit:hover{opacity:.85;}
.btn-cancel{padding:.9rem 1.5rem;background:#1e2d45;color:#94a3b8;border:none;border-radius:12px;font-family:inherit;font-size:.95rem;cursor:pointer;text-decoration:none;display:flex;align-items:center;transition:background .2s;}
.btn-cancel:hover{background:#263650;color:#e2e8f0;}
.invalid-feedback{color:#ef4444;font-size:.78rem;margin-top:.3rem;}
.alert-e{background:rgba(239,68,68,.15);border:1px solid #ef4444;color:#fca5a5;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
</style>
<div class="pf-wrap">
  <?= Html::a('← Volver', ['index'], ['class' => 'pf-back']) ?>
  <div class="pf-title"><?= $isNew ? '🔒 Nuevo' : '✏️ Editar' ?> <span>Permiso</span></div>

  <?php if(Yii::$app->session->hasFlash('error')): ?>
    <div class="alert-e"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <div class="pf-card">
    <?php $form = ActiveForm::begin(['options' => ['novalidate' => true]]); ?>

    <p class="sec-title">Archivo y usuario</p>

    <div class="field-wrap">
      <label>Archivo</label>
      <select name="Permiso[archivo_id]" class="pf-select" required>
        <option value="">— Selecciona un archivo —</option>
        <?php foreach($archivos as $a): ?>
          <option value="<?= $a->id ?>" <?= $model->archivo_id == $a->id ? 'selected' : '' ?>>
            <?= Html::encode($a->nombre) ?> (ID: <?= $a->id ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="field-wrap">
      <label>Usuario</label>
      <select name="Permiso[usuario_id]" class="pf-select" required>
        <option value="">— Selecciona un usuario —</option>
        <?php foreach($usuarios as $u): ?>
          <option value="<?= $u->id ?>" <?= $model->usuario_id == $u->id ? 'selected' : '' ?>>
            <?= Html::encode($u->nombre) ?> (<?= Html::encode($u->email) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <p class="sec-title">Nivel de acceso</p>
    <div class="nivel-grid">
      <?php foreach(['lectura' => ['👁️','Lectura','Solo ver'], 'escritura' => ['✏️','Escritura','Ver y editar'], 'admin' => ['👑','Admin','Control total']] as $val => $info): ?>
        <div>
          <input type="radio" name="Permiso[nivel]" id="nivel_<?= $val ?>" value="<?= $val ?>"
                 class="nivel-opt" <?= ($model->nivel === $val || (!$model->nivel && $val === 'lectura')) ? 'checked' : '' ?>>
          <label for="nivel_<?= $val ?>" class="nivel-lbl">
            <span class="nivel-icon"><?= $info[0] ?></span>
            <span class="nivel-name"><?= $info[1] ?></span>
            <span class="nivel-desc"><?= $info[2] ?></span>
          </label>
        </div>
      <?php endforeach; ?>
    </div>

    <br>
    <p class="sec-title">Fecha de expiración (opcional)</p>
    <div class="field-wrap">
      <label>Expira en</label>
      <input type="datetime-local" name="Permiso[expira_en]" class="pf-input"
             value="<?= $model->expira_en ? date('Y-m-d\TH:i', strtotime($model->expira_en)) : '' ?>">
    </div>

    <div class="pf-actions">
      <button type="submit" class="btn-submit"><?= $isNew ? '✅ Otorgar permiso' : '💾 Guardar' ?></button>
      <?= Html::a('Cancelar', ['index'], ['class' => 'btn-cancel']) ?>
    </div>
    <?php ActiveForm::end(); ?>
  </div>
</div>