<?php
/** @var yii\web\View $this */
/** @var app\models\Usuario $model */
use yii\helpers\Html;
$this->title = 'Mi Perfil';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCss("body{background:#0a0e1a!important;}.container{background:#0a0e1a!important;max-width:100%!important;}");
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&display=swap');
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
.pf-wrap{font-family:'Sora',sans-serif;background:#0a0e1a;min-height:100vh;padding:2rem;color:#e2e8f0;}
.pf-title{font-size:1.6rem;font-weight:700;margin-bottom:2rem;}
.pf-title span{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.alert-s{background:rgba(16,185,129,.15);border:1px solid #10b981;color:#6ee7b7;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.alert-e{background:rgba(239,68,68,.15);border:1px solid #ef4444;color:#fca5a5;padding:.85rem 1.2rem;border-radius:10px;margin-bottom:1.5rem;}
.pf-card{background:#0f172a;border:1px solid #1e2d45;border-radius:16px;padding:2rem;max-width:600px;}
.sec-title{font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:1.2rem;padding-bottom:.5rem;border-bottom:1px solid #1e2d45;}
.field-wrap{display:flex;flex-direction:column;gap:.4rem;margin-bottom:1.4rem;}
.field-wrap label{font-size:.82rem;color:#94a3b8;font-weight:600;}
.pf-input{width:100%;background:#0a0e1a;border:1px solid #1e2d45;border-radius:10px;padding:.75rem 1rem;color:#e2e8f0;font-family:inherit;font-size:.9rem;transition:border-color .2s;outline:none;}
.pf-input:focus{border-color:#3b82f6;}
.avatar-wrap{display:flex;align-items:center;gap:1.5rem;margin-bottom:1.5rem;}
.avatar-img{width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid #3b82f6;}
.avatar-init{width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#fff;border:3px solid #3b82f6;}
.badge-rol{font-size:.78rem;font-weight:700;padding:.3rem .8rem;border-radius:20px;}
.rol-admin{background:rgba(239,68,68,.2);color:#ef4444;}
.rol-operador{background:rgba(245,158,11,.2);color:#f59e0b;}
.rol-usuario{background:rgba(16,185,129,.2);color:#10b981;}
.hint{font-size:.75rem;color:#64748b;margin-top:.2rem;}
.btn-submit{width:100%;padding:.9rem;background:linear-gradient(135deg,#3b82f6,#8b5cf6);color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:1rem;font-weight:700;cursor:pointer;transition:opacity .2s;margin-top:.5rem;}
.btn-submit:hover{opacity:.85;}
</style>

<div class="pf-wrap">
  <?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert-s"><?= Yii::$app->session->getFlash('success') ?></div>
  <?php endif; ?>
  <?php if(Yii::$app->session->hasFlash('error')): ?>
    <div class="alert-e"><?= Yii::$app->session->getFlash('error') ?></div>
  <?php endif; ?>

  <div class="pf-title">👤 Mi <span>Perfil</span></div>

  <div class="pf-card">

    <!-- Avatar actual -->
    <div class="avatar-wrap">
      <?php if(!empty($model->foto) && file_exists(Yii::getAlias('@webroot/').$model->foto)): ?>
        <img src="/<?= Html::encode($model->foto) ?>" class="avatar-img" id="fotoImg">
      <?php else: ?>
        <div class="avatar-init" id="fotoInit"><?= strtoupper(substr($model->nombre, 0, 1)) ?></div>
      <?php endif; ?>
      <div>
        <div style="font-size:1.1rem;font-weight:700;"><?= Html::encode($model->nombre) ?></div>
        <div style="color:#64748b;font-size:.85rem;"><?= Html::encode($model->email) ?></div>
        <span class="badge-rol rol-<?= $model->rol ?>" style="margin-top:.4rem;display:inline-block;"><?= strtoupper($model->rol) ?></span>
      </div>
    </div>

    <form method="post" enctype="multipart/form-data" action="/index.php?r=usuario/perfil">
      <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">

      <p class="sec-title">Información personal</p>
      <div class="field-wrap">
        <label>Nombre</label>
        <input type="text" name="nombre" class="pf-input" value="<?= Html::encode($model->nombre) ?>" required>
      </div>
      <div class="field-wrap">
        <label>Correo electrónico</label>
        <input type="email" name="email" class="pf-input" value="<?= Html::encode($model->email) ?>" required>
      </div>

      <p class="sec-title">Foto de perfil</p>
      <div class="field-wrap">
        <input type="file" name="foto" accept="image/*" class="pf-input" style="padding:.5rem;" onchange="previewFoto(this)">
        <span class="hint">Deja vacío para mantener la foto actual</span>
      </div>

      <p class="sec-title">Cambiar contraseña</p>
      <div class="field-wrap">
        <label>Nueva contraseña</label>
        <input type="password" name="password_nueva" class="pf-input" placeholder="Dejar vacío para no cambiar">
        <span class="hint">Mínimo 6 caracteres</span>
      </div>
      <div class="field-wrap">
        <label>Confirmar contraseña</label>
        <input type="password" name="password_confirmar" class="pf-input" placeholder="Repite la nueva contraseña">
      </div>

      <button type="submit" class="btn-submit">💾 Guardar cambios</button>
    </form>
  </div>
</div>

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('fotoImg');
            var init = document.getElementById('fotoInit');
            if (img) { img.src = e.target.result; }
            else if (init) {
                init.innerHTML = '<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>