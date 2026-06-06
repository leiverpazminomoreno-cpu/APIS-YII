<?php

/** @var yii\web\View $this */

$this->title = 'Sistema de Gestión de Archivos';

$this->registerCss("
    body { background-color: #0a0e1a !important; }
    .container { max-width: 960px !important; margin: 0 auto !important; padding: 0 !important; background-color: #0a0e1a !important; }
");
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');

:root {
    --bg:      #0a0e1a;
    --surface: #111827;
    --border:  #1e2d45;
    --accent:  #3b82f6;
    --accent2: #06b6d4;
    --text:    #e2e8f0;
    --muted:   #64748b;
    --success: #10b981;
}

.index-wrap {
    font-family: 'Sora', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding: 0;
    margin: -20px -20px 0;
}

/* ── HERO ── */
.index-hero {
    position: relative;
    overflow: hidden;
    padding: 90px 60px 80px;
    background: linear-gradient(135deg, #0a0e1a 0%, #0f172a 50%, #0a1628 100%);
    border-bottom: 1px solid var(--border);
    text-align: center;
}
.index-hero::after {
    content: '';
    position: absolute;
    top: -1px; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--accent), var(--accent2), var(--accent));
}
.index-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 70% 60% at 50% 0%, rgba(59,130,246,.18) 0%, transparent 70%),
        radial-gradient(ellipse 40% 40% at 10% 90%, rgba(6,182,212,.10) 0%, transparent 70%),
        radial-gradient(ellipse 40% 40% at 90% 90%, rgba(59,130,246,.08) 0%, transparent 70%);
    pointer-events: none;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(59,130,246,.12);
    border: 1px solid rgba(59,130,246,.3);
    border-radius: 50px;
    padding: 6px 18px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    color: var(--accent2);
    letter-spacing: .08em;
    margin-bottom: 30px;
}
.hero-badge .dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--success);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:.4; transform:scale(1.5); }
}

.index-hero h1 {
    font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 800;
    line-height: 1.12;
    margin: 0 0 20px;
    letter-spacing: -.03em;
}
.index-hero h1 .grad {
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.index-hero .subtitle {
    font-size: 1.05rem;
    color: var(--muted);
    max-width: 540px;
    margin: 0 auto 40px;
    line-height: 1.75;
    font-weight: 300;
}

.hero-actions {
    display: flex;
    gap: 14px;
    justify-content: center;
    flex-wrap: wrap;
}
.btn-hero-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--accent), #2563eb);
    color: #fff !important;
    border: none;
    border-radius: 12px;
    padding: 14px 28px;
    font-family: 'Sora', sans-serif;
    font-weight: 600;
    font-size: .95rem;
    text-decoration: none !important;
    transition: transform .2s, box-shadow .2s;
}
.btn-hero-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(59,130,246,.35);
}
.btn-hero-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: var(--text) !important;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px 28px;
    font-family: 'Sora', sans-serif;
    font-weight: 500;
    font-size: .95rem;
    text-decoration: none !important;
    transition: border-color .2s, background .2s;
}
.btn-hero-secondary:hover {
    border-color: rgba(59,130,246,.4);
    background: rgba(59,130,246,.06);
}

/* ── STATS BAR ── */
.stats-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-bottom: 1px solid var(--border);
}
.stat-item {
    padding: 28px 24px;
    text-align: center;
    border-right: 1px solid var(--border);
}
.stat-item:last-child { border-right: none; }
.stat-item .num {
    font-size: 1.9rem;
    font-weight: 700;
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: block;
    line-height: 1;
    margin-bottom: 6px;
}
.stat-item .lbl { font-size: .75rem; color: var(--muted); font-weight: 300; }

/* ── BODY ── */
.index-body { padding: 60px 60px 80px; }

.section-label {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: .15em;
    color: var(--accent);
    text-transform: uppercase;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-label::after {
    content: '';
    flex: 1;
    max-width: 60px;
    height: 1px;
    background: var(--accent);
    opacity: .4;
}

/* ── FEATURE CARDS ── */
.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 60px;
}
.feature-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 28px;
    position: relative;
    overflow: hidden;
    transition: border-color .25s, transform .25s;
}
.feature-card:hover {
    border-color: rgba(59,130,246,.4);
    transform: translateY(-3px);
}
.feature-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    opacity: 0;
    transition: opacity .25s;
}
.feature-card:hover::before { opacity: 1; }
.feature-icon {
    width: 44px; height: 44px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    margin-bottom: 16px;
    background: rgba(59,130,246,.1);
    border: 1px solid rgba(59,130,246,.2);
}
.feature-card h3 { font-size: .95rem; font-weight: 600; margin: 0 0 8px; }
.feature-card p  { font-size: .83rem; color: var(--muted); line-height: 1.65; margin: 0; font-weight: 300; }

/* ── QUICK ACCESS ── */
.quick-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
.quick-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px;
    text-decoration: none !important;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: border-color .25s, transform .2s;
}
.quick-card:hover {
    border-color: rgba(59,130,246,.4);
    transform: translateY(-2px);
}
.quick-card .qicon {
    width: 46px; height: 46px;
    border-radius: 12px;
    background: rgba(59,130,246,.1);
    border: 1px solid rgba(59,130,246,.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.quick-card .qtitle { font-size: .9rem; font-weight: 600; color: var(--text); margin-bottom: 2px; }
.quick-card .qsub   { font-size: .75rem; color: var(--muted); }
.quick-card .qarrow { margin-left: auto; color: var(--muted); font-size: 1.1rem; }

/* ── FOOTER ── */
.index-footer {
    border-top: 1px solid var(--border);
    padding: 18px 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.index-footer .fp { font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--muted); }
.index-footer .vt { font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--accent); background: rgba(59,130,246,.1); border: 1px solid rgba(59,130,246,.2); border-radius: 4px; padding: 2px 8px; }

@media (max-width: 768px) {
    .index-hero  { padding: 60px 24px 50px; }
    .index-body  { padding: 40px 24px 60px; }
    .index-footer{ padding: 18px 24px; }
    .stats-bar   { grid-template-columns: repeat(2,1fr); }
    .stat-item:nth-child(2) { border-right: none; }
    .features-grid, .quick-grid { grid-template-columns: 1fr; }
}
</style>

<div class="index-wrap">

    <!-- HERO -->
    <div class="index-hero">
        <div class="hero-badge"><div class="dot"></div> Sistema Activo — Oracle Cloud</div>
        <h1>Gestiona tus archivos<br><span class="grad">de forma inteligente</span></h1>
        <p class="subtitle">Plataforma centralizada para almacenar, organizar y compartir archivos con control de versiones, permisos y auditoría completa.</p>
        <div class="hero-actions">
            <a href="/index.php?r=site%2Flogin" class="btn-hero-primary">🚀 &nbsp;Iniciar sesión</a>
            <a href="/index.php?r=site%2Fabout" class="btn-hero-secondary">📖 &nbsp;Conocer más</a>
        </div>
    </div>

    <!-- STATS BAR -->
    <div class="stats-bar">
        <div class="stat-item"><span class="num">8</span><span class="lbl">Tablas en BD</span></div>
        <div class="stat-item"><span class="num">3</span><span class="lbl">Roles de usuario</span></div>
        <div class="stat-item"><span class="num" style="font-size:1.5rem">5 GB</span><span class="lbl">Cuota por usuario</span></div>
        <div class="stat-item"><span class="num">∞</span><span class="lbl">Versiones por archivo</span></div>
    </div>

    <!-- BODY -->
    <div class="index-body">

        <!-- FUNCIONALIDADES -->
        <div class="section-label">Funcionalidades principales</div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📁</div>
                <h3>Carpetas jerárquicas</h3>
                <p>Organiza tus archivos en carpetas y subcarpetas con profundidad ilimitada.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Control de permisos</h3>
                <p>Comparte archivos con niveles de acceso: lectura, escritura o administrador.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🕓</div>
                <h3>Historial de versiones</h3>
                <p>Cada modificación genera una nueva versión. Restaura cualquier versión anterior.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏷️</div>
                <h3>Etiquetas</h3>
                <p>Clasifica y filtra archivos mediante etiquetas de color personalizadas.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Auditoría</h3>
                <p>Registro completo de todas las acciones: subidas, descargas y accesos.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">☁️</div>
                <h3>Almacenamiento seguro</h3>
                <p>Archivos verificados con hash SHA-256 alojados en Oracle Cloud.</p>
            </div>
        </div>

        <!-- ACCESO RÁPIDO -->
        <div class="section-label">Acceso rápido</div>
        <div class="quick-grid">
            <a href="/index.php?r=site%2Fabout" class="quick-card">
                <div class="qicon">ℹ️</div>
                <div>
                    <div class="qtitle">Acerca del sistema</div>
                    <div class="qsub">Ver detalles y tecnologías</div>
                </div>
                <span class="qarrow">→</span>
            </a>
            <a href="/index.php?r=site%2Fcontact" class="quick-card">
                <div class="qicon">✉️</div>
                <div>
                    <div class="qtitle">Contacto</div>
                    <div class="qsub">Enviar mensaje al equipo</div>
                </div>
                <span class="qarrow">→</span>
            </a>
            <a href="/index.php?r=site%2Flogin" class="quick-card">
                <div class="qicon">🔐</div>
                <div>
                    <div class="qtitle">Iniciar sesión</div>
                    <div class="qsub">Acceder al sistema</div>
                </div>
                <span class="qarrow">→</span>
            </a>
        </div>

    </div>

    <div class="index-footer">
        <span class="vt">v1.0.0</span>
    </div>

</div>