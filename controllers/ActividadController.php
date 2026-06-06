<?php

namespace app\controllers;

use Yii;
use app\models\Actividad;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\components\RbacFilter;
class ActividadController extends Controller
{
    public function behaviors()
    {
        return [
            'rbac' => ['class' => RbacFilter::class],
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['@']]]],
        ];
    }

    public function actionIndex()
    {
        $actividades = Actividad::find()
            ->where(['usuario_id' => Yii::$app->user->id])
            ->orderBy(['fecha' => SORT_DESC])
            ->limit(200)
            ->all();

        // Estadísticas
        $stats = Actividad::find()
            ->select(['accion', 'COUNT(*) as total'])
            ->where(['usuario_id' => Yii::$app->user->id])
            ->groupBy('accion')
            ->asArray()
            ->all();

        return $this->render('index', compact('actividades', 'stats'));
    }

    public function actionClear()
    {
        Actividad::deleteAll(['usuario_id' => Yii::$app->user->id]);
        Yii::$app->session->setFlash('success', '🧹 Historial limpiado.');
        return $this->redirect(['index']);
    }
}