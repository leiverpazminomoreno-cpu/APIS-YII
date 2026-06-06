<?php
/** @var yii\web\View $this */
/** @var string $content */
use app\assets\AppAsset;
use yii\bootstrap5\Html;
AppAsset::register($this);
$this->beginPage();
$currentUser = Yii::$app->user->isGuest ? null : Yii::$app->user->identity;
$rol = $currentUser ? $currentUser->rol : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> — GestorArchivos</title>
    <?php $this->head() ?>
    <style>
        body { background: #0a0e1a !important; color: #e2e8f0; }
        .navbar { background: #0f172a !important; border-bottom: 1px solid #1e2d45; padding: .6rem 1.5rem; }
        .navbar-brand { font-weight: 700; font-size: 1.1rem; background: linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-link { color: #94a3b8 !important; font-size: .88rem; transition: color .2s; }
        .nav-link:hover { color: #e2e8f0 !important; }
        .rol-badge { font-size: .7rem; font-weight: 700; padding: .2rem .55rem; border-radius: 20px; margin-left: .4rem; vertical-align: middle; }
        .rol-admin    { background: rgba(239,68,68,.2);   color: #ef4444; }
        .rol-editor   { background: rgba(59,130,246,.2);  color: #3b82f6; }
        .rol-operador { background: rgba(245,158,11,.2);  color: #f59e0b; }
        .rol-lector   { background: rgba(16,185,129,.2);  color: #10b981; }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg,#3b82f6,#8b5cf6);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700; color: #fff;
            margin-right: .4rem; vertical-align: middle;
            overflow: hidden; flex-shrink: 0;
        }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .container { background: #0a0e1a !important; }
        footer.footer { background: #0f172a !important; border-top: 1px solid #1e2d45; color: #475569 !important; font-size: .8rem; }
        .breadcrumb { background: transparent !important; }
        .breadcrumb-item a { color: #3b82f6 !important; }
        .breadcrumb-item.active { color: #64748b !important; }
        .alert-success { background: rgba(16,185,129,.15) !important; border-color: #10b981 !important; color: #6ee7b7 !important; }
        .alert-danger  { background: rgba(239,68,68,.15)  !important; border-color: #ef4444 !important; color: #fca5a5 !important; }
        .alert-info    { background: rgba(59,130,246,.15) !important; border-color: #3b82f6 !important; color: #93c5fd !important; }
        .dropdown-menu { background: #0f172a !important; border: 1px solid #1e2d45 !important; }
        .dropdown-item { color: #e2e8f0 !important; }
        .dropdown-item:hover { background: #1e2d45 !important; }
    </style>
</head>
<body>
<?php $this->beginBody() ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <?= Html::a('🗂️ GestorArchivos', ['/site/index'], ['class' => 'navbar-brand']) ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-main">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav-main">
            <ul class="navbar-nav me-auto">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <li class="nav-item"><?= Html::a('🏠 Inicio',    ['/site/index'],     ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('📄 Archivos',  ['/archivo/index'],  ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('🗂️ Carpetas',  ['/carpeta/index'],  ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('🏷️ Etiquetas', ['/etiqueta/index'], ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('🕓 Versiones', ['/version/index'],  ['class' => 'nav-link']) ?></li>
                    <?php if ($rol === 'admin' || $rol === 'editor'): ?>
                    <li class="nav-item"><?= Html::a('🔒 Permisos',  ['/permiso/index'],  ['class' => 'nav-link']) ?></li>
                    <?php endif; ?>
                    <?php if ($rol === 'admin'): ?>
                    <li class="nav-item"><?= Html::a('👥 Usuarios',  ['/usuario/index'],  ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('📋 Actividad', ['/actividad/index'],['class' => 'nav-link']) ?></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (Yii::$app->user->isGuest): ?>
                    <li class="nav-item"><?= Html::a('🔐 Iniciar sesión', ['/site/login'], ['class' => 'nav-link']) ?></li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                            <span class="user-avatar">
                                <?php if (!empty($currentUser->foto) && file_exists(Yii::getAlias('@webroot/') . $currentUser->foto)): ?>
                                    <img src="/<?= Html::encode($currentUser->foto) ?>" alt="foto">
                                <?php else: ?>
                                    <?= strtoupper(substr($currentUser->nombre, 0, 1)) ?>
                                <?php endif; ?>
                            </span>
                            <?= Html::encode($currentUser->nombre) ?>
                            <span class="rol-badge rol-<?= $rol ?>"><?= strtoupper($rol) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text" style="color:#64748b;font-size:.78rem;">
                                    <?= Html::encode($currentUser->email) ?>
                                </span>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/index.php?r=usuario/perfil" style="color:#e2e8f0;">👤 Mi Perfil</a>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:#1e2d45;"></li>
                            <li>
                                <form method="post" action="/index.php?r=site/logout">
                                    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                                    <button type="submit" class="dropdown-item" style="color:#ef4444;background:none;border:none;width:100%;text-align:left;padding:.45rem 1rem;cursor:pointer;font-family:inherit;font-size:.88rem;">
                                        🚪 Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main role="main">
    <div class="container" style="padding-top:1.5rem;padding-bottom:2rem;">
        <?php if (isset($this->params['breadcrumbs'])): ?>
            <nav aria-label="breadcrumb" style="margin-bottom:1rem;">
                <ol class="breadcrumb">
                    <?php foreach ($this->params['breadcrumbs'] as $crumb): ?>
                        <?php if (is_array($crumb)): ?>
                            <li class="breadcrumb-item"><?= Html::a(Html::encode($crumb['label']), $crumb['url']) ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item active"><?= Html::encode($crumb) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        <?php endif; ?>
        <?= $content ?>
    </div>
</main>

<footer class="footer py-3">
    <div class="container text-center">
        <span>GestorArchivos &copy; <?= date('Y') ?> — Universidad Técnica "Luis Vargas Torres"</span>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>