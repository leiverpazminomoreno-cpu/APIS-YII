<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Acerca del Sistema';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php $this->registerCss("
    body { background-color: #0a0e1a !important; }
    .container { max-width: 100% !important; padding: 0 !important; }
    .container > h1 { display: none; }
") ?>
<?php $this->registerCss("
    body { background-color: #0a0e1a !important; }
    .container { 
        max-width: 960px !important; 
        margin: 0 auto !important;
        padding: 0 !important;
        background-color: #0a0e1a !important;
    }
") ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

:root {
    --bg:       #0a0e1a;
    --surface:  #111827;
    --border:   #1e2d45;
    --accent:   #3b82f6;
    --accent2:  #06b6d4;
    --text:     #e2e8f0;
    --muted:    #64748b;
    --success:  #10b981;
}

.about-wrap {
    font-family: 'Sora', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding: 0;
    margin: -20px -20px 0;
}

/* ── HERO ── */
.about-hero {
    position: relative;
    overflow: hidden;
    padding: 80px 60px 70px;
    background: linear-gradient(135deg, #0a0e1a 0%, #0f172a 50%, #0a1628 100%);
    border-bottom: 1px solid var(--border);
}
.about-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 60% 50% at 80% 20%, rgba(59,130,246,.15) 0%, transparent 70%),
        radial-gradient(ellipse 40% 40% at 10% 80%, rgba(6,182,212,.10) 0%, transparent 70%);
    pointer-events: none;
}
.about-hero::after {
    content: '';
    position: absolute;
    top: -1px; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--accent), var(--accent2), var(--accent));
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
    margin-bottom: 28px;
}
.hero-badge span { width:7px; height:7px; border-radius:50%; background:var(--success); display:inline-block; animation: pulse 2s infinite; }

@keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:.5; transform:scale(1.4); }
}

.about-hero h1 {
    font-size: clamp(2rem, 4vw, 3.2rem);
    font-weight: 700;
    line-height: 1.15;
    margin: 0 0 18px;
    letter-spacing: -.02em;
}
.about-hero h1 .grad {
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.about-hero p {
    font-size: 1.05rem;
    color: var(--muted);
    max-width: 560px;
    line-height: 1.75;
    margin: 0;
    font-weight: 300;
}

.hero-version {
    position: absolute;
    top: 36px; right: 60px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    color: var(--muted);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 4px 10px;
}

/* ── MAIN CONTENT ── */
.about-body {
    padding: 60px 60px 80px;
    max-width: 1100px;
}

/* ── SECTION TITLE ── */
.section-label {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px;
    letter-spacing: .15em;
    color: var(--accent);
    text-transform: uppercase;
    margin-bottom: 20px;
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

/* ── FEATURE GRID ── */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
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
    margin-bottom: 18px;
    background: rgba(59,130,246,.1);
    border: 1px solid rgba(59,130,246,.2);
}
.feature-card h3 {
    font-size: .95rem;
    font-weight: 600;
    margin: 0 0 8px;
    color: var(--text);
}
.feature-card p {
    font-size: .85rem;
    color: var(--muted);
    line-height: 1.65;
    margin: 0;
    font-weight: 300;
}

/* ── TECH STACK ── */
.tech-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 60px;
}
.tech-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 18px;
    font-size: .85rem;
    font-weight: 500;
    transition: border-color .2s;
}
.tech-pill:hover { border-color: rgba(59,130,246,.4); }
.tech-pill .dot {
    width: 8px; height: 8px; border-radius: 50%;
}

/* ── DB SCHEMA PREVIEW ── */
.schema-box {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 60px;
}
.schema-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    background: rgba(255,255,255,.02);
}
.schema-header .dot { width:10px; height:10px; border-radius:50%; }
.schema-header span { font-family:'JetBrains Mono',monospace; font-size:11px; color:var(--muted); margin-left:6px; }
.schema-tables {
    display: flex;
    flex-wrap: wrap;
    gap: 0;
}
.schema-table {
    padding: 20px 24px;
    border-right: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    min-width: 160px;
}
.schema-table:nth-child(4n) { border-right: none; }
.schema-table .tname {
    font-family: 'JetBrains Mono', monospace;
    font-size: .8rem;
    color: var(--accent2);
    font-weight: 500;
    margin-bottom: 10px;
}
.schema-table .tfields { list-style: none; padding: 0; margin: 0; }
.schema-table .tfields li {
    font-family: 'JetBrains Mono', monospace;
    font-size: .72rem;
    color: var(--muted);
    padding: 2px 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.schema-table .tfields li .pk { color: #f59e0b; font-size: .65rem; }
.schema-table .tfields li .fk { color: var(--accent); font-size: .65rem; }

/* ── STATS ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 60px;
}
.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px;
    text-align: center;
}
.stat-card .num {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    display: block;
    line-height: 1;
    margin-bottom: 8px;
}
.stat-card .label {
    font-size: .78rem;
    color: var(--muted);
    font-weight: 300;
}

/* ── FOOTER ── */
.about-footer {
    border-top: 1px solid var(--border);
    padding: 20px 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.about-footer .file-path {
    font-family: 'JetBrains Mono', monospace;
    font-size: .75rem;
    color: var(--muted);
}
.about-footer .version-tag {
    font-family: 'JetBrains Mono', monospace;
    font-size: .75rem;
    color: var(--accent);
    background: rgba(59,130,246,.1);
    border: 1px solid rgba(59,130,246,.2);
    border-radius: 4px;
    padding: 2px 8px;
}

@media (max-width: 768px) {
    .about-hero, .about-body, .about-footer { padding-left: 24px; padding-right: 24px; }
    .hero-version { display: none; }
    .stats-row { grid-template-columns: repeat(2,1fr); }
    .schema-table:nth-child(4n) { border-right: 1px solid var(--border); }
    .schema-table:nth-child(2n) { border-right: none; }
}
</style>

<div class="about-wrap">

    <!-- HERO -->
    <div class="about-hero">
        <div class="hero-version">v1.0.0</div>
        <div class="hero-badge"><span></span> Sistema Activo — Oracle Cloud</div>
        <h1>Sistema de<br><span class="grad">Gestión de Archivos</span></h1>
        <p>Plataforma centralizada para almacenar, organizar y compartir archivos de forma segura, con control de versiones, permisos por usuario y auditoría completa de actividad.</p>
    </div>

    <!-- BODY -->
    <div class="about-body">

        <!-- STATS -->
        <div class="section-label">Resumen del sistema</div>
        <div class="stats-row">
            <div class="stat-card"><span class="num">8</span><span class="label">Tablas en la BD</span></div>
            <div class="stat-card"><span class="num">3</span><span class="label">Roles de usuario</span></div>
            <div class="stat-card"><span class="label" style="font-size:1.6rem;font-weight:700;color:#e2e8f0;display:block;margin-bottom:8px;">5 GB</span><span class="label">Cuota por usuario</span></div>
            <div class="stat-card"><span class="num">∞</span><span class="label">Versiones por archivo</span></div>
        </div>

        <!-- FEATURES -->
        <div class="section-label">Funcionalidades</div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📁</div>
                <h3>Carpetas jerárquicas</h3>
                <p>Organiza tus archivos en carpetas y subcarpetas con profundidad ilimitada.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📤</div>
                <h3>Gestión de archivos</h3>
                <p>Sube, descarga y elimina archivos de cualquier tipo con verificación de integridad SHA-256.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Control de permisos</h3>
                <p>Comparte archivos con otros usuarios asignando niveles de acceso: lectura, escritura o admin.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🕓</div>
                <h3>Historial de versiones</h3>
                <p>Cada modificación genera una nueva versión. Consulta y restaura cualquier versión anterior.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏷️</div>
                <h3>Etiquetas</h3>
                <p>Clasifica y filtra archivos mediante etiquetas de color personalizadas.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Auditoría de actividad</h3>
                <p>Registro completo de todas las acciones: subidas, descargas, ediciones y accesos.</p>
            </div>
        </div>

        <!-- DB SCHEMA -->
        <div class="section-label">Esquema de base de datos</div>
        <div class="schema-box">
            <div class="schema-header">
                <div class="dot" style="background:#ef4444"></div>
                <div class="dot" style="background:#f59e0b;margin-left:4px"></div>
                <div class="dot" style="background:#10b981;margin-left:4px"></div>
                <span>gestion_archivos — MySQL</span>
            </div>
            <div class="schema-tables">
                <div class="schema-table">
                    <div class="tname">usuarios</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li>nombre</li>
                        <li>email</li>
                        <li>rol</li>
                        <li>cuota_bytes</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">archivos</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li><span class="fk">FK</span> usuario_id</li>
                        <li><span class="fk">FK</span> carpeta_id</li>
                        <li>nombre</li>
                        <li>hash_sha256</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">carpetas</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li><span class="fk">FK</span> usuario_id</li>
                        <li><span class="fk">FK</span> padre_id</li>
                        <li>nombre</li>
                        <li>ruta</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">versiones</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li><span class="fk">FK</span> archivo_id</li>
                        <li>numero_version</li>
                        <li>hash_sha256</li>
                        <li>tamano_bytes</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">permisos</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li><span class="fk">FK</span> archivo_id</li>
                        <li><span class="fk">FK</span> usuario_id</li>
                        <li>nivel</li>
                        <li>expira_en</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">etiquetas</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li>nombre</li>
                        <li>color</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">etiquetas_archivos</div>
                    <ul class="tfields">
                        <li><span class="fk">FK</span> archivo_id</li>
                        <li><span class="fk">FK</span> etiqueta_id</li>
                    </ul>
                </div>
                <div class="schema-table">
                    <div class="tname">actividad</div>
                    <ul class="tfields">
                        <li><span class="pk">PK</span> id</li>
                        <li><span class="fk">FK</span> usuario_id</li>
                        <li><span class="fk">FK</span> archivo_id</li>
                        <li>accion</li>
                        <li>ip_address</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- TECH STACK -->
        <div class="section-label">Tecnologías</div>
        <div class="tech-row">
            <div class="tech-pill"><div class="dot" style="background:#4f46e5"></div> PHP 8 + Yii2</div>
            <div class="tech-pill"><div class="dot" style="background:#00758f"></div> MySQL 8</div>
            <div class="tech-pill"><div class="dot" style="background:#f05032"></div> Oracle Cloud</div>
            <div class="tech-pill"><div class="dot" style="background:#e44d26"></div> Ubuntu Server</div>
            <div class="tech-pill"><div class="dot" style="background:#3b82f6"></div> MySQL Workbench</div>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="about-footer">
        <span class="file-path"><?= __FILE__ ?></span>
        <span class="version-tag">v1.0.0</span>
    </div>

</div>