<?php
namespace app\controllers;
use Yii;
use app\models\Permiso;
use app\models\Archivo;
use app\models\Usuario;
use app\models\Actividad;
use app\components\RbacFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
class PermisoController extends Controller
{
    public function behaviors()
    {
        return [
            'rbac' => ['class' => RbacFilter::class],
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['@']]]],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]],
        ];
    }
    public function actionIndex()
    {
        $permisos = Permiso::find()->joinWith(['archivo'])->where(['archivos.usuario_id' => Yii::$app->user->id])->orderBy(['permisos.otorgado_en' => SORT_DESC])->all();
        return $this->render('index', compact('permisos'));
    }
    public function actionCreate()
    {
        $model = new Permiso();
        $archivos = Archivo::find()->where(['usuario_id' => Yii::$app->user->id, 'eliminado' => 0])->all();
        $usuarios = Usuario::find()->where(['<>', 'id', Yii::$app->user->id])->andWhere(['activo' => 1])->all();
        if ($model->load(Yii::$app->request->post())) {
            $existente = Permiso::findOne(['archivo_id' => $model->archivo_id, 'usuario_id' => $model->usuario_id]);
            if ($existente) {
                $existente->nivel = $model->nivel;
                $existente->expira_en = $model->expira_en;
                if ($existente->save()) {
                    Yii::$app->session->setFlash('success', 'Permiso actualizado.');
                    return $this->redirect(['index']);
                }
            } else {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Permiso otorgado.');
                    return $this->redirect(['index']);
                }
            }
        }
        return $this->render('create', compact('model', 'archivos', 'usuarios'));
    }
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $archivos = Archivo::find()->where(['usuario_id' => Yii::$app->user->id, 'eliminado' => 0])->all();
        $usuarios = Usuario::find()->where(['<>', 'id', Yii::$app->user->id])->andWhere(['activo' => 1])->all();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Permiso actualizado.');
            return $this->redirect(['index']);
        }
        return $this->render('update', compact('model', 'archivos', 'usuarios'));
    }
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Permiso revocado.');
        return $this->redirect(['index']);
    }
    protected function findModel($id)
    {
        if (($model = Permiso::findOne($id)) !== null) return $model;
        throw new NotFoundHttpException('Permiso no encontrado.');
    }
}
