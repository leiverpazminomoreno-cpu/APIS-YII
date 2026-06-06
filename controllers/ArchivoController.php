<?php

namespace app\controllers;

use Yii;
use app\models\Archivo;
use app\models\Version;
use app\models\Etiqueta;
use app\models\Actividad;
use app\components\RbacFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class ArchivoController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'rbac' => ['class' => RbacFilter::class],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['@']]],
            ],
            'verbs' => [
                'class'   => VerbFilter::class,
                'actions' => [
                    'delete'    => ['POST'],
                    'restaurar' => ['POST'],
                ],
            ],
        ];
        
    }
    
    

    public function actionIndex()
    {
        $user = Yii::$app->user->identity;

        if ($user->rol === 'admin') {
            // Admin ve todos sus archivos
            $archivos = Archivo::find()
                ->where(['eliminado' => 0, 'usuario_id' => Yii::$app->user->id])
                ->orderBy(['creado_en' => SORT_DESC])
                ->all();
        } elseif ($user->rol === 'operador') {
            // Operador ve solo archivos públicos (privado = 0) de todos los usuarios
            $archivos = Archivo::find()
                ->where(['eliminado' => 0, 'privado' => 0])
                ->orderBy(['creado_en' => SORT_DESC])
                ->all();
        } else {
            // Usuario y lector ven archivos públicos
            $archivos = Archivo::find()
                ->where(['eliminado' => 0, 'privado' => 0])
                ->orderBy(['creado_en' => SORT_DESC])
                ->all();
        }

        $etiquetas = Etiqueta::find()->orderBy(['nombre' => SORT_ASC])->all();
        return $this->render('index', compact('archivos', 'etiquetas'));
    }
    

    public function beforeAction($action)
{
    if ($action->id === 'create') {
        $this->enableCsrfValidation = false;
    }
    return parent::beforeAction($action);
}

    public function actionView($id)
    {
        $model            = $this->findModel($id);
        $versiones        = Version::find()->where(['archivo_id' => $id])->orderBy(['numero_version' => SORT_DESC])->all();
        $etiquetasArchivo = $model->etiquetas;
        $todasEtiquetas   = Etiqueta::find()->all();
        Actividad::registrar('visualizacion', $id);
        return $this->render('view', compact('model', 'versiones', 'etiquetasArchivo', 'todasEtiquetas'));
    }

    public function actionCreate()
    {
        $model     = new Archivo();
        $etiquetas = Etiqueta::find()->orderBy(['nombre' => SORT_ASC])->all();
        $user2 = Yii::$app->user->identity;
        if ($user2->rol === 'admin' || $user2->rol === 'editor') {
            $carpetas = \app\models\Carpeta::find()->where(['usuario_id' => Yii::$app->user->id])->orderBy(['ruta' => SORT_ASC])->all();
        } else {
            $carpetas = \app\models\Carpeta::find()->orderBy(['ruta' => SORT_ASC])->all();
        }

        if (Yii::$app->request->isPost) {
            $uploadedFile = UploadedFile::getInstanceByName('archivo_upload');
            if ($uploadedFile) {
                // Verificar cuota del usuario
                $usuario = Yii::$app->user->identity;
                $usuarioModel = \app\models\Usuario::findOne($usuario->id);
                if ($usuarioModel && ($usuarioModel->usado_bytes + $uploadedFile->size) > $usuarioModel->cuota_bytes) {
                    Yii::$app->session->setFlash('error', '❌ Has superado tu cuota de almacenamiento (' . round($usuarioModel->cuota_bytes / 1073741824, 1) . ' GB).');
                    return $this->render('create', compact('model', 'etiquetas', 'carpetas'));
                }
                $uploadDir = Yii::getAlias('@webroot/uploads/' . Yii::$app->user->id . '/');
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $nombreAlmacen = uniqid() . '_' . $uploadedFile->name;
                $rutaFisica    = $uploadDir . $nombreAlmacen;
                if ($uploadedFile->saveAs($rutaFisica)) {
                    $model->usuario_id     = Yii::$app->user->id;
                    $model->carpeta_id     = Yii::$app->request->post('carpeta_id') ?: null;
                    $model->nombre         = $uploadedFile->name;
                    $model->nombre_almacen = $nombreAlmacen;
                    $model->tipo_mime      = $uploadedFile->type;
                    $model->tamano_bytes   = filesize($rutaFisica);
                    $model->hash_sha256    = hash_file('sha256', $rutaFisica);
                    $model->ruta_storage   = 'uploads/' . Yii::$app->user->id . '/' . $nombreAlmacen;
                    $model->eliminado      = 0;
                    $model->privado        = Yii::$app->request->post('privado', 0) ? 1 : 0;

                    if (!$model->save()) {
                        Yii::$app->session->setFlash('error', '❌ Error: ' . json_encode($model->getErrors()));
                        return $this->render('create', compact('model', 'etiquetas', 'carpetas'));
                    }
                    if (true) {
                        $version = new Version();
                        $version->archivo_id     = $model->id;
                        $version->numero_version = 1;
                        $version->ruta_storage   = $model->ruta_storage;
                        $version->tamano_bytes   = $model->tamano_bytes;
                        $version->hash_sha256    = $model->hash_sha256;
                        $version->save(false);

                        $etiquetasIds = Yii::$app->request->post('etiquetas', []);
                        foreach ($etiquetasIds as $etiquetaId) {
                            Yii::$app->db->createCommand()->insert('etiquetas_archivos', [
                                'archivo_id'  => $model->id,
                                'etiqueta_id' => $etiquetaId,
                            ])->execute();
                        }

                        Actividad::registrar('subida', $model->id);
                        Yii::$app->db->createCommand(
                            'UPDATE usuarios SET usado_bytes = usado_bytes + :bytes WHERE id = :uid'
                        )->bindValues([':bytes' => $model->tamano_bytes, ':uid' => Yii::$app->user->id])->execute();

                        Yii::$app->session->setFlash('success', '✅ Archivo subido correctamente.');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
            }
            Yii::$app->session->setFlash('error', '❌ Error al subir el archivo.');
        }

        return $this->render('create', compact('model', 'etiquetas', 'carpetas'));
    }

    public function actionUpdate($id)
    {
        $model             = $this->findModel($id);
        $etiquetas         = Etiqueta::find()->orderBy(['nombre' => SORT_ASC])->all();
        $carpetas          = \app\models\Carpeta::find()->where(['usuario_id' => Yii::$app->user->id])->orderBy(['ruta' => SORT_ASC])->all();
        $etiquetasActuales = array_map(fn($e) => $e->id, $model->etiquetas);

        if (Yii::$app->request->isPost) {
            $model->nombre     = Yii::$app->request->post('nombre', $model->nombre);
            $model->carpeta_id = Yii::$app->request->post('carpeta_id') ?: null;
            $model->privado    = Yii::$app->request->post('privado', 0) ? 1 : 0;

            if ($model->save(false)) {
                Yii::$app->db->createCommand()->delete('etiquetas_archivos', ['archivo_id' => $model->id])->execute();
                foreach (Yii::$app->request->post('etiquetas', []) as $etiquetaId) {
                    Yii::$app->db->createCommand()->insert('etiquetas_archivos', [
                        'archivo_id'  => $model->id,
                        'etiqueta_id' => $etiquetaId,
                    ])->execute();
                }
                Actividad::registrar('edicion', $model->id);
                Yii::$app->session->setFlash('success', '✅ Archivo actualizado.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', compact('model', 'etiquetas', 'carpetas', 'etiquetasActuales'));
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->eliminado = 1;
        $model->save(false);
        Actividad::registrar('eliminacion', $id);
        Yii::$app->session->setFlash('success', '🗑️ Archivo movido a la papelera.');
        return $this->redirect(['index']);
    }

    public function actionPapelera()
    {
        $archivos = Archivo::find()
            ->where(['eliminado' => 1, 'usuario_id' => Yii::$app->user->id])
            ->orderBy(['modificado_en' => SORT_DESC])
            ->all();
        return $this->render('papelera', compact('archivos'));
    }

    public function actionRestaurar($id)
    {
        $model = Archivo::findOne(['id' => $id, 'usuario_id' => Yii::$app->user->id]);
        if ($model) {
            $model->eliminado = 0;
            $model->save(false);
            Actividad::registrar('restauracion', $id);
            Yii::$app->session->setFlash('success', '♻️ Archivo restaurado.');
        }
        return $this->redirect(['papelera']);
    }

    public function actionDownload($id)
    {
        $model      = $this->findModel($id);
        $rutaFisica = Yii::getAlias('@webroot/' . $model->ruta_storage);
        if (!is_file($rutaFisica)) throw new NotFoundHttpException('Archivo no encontrado.');
        Actividad::registrar('descarga', $id);
        return Yii::$app->response->sendFile($rutaFisica, $model->nombre);
    }

    protected function findModel($id)
    {
        // Admin ve sus archivos, operador ve archivos públicos
        $user = Yii::$app->user->identity;
        if ($user->rol === 'operador') {
            $model = Archivo::findOne(['id' => $id, 'eliminado' => 0, 'privado' => 0]);
        } else {
            $model = Archivo::findOne(['id' => $id, 'usuario_id' => Yii::$app->user->id]);
        }
        if ($model !== null) return $model;
        throw new NotFoundHttpException('El archivo no existe.');
    }
}