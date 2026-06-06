<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Iniciar Sesión';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    body { background-color: #0a0e1a !important; }
    .container { max-width: 100% !important; padding: 0 !important; background-color: #0a0e1a !important; }
");
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

:root {
    --bg:      #0a0e1a;
    --surface: #111827;
    --border:  #1e2d45;
    --accent:  #3b82f6;
    --accent2: #06b6d4;
    --text:    #e2e8f0;
    --muted:   #64748b;
    --success: #10b981;
    --error:   #ef4444;
}

.login-wrap {
    font-family: 'Sora', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    margin: -20px -20px 0;
}

.login-left {
    position: relative;
    overflow: hidden;
    padding: 60px;
    background: linear-gradient(145deg, #0a0e1a 0%, #0d1a2e 60%, #0a1628 100%);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.login-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 20% 20%, rgba(59,130,246,.15) 0%, transparent 70%),
        radial-gradient(ellipse 60% 60% at 80% 80%, rgba(6,182,212,.10) 0%, transparent 70%);
    pointer-events: none;
}

.ll-top { position: relative; z-index: 1; }

.ll-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 60px; }
.ll-logo .logo-icon {
    width: 44px; height: 44px; border-radius: 12px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    display: flex; align-items: center; justify-content: center; font-size: 22px;
}
.ll-logo .logo-name { font-size: 1rem; font-weight: 700; letter-spacing: -.01em; }
.ll-logo .logo-name span { display: block; font-size: .7rem; font-weight: 300; color: var(--muted); letter-spacing: .05em; }

.ll-title { font-size: clamp(1.8rem,3vw,2.6rem); font-weight: 700; line-height: 1.2; margin-bottom: 16px; letter-spacing: -.02em; }
.ll-title .grad { background: linear-gradient(90deg,var(--accent),var(--accent2)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.ll-desc { font-size: .9rem; color: var(--muted); line-height: 1.75; font-weight: 300; max-width: 380px; margin-bottom: 50px; }

.ll-features { list-style: none; padding: 0; margin: 0; }
.ll-features li { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: .85rem; color: var(--muted); }
.ll-features li:last-child { border-bottom: none; }
.ll-features li .fcheck { width: 22px; height: 22px; border-radius: 6px; background: rgba(16,185,129,.15); border: 1px solid rgba(16,185,129,.3); display: flex; align-items: center; justify-content: center; font-size: 11px; flex-shrink: 0; color: var(--success); }

.ll-bottom { position: relative; z-index: 1; }
.ll-status { display: flex; align-items: center; gap: 8px; font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--muted); }
.ll-status .sdot { width: 7px; height: 7px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:.4;transform:scale(1.5);} }

.login-right { display: flex; align-items: center; justify-content: center; padding: 60px 50px; background: var(--bg); }
.login-card { width: 100%; max-width: 400px; }

.lc-header { margin-bottom: 28px; }
.lc-header h2 { font-size: 1.6rem; font-weight: 700; margin: 0 0 8px; letter-spacing: -.02em; }
.lc-header p { font-size: .85rem; color: var(--muted); margin: 0; font-weight: 300; }

/* ── ALERTA DE ERROR ── */
.login-error {
    background: rgba(239,68,68,.12);
    border: 1px solid rgba(239,68,68,.4);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 20px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    animation: shake .4s ease;
}
@keyframes shake {
    0%,100%{transform:translateX(0);}
    20%{transform:translateX(-6px);}
    40%{transform:translateX(6px);}
    60%{transform:translateX(-4px);}
    80%{transform:translateX(4px);}
}
.login-error .err-icon { font-size: 1.2rem; flex-shrink: 0; margin-top: 1px; }
.login-error .err-text { flex: 1; }
.login-error .err-title { font-weight: 700; font-size: .88rem; color: #fca5a5; margin-bottom: 4px; }
.login-error .err-sub   { font-size: .78rem; color: rgba(252,165,165,.7); }

/* ── Credenciales de prueba ── */
.cred-box {
    background: rgba(59,130,246,.08);
    border: 1px solid rgba(59,130,246,.2);
    border-radius: 12px;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: .78rem;
    color: var(--muted);
}
.cred-box strong { color: #93c5fd; display: block; margin-bottom: 6px; font-size: .8rem; }
.cred-row { display: flex; justify-content: space-between; padding: 3px 0; }
.cred-val { font-family: 'JetBrains Mono', monospace; color: #e2e8f0; font-size: .75rem; }

/* Campos */
.login-wrap .form-group, .login-wrap .mb-3 { margin-bottom: 20px; }
.login-wrap label { font-size: .75rem; font-weight: 600; color: var(--muted); letter-spacing: .06em; text-transform: uppercase; margin-bottom: 8px; display: block; }
.login-wrap .form-control { background: #0d1526 !important; border: 1px solid var(--border) !important; border-radius: 10px !important; color: var(--text) !important; font-family: 'Sora', sans-serif !important; font-size: .9rem !important; padding: 13px 16px !important; transition: border-color .2s, box-shadow .2s !important; }
.login-wrap .form-control:focus { border-color: var(--accent) !important; box-shadow: 0 0 0 3px rgba(59,130,246,.15) !important; outline: none !important; background: #0f1a2e !important; }
.login-wrap .form-control::placeholder { color: #2d3f57 !important; }
.login-wrap .invalid-feedback { color: var(--error); font-size: .75rem; margin-top: 5px; }
.login-wrap .is-invalid { border-color: var(--error) !important; box-shadow: 0 0 0 3px rgba(239,68,68,.12) !important; }

.login-wrap .form-check { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; padding: 0; }
.login-wrap .form-check-input { width: 18px !important; height: 18px !important; border-radius: 5px !important; border: 1px solid var(--border) !important; background: #0d1526 !important; cursor: pointer; flex-shrink: 0; margin: 0 !important; }
.login-wrap .form-check-input:checked { background-color: var(--accent) !important; border-color: var(--accent) !important; }
.login-wrap .form-check-label { font-size: .82rem !important; color: var(--muted) !important; text-transform: none !important; letter-spacing: 0 !important; font-weight: 400 !important; cursor: pointer; margin: 0 !important; }

.btn-login { width: 100%; background: linear-gradient(135deg, var(--accent), #2563eb) !important; border: none !important; border-radius: 10px !important; padding: 14px !important; font-family: 'Sora', sans-serif !important; font-weight: 600 !important; font-size: .95rem !important; color: #fff !important; cursor: pointer; transition: transform .2s, box-shadow .2s !important; letter-spacing: .01em; }
.btn-login:hover { transform: translateY(-2px) !important; box-shadow: 0 10px 28px rgba(59,130,246,.35) !important; }

.lc-footer { margin-top: 24px; text-align: center; font-size: .78rem; color: var(--muted); }
.lc-footer a { color: var(--accent); text-decoration: none; }

@media (max-width: 768px) {
    .login-wrap { grid-template-columns: 1fr; }
    .login-left  { display: none; }
    .login-right { padding: 40px 24px; }
}
</style>

<div class="login-wrap">

    <!-- PANEL IZQUIERDO -->
    <div class="login-left">
        <div class="ll-top">
            <div class="ll-logo">
                <div class="logo-icon">📂</div>
                <div class="logo-name">
                    GestorArchivos
                    <span>SISTEMA DE GESTIÓN</span>
                </div>
            </div>
            <div class="ll-title">Bienvenido de<br>vuelta al <span class="grad">sistema</span></div>
            <p class="ll-desc">Accede a tu espacio de trabajo para gestionar, organizar y compartir archivos de forma segura.</p>
            <ul class="ll-features">
                <li><span class="fcheck">✓</span> Almacenamiento seguro con SHA-256</li>
                <li><span class="fcheck">✓</span> Control de versiones ilimitado</li>
                <li><span class="fcheck">✓</span> Permisos por usuario y rol</li>
                <li><span class="fcheck">✓</span> Auditoría completa de actividad</li>
                <li><span class="fcheck">✓</span> Servidor Oracle Cloud</li>
            </ul>
        </div>
        <div class="ll-bottom">
            <div class="ll-status">
                <div class="sdot"></div>
                Sistema operativo — 10.0.6.185
            </div>
        </div>
    </div>

    <!-- PANEL DERECHO -->
    <div class="login-right">
        <div class="login-card">

            <div class="lc-header">
                <h2>Iniciar sesión</h2>
                <p>Ingresa tus credenciales para acceder al sistema</p>
            </div>

            <?php if ($model->hasErrors()): ?>
            <!-- ── ALERTA DE ERROR ── -->
            <div class="login-error">
                <span class="err-icon">🔐</span>
                <div class="err-text">
                    <div class="err-title">Credenciales incorrectas</div>
                    <div class="err-sub">El correo o la contraseña no son válidos. Verifica e intenta de nuevo.</div>
                </div>
            </div>
            <?php endif; ?>

            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                    'template'     => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'col-form-label'],
                    'inputOptions' => ['class' => 'form-control'],
                    'errorOptions' => ['class' => 'invalid-feedback'],
                ],
            ]); ?>

                <?= $form->field($model, 'username')->textInput([
                    'autofocus'   => true,
                    'placeholder' => 'correo@ejemplo.com'
                ])->label('Correo electrónico') ?>

                <?= $form->field($model, 'password')->passwordInput([
                    'placeholder' => '••••••••'
                ])->label('Contraseña') ?>

                <?= $form->field($model, 'rememberMe')->checkbox([
                    'template' => "<div class=\"form-check\">{input} {label}</div>\n{error}",
                ])->label('Mantener sesión iniciada') ?>

                <div class="form-group">
                    <?= Html::submitButton('Iniciar sesión →', [
                        'class' => 'btn btn-primary btn-login',
                        'name'  => 'login-button'
                    ]) ?>
                </div>

            <?php ActiveForm::end(); ?>

            <div class="lc-footer">
                ¿Necesitas ayuda? <a href="/index.php?r=site/contact">Contacta al administrador</a>
            </div>

        </div>
    </div>

</div>