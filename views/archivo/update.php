<?php
/** @var yii\web\View $this */
/** @var app\models\Archivo $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Editar: ' . $model->nombre;
$this->registerCss("
    body { background-color: #0a0e1a !important; }
    .container { max-width: 960px !important; margin: 0 auto !important; padding: 0 !important; background-color: #0a0e1a !important; }
");
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500&display=swap');
:root{--bg:#0a0e1a;--surface:#111827;--border:#1e2d45;--accent:#3b82f6;--accent2:#06b6d4;--text:#e2e8f0;--muted:#64748b;--success:#10b981;--error:#ef4444;}
.edit-wrap{font-family:'Sora',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;padding:0;margin:-20px -20px 0;}
.edit-hero{position:relative;overflow:hidden;padding:50px 60px 40px;background:linear-gradient(135deg,#0a0e1a 0%,#0f172a 60%,#0a1628 100%);border-bottom:1px solid var(--border);}
.edit-hero::after{content:'';position:absolute;top:-1px;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--accent),var(--accent2),var(--accent));}
.back-link{display:inline-flex;align-items:center;gap:6px;color:var(--muted);font-size:.82rem;text-decoration:none!important;margin-bottom:16px;transition:color .2s;}
.back-link:hover{color:var(--accent);}
.edit-title{font-size:clamp(1.4rem,2.5vw,2rem);font-weight:700;margin:0 0 6px;}
.edit-title .grad{background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.edit-body{padding:40px 60px 80px;max-width:560px;}
.form-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:36px;}
.form-card h2{font-size:.95rem;font-weight:600;margin:0 0 28px;color:var(--text);display:flex;align-items:center;gap:10px;}
.form-card h2::after{content:'';flex:1;height:1px;background:var(--border);}
.edit-wrap .form-group,.edit-wrap .mb-3{margin-bottom:20px;}
.edit-wrap label{font-size:.75rem;font-weight:600;color:var(--muted);letter-spacing:.06em;text-transform:uppercase;margin-bottom:8px;display:block;}
.edit-wrap .form-control{background:#0d1526!important;border:1px solid var(--border)!important;border-radius:10px!important;color:var(--text)!important;font-family:'Sora',sans-serif!important;font-size:.9rem!important;padding:12px 16px!important;transition:border-color .2s,box-shadow .2s!important;}
.edit-wrap .form-control:focus{border-color:var(--accent)!important;box-shadow:0 0 0 3px rgba(59,130,246,.15)!important;background:#0f1a2e!important;}
.edit-wrap .invalid-feedback{color:var(--error);font-size:.75rem;margin-top:4px;}
.current-file{background:rgba(59,130,246,.08);border:1px solid rgba(59,130,246,.2);border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:12px;margin-bottom:24px;}
.cf-icon{font-size:28px;}
.cf-name{font-size:.85rem;font-weight:500;color:var(--text);}
.cf-size{font-size:.75rem;color:var(--muted);font-family:'JetBrains Mono',monospace;}
.btn-row{display:flex;gap:10px;margin-top:8px;}
.btn-save{flex:1;background:linear-gradient(135deg,var(--accent),#2563eb)!important;border:none!important;border-radius:10px!important;padding:13px!important;font-family:'Sora',sans-serif!important;font-weight:600!important;font-size:.9rem!important;color:#fff!important;cursor:pointer;transition:transform .2s,box-shadow .2s!important;}
.btn-save:hover{transform:translateY(-2px)!important;box-shadow:0 8px 24px rgba(59,130,246,.3)!important;}
.btn-cancel{flex:1;background:transparent!important;border:1px solid var(--border)!important;border-radius:10px!important;padding:13px!important;font-family:'Sora',sans-serif!important;font-weight:500!important;font-size:.9rem!important;color:var(--text)!important;text-decoration:none!important;display:flex;align-items:center;justify-content:center;transition:border-color .2s!important;}
.btn-cancel:hover{border-color:rgba(59,130,246,.4)!important;}
@media(max-width:768px){.edit-hero,.edit-body{padding-left:24px;padding-right:24px;}}
</style>

<div class="edit-wrap">
    <div class="edit-hero">
    <?php
    $extU = strtolower(pathinfo($model->nombre, PATHINFO_EXTENSION));
    if (in_array($extU, ['jpg','jpeg','png','gif','webp']) && file_exists(Yii::getAlias('@webroot/').$model->ruta_storage)):
    ?>
    <div style="margin-bottom:1rem;">
      <img src="/<?= Html::encode($model->ruta_storage) ?>" style="width:120px;height:120px;object-fit:cover;border-radius:12px;border:3px solid #3b82f6;">
      <p style="font-size:.78rem;color:#64748b;margin-top:.4rem;">Imagen actual</p>
    </div>
    <?php endif; ?>
        <?= Html::a('← Volver', ['archivo/view', 'id' => $model->id], ['class' => 'back-link']) ?>
        <h1 class="edit-title">✏️ Editar <span class="grad">archivo</span></h1>
    </div>

    <div class="edit-body">
        <div class="form-card">
            <h2>Renombrar archivo</h2>

            <!-- Archivo actual -->
            <div class="current-file">
                <span class="cf-icon"><?= $model->icono ?></span>
                <div>
                    <div class="cf-name"><?= Html::encode($model->nombre) ?></div>
                    <div class="cf-size"><?= $model->tamanoFormateado ?> · <?= Html::encode($model->tipo_mime) ?></div>
                </div>
            </div>

            <?php $form = ActiveForm::begin(['id' => 'edit-form']); ?>

                <?= $form->field($model, 'nombre')->textInput([
                    'placeholder' => 'Nuevo nombre del archivo',
                ])->label('Nombre del archivo') ?>

                <div class="btn-row">
                    <?= Html::submitButton('💾 Guardar cambios', ['class' => 'btn btn-primary btn-save']) ?>
                    <?= Html::a('Cancelar', ['archivo/view', 'id' => $model->id], ['class' => 'btn-cancel']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>