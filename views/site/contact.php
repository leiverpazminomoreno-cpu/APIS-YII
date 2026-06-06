<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Contacto';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    body { background-color: #0a0e1a !important; }
    .container { max-width: 960px !important; margin: 0 auto !important; padding: 0 !important; background-color: #0a0e1a !important; }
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

.contact-wrap {
    font-family: 'Sora', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding: 0;
    margin: -20px -20px 0;
}

.contact-hero {
    position: relative;
    overflow: hidden;
    padding: 60px 60px 50px;
    background: linear-gradient(135deg, #0a0e1a 0%, #0f172a 60%, #0a1628 100%);
    border-bottom: 1px solid var(--border);
}
.contact-hero::after {
    content: '';
    position: absolute;
    top: -1px; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--accent), var(--accent2), var(--accent));
}
.contact-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 50% 60% at 90% 10%, rgba(59,130,246,.12) 0%, transparent 70%),
        radial-gradient(ellipse 30% 40% at 5% 90%, rgba(6,182,212,.08) 0%, transparent 70%);
    pointer-events: none;
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(59,130,246,.12);
    border: 1px solid rgba(59,130,246,.3);
    border-radius: 50px;
    padding: 6px 16px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    color: var(--accent2);
    letter-spacing: .08em;
    margin-bottom: 20px;
}
.contact-hero h1 {
    font-size: clamp(1.8rem, 3vw, 2.8rem);
    font-weight: 700;
    margin: 0 0 12px;
    letter-spacing: -.02em;
}
.contact-hero h1 .grad {
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.contact-hero p {
    font-size: .95rem;
    color: var(--muted);
    max-width: 500px;
    line-height: 1.7;
    margin: 0;
    font-weight: 300;
}

.contact-body {
    padding: 50px 60px 80px;
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 40px;
    align-items: start;
}

.form-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 36px;
}
.form-card h2 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 28px;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 10px;
}
.form-card h2::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

.contact-wrap .form-group,
.contact-wrap .mb-3 { margin-bottom: 20px; }

.contact-wrap label {
    font-size: .78rem;
    font-weight: 600;
    color: var(--muted);
    letter-spacing: .05em;
    text-transform: uppercase;
    margin-bottom: 8px;
    display: block;
}
.contact-wrap .form-control {
    background: #0d1526 !important;
    border: 1px solid var(--border) !important;
    border-radius: 10px !important;
    color: var(--text) !important;
    font-family: 'Sora', sans-serif !important;
    font-size: .9rem !important;
    padding: 12px 16px !important;
    transition: border-color .2s, box-shadow .2s !important;
}
.contact-wrap .form-control:focus {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(59,130,246,.15) !important;
    outline: none !important;
    background: #0f1a2e !important;
}
.contact-wrap .form-control::placeholder { color: #374151 !important; }
.contact-wrap textarea.form-control { resize: vertical; min-height: 130px; }

.contact-wrap .btn-primary {
    background: linear-gradient(135deg, var(--accent), #2563eb) !important;
    border: none !important;
    border-radius: 10px !important;
    padding: 13px 32px !important;
    font-family: 'Sora', sans-serif !important;
    font-weight: 600 !important;
    font-size: .9rem !important;
    color: #fff !important;
    cursor: pointer;
    transition: transform .2s, box-shadow .2s !important;
    width: 100%;
    margin-top: 8px;
}
.contact-wrap .btn-primary:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 24px rgba(59,130,246,.3) !important;
}

.contact-wrap .invalid-feedback { color: var(--error); font-size: .78rem; margin-top: 4px; }
.contact-wrap .is-invalid { border-color: var(--error) !important; }

.contact-wrap .alert-success {
    background: rgba(16,185,129,.1) !important;
    border: 1px solid rgba(16,185,129,.3) !important;
    border-radius: 12px !important;
    color: var(--success) !important;
    padding: 18px 22px !important;
    font-size: .9rem;
    margin-bottom: 20px;
}

.info-panel { display: flex; flex-direction: column; gap: 16px; }

.info-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px;
    transition: border-color .25s;
}
.info-card:hover { border-color: rgba(59,130,246,.4); }

.info-card .ic-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.info-card .ic-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    background: rgba(59,130,246,.1);
    border: 1px solid rgba(59,130,246,.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.info-card .ic-title { font-size: .85rem; font-weight: 600; color: var(--text); }
.info-card .ic-sub  { font-size: .78rem; color: var(--muted); line-height: 1.8; }

.schedule-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 7px 0;
    border-bottom: 1px solid var(--border);
    font-size: .78rem;
}
.schedule-row:last-child { border-bottom: none; }
.schedule-row .day  { color: var(--muted); }
.schedule-row .time { font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--text); }
.badge-open   { background: rgba(16,185,129,.15); color: var(--success); border-radius: 4px; padding: 2px 7px; font-size: .65rem; font-family: 'JetBrains Mono', monospace; }
.badge-closed { background: rgba(239,68,68,.1);   color: var(--error);   border-radius: 4px; padding: 2px 7px; font-size: .65rem; font-family: 'JetBrains Mono', monospace; }

.status-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    font-size: .8rem;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
}
.status-row:last-child { border-bottom: none; }
.status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.status-val { margin-left: auto; font-family: 'JetBrains Mono', monospace; font-size: .72rem; }

.contact-footer {
    border-top: 1px solid var(--border);
    padding: 18px 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.contact-footer .fp { font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--muted); }
.contact-footer .vt { font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--accent); background: rgba(59,130,246,.1); border: 1px solid rgba(59,130,246,.2); border-radius: 4px; padding: 2px 8px; }

@media (max-width: 768px) {
    .contact-hero, .contact-footer { padding-left: 24px; padding-right: 24px; }
    .contact-body { grid-template-columns: 1fr; padding: 30px 24px 60px; }
}
</style>

<div class="contact-wrap">

    <div class="contact-hero">
        <div class="hero-badge">✉️ &nbsp;Soporte y Contacto</div>
        <h1>Ponte en <span class="grad">Contacto</span></h1>
        <p>¿Tienes dudas sobre el sistema de gestión de archivos? Completa el formulario y te responderemos a la brevedad.</p>
    </div>

    <div class="contact-body">

        <div class="form-card">
            <h2>Enviar mensaje</h2>

            <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>

                <div class="alert alert-success">
                    ✅ &nbsp;Mensaje enviado correctamente. Te responderemos pronto.
                </div>
                <?php if (Yii::$app->mailer->useFileTransport): ?>
                    <p style="font-size:.8rem;color:var(--muted);">
                        Modo desarrollo: correo guardado en
                        <code style="color:var(--accent2)"><?= Yii::getAlias(Yii::$app->mailer->fileTransportPath) ?></code>
                    </p>
                <?php endif; ?>

            <?php else: ?>

                <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                    <?= $form->field($model, 'name')->textInput([
                        'autofocus'   => true,
                        'placeholder' => 'Tu nombre completo'
                    ]) ?>

                    <?= $form->field($model, 'email')->input('email', [
                        'placeholder' => 'correo@ejemplo.com'
                    ]) ?>

                    <?= $form->field($model, 'subject')->textInput([
                        'placeholder' => 'Asunto del mensaje'
                    ]) ?>

                    <?= $form->field($model, 'body')->textarea([
                        'rows'        => 6,
                        'placeholder' => 'Escribe tu mensaje aquí...'
                    ]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Enviar mensaje &rarr;', [
                            'class' => 'btn btn-primary',
                            'name'  => 'contact-button'
                        ]) ?>
                    </div>

                <?php ActiveForm::end(); ?>

            <?php endif; ?>
        </div>

        <div class="info-panel">

            <div class="info-card">
                <div class="ic-header">
                    <div class="ic-icon">📍</div>
                    <div class="ic-title">Información de contacto</div>
                </div>
                <div class="ic-sub">
                    📧 &nbsp;leiver.pazmino.moreno@utlvte.edu.ec<br>
                    📞 &nbsp;+593 99 754 9881<br>
                    🌐 &nbsp;Oracle Cloud — Ubuntu Server<br>
                </div>
            </div>

            <div class="info-card">
                <div class="ic-header">
                    <div class="ic-icon">🕐</div>
                    <div class="ic-title">Horario de atención</div>
                </div>
                <div class="schedule-row">
                    <span class="day">Lunes — Viernes</span>
                    <span class="time">08:00 – 18:00</span>
                    <span class="badge-open">ABIERTO</span>
                </div>
                <div class="schedule-row">
                    <span class="day">Sábado</span>
                    <span class="time">09:00 – 13:00</span>
                    <span class="badge-open">ABIERTO</span>
                </div>
                <div class="schedule-row">
                    <span class="day">Domingo</span>
                    <span class="time">—</span>
                    <span class="badge-closed">CERRADO</span>
                </div>
            </div>

            <div class="info-card">
                <div class="ic-header">
                    <div class="ic-icon">🟢</div>
                    <div class="ic-title">Estado del sistema</div>
                </div>
                <div class="status-row">
                    <div class="status-dot" style="background:#10b981"></div>
                    <span>Servidor MySQL</span>
                    <span class="status-val" style="color:#10b981">Operativo</span>
                </div>
                <div class="status-row">
                    <div class="status-dot" style="background:#10b981"></div>
                    <span>API REST</span>
                    <span class="status-val" style="color:#10b981">Operativo</span>
                </div>
                <div class="status-row">
                    <div class="status-dot" style="background:#10b981"></div>
                    <span>Almacenamiento</span>
                    <span class="status-val" style="color:#10b981">Operativo</span>
                </div>
                <div class="status-row">
                    <div class="status-dot" style="background:#f59e0b"></div>
                    <span>Backups</span>
                    <span class="status-val" style="color:#f59e0b">En proceso</span>
                </div>
            </div>

        </div>
    </div>

    <div class="contact-footer">
        <span class="fp"><?= __FILE__ ?></span>
        <span class="vt">v1.0.0</span>
    </div>

</div>