<?php

namespace app\controllers;

use Yii;
use app\models\Etiqueta;
use yii\web\Controller;
use app\components\RbacFilter;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class EtiquetaController extends Controller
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
        $etiquetas = Etiqueta::find()->orderBy(['nombre' => SORT_ASC])->all();
        // Contar archivos por etiqueta solo para archivos públicos si no es admin
        return $this->render('index', compact('etiquetas'));
    }

    public function actionCreate()
    {
        $model = new Etiqueta();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', '✅ Etiqueta creada.');
            return $this->redirect(['index']);
        }
        return $this->render('create', compact('model'));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', '✅ Etiqueta actualizada.');
            return $this->redirect(['index']);
        }
        return $this->render('update', compact('model'));
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', '🗑️ Etiqueta eliminada.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Etiqueta::findOne($id)) !== null) return $model;
        throw new NotFoundHttpException('Etiqueta no encontrada.');
    }
}