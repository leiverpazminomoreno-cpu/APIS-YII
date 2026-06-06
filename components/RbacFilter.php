<?php
namespace app\components;
use Yii;
use yii\base\ActionFilter;
use yii\web\ForbiddenHttpException;

class RbacFilter extends ActionFilter
{
    const OPERADOR_ACTIONS = ['index', 'view', 'create', 'papelera', 'logout', 'download', 'perfil'];
    const LECTOR_ACTIONS   = ['index', 'view', 'logout', 'perfil'];

    public function beforeAction($action)
    {
        $user = Yii::$app->user;
        if ($user->isGuest) return parent::beforeAction($action);

        $rol        = $user->identity->rol ?? 'usuario';
        $actionId   = $action->id;
        $controller = $action->controller->id;

        // Admin puede todo
        if ($rol === 'admin') return parent::beforeAction($action);

        // Editor: puede todo menos eliminar/toggle usuarios
        if ($rol === 'editor') {
            if ($controller === 'usuario' && in_array($actionId, ['delete', 'toggle'])) {
                throw new ForbiddenHttpException('No tienes permiso para realizar esta acción.');
            }
            return parent::beforeAction($action);
        }

        // Operador: index, view, create, papelera, logout, download
        if ($rol === 'operador') {
            if (!in_array($actionId, self::OPERADOR_ACTIONS)) {
                throw new ForbiddenHttpException('Tu rol de Operador no permite esta acción.');
            }
            return parent::beforeAction($action);
        }

        // Usuario/lector: solo index, view, logout
        if ($rol === 'usuario' || $rol === 'lector') {
            if (!in_array($actionId, self::LECTOR_ACTIONS)) {
                throw new ForbiddenHttpException('No tienes permiso para realizar esta acción.');
            }
            return parent::beforeAction($action);
        }

        throw new ForbiddenHttpException('Acceso denegado.');
    }
}
