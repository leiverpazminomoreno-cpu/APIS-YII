<?php

namespace app\controllers;

use Yii;
use app\models\Carpeta;
use app\models\Actividad;
use yii\web\Controller;
use app\components\RbacFilter;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class CarpetaController extends Controller
{
    public function behaviors()
    {
        return [
            'rbac' => ['class' => RbacFilter::class],
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['@']]]],
            'verbs'  => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]],
        ];
    }

    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        if ($user->rol === 'admin' || $user->rol === 'editor') {
            $carpetas = Carpeta::find()
                ->where(['usuario_id' => Yii::$app->user->id])
                ->orderBy(['ruta' => SORT_ASC])
                ->all();
        } else {
            // Operador y usuario ven todas las carpetas
            $carpetas = Carpeta::find()
                ->orderBy(['ruta' => SORT_ASC])
                ->all();
        }
        return $this->render('index', compact('carpetas'));
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $subcarpetas = Carpeta::find()
            ->where(['padre_id' => $id, 'usuario_id' => Yii::$app->user->id])
            ->orderBy(['nombre' => SORT_ASC])
            ->all();
        $archivos = \app\models\Archivo::find()
            ->where(['carpeta_id' => $id, 'eliminado' => 0])
            ->orderBy(['creado_en' => SORT_DESC])
            ->all();
        return $this->render('view', compact('model', 'subcarpetas', 'archivos'));
    }

    public function actionCreate($padre_id = null)
    {
        $model = new Carpeta();
        $model->usuario_id = Yii::$app->user->id;
        $model->padre_id   = $padre_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // ✅ Registrar actividad como subida (creación)
            Actividad::registrar('subida', null);
            Yii::$app->session->setFlash('success', '✅ Carpeta creada correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $user = Yii::$app->user->identity;
        if ($user->rol === 'admin' || $user->rol === 'editor') {
            $listaCarpetas = Carpeta::getListaParaSelect(Yii::$app->user->id);
        } else {
            $listaCarpetas = Carpeta::getListaParaSelect(null);
        }
        return $this->render('create', compact('model', 'listaCarpetas'));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // ✅ Registrar actividad
            Actividad::registrar('edicion', null);
            Yii::$app->session->setFlash('success', '✅ Carpeta actualizada.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $listaCarpetas = Carpeta::getListaParaSelect(Yii::$app->user->id, $id);
        return $this->render('update', compact('model', 'listaCarpetas'));
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $hijos = Carpeta::find()->where(['padre_id' => $id])->count();
        if ($hijos > 0) {
            Yii::$app->session->setFlash('error', '❌ No puedes eliminar una carpeta que contiene subcarpetas.');
            return $this->redirect(['index']);
        }
        $model->delete();
        // ✅ Registrar actividad
        Actividad::registrar('eliminacion', null);
        Yii::$app->session->setFlash('success', '🗑️ Carpeta eliminada.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $user = Yii::$app->user->identity;
        if ($user->rol === 'admin' || $user->rol === 'editor') {
            $model = Carpeta::findOne(['id' => $id, 'usuario_id' => Yii::$app->user->id]);
        } else {
            $model = Carpeta::findOne(['id' => $id]);
        }
        if ($model !== null) return $model;
        throw new NotFoundHttpException('La carpeta no existe.');
    }
}