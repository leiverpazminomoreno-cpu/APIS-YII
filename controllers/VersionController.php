<?php

namespace app\controllers;

use Yii;
use app\models\Version;
use app\models\Archivo;
use app\models\Actividad;
use yii\web\Controller;
use app\components\RbacFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class VersionController extends Controller
{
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
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        if ($user->rol === 'admin' || $user->rol === 'editor') {
            $versiones = Version::find()
                ->joinWith('archivo')
                ->where(['archivos.usuario_id' => Yii::$app->user->id])
                ->orderBy(['versiones.creado_en' => SORT_DESC])
                ->all();
        } else {
            // Operador y usuario ven todas las versiones de archivos públicos
            $versiones = Version::find()
                ->joinWith('archivo')
                ->where(['archivos.eliminado' => 0, 'archivos.privado' => 0])
                ->orderBy(['versiones.creado_en' => SORT_DESC])
                ->all();
        }
        return $this->render('index', compact('versiones'));
    }

    public function actionView($archivo_id)
    {
        $archivo = $this->findArchivo($archivo_id);

        $versiones = Version::find()
            ->where(['archivo_id' => $archivo_id])
            ->orderBy(['numero_version' => SORT_DESC])
            ->all();

        return $this->render('view', compact('archivo', 'versiones'));
    }

    public function actionCreate($archivo_id)
    {
        $archivo = $this->findArchivo($archivo_id);

        $model = new Version();
        $model->archivo_id     = $archivo_id;
        $model->numero_version = Version::siguienteNumero($archivo_id);

        if (Yii::$app->request->isPost) {
            $uploadedFile = UploadedFile::getInstanceByName('archivo_nuevo');

            if ($uploadedFile) {
                $uploadDir = Yii::getAlias('@webroot/uploads/' . Yii::$app->user->id . '/');
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $nombreAlmacen = uniqid() . '_v' . $model->numero_version . '_' . $uploadedFile->name;
                $rutaFisica    = $uploadDir . $nombreAlmacen;

                if ($uploadedFile->saveAs($rutaFisica)) {
                    $model->ruta_storage = 'uploads/' . Yii::$app->user->id . '/' . $nombreAlmacen;
                    $model->tamano_bytes = filesize($rutaFisica);
                    $model->hash_sha256  = hash_file('sha256', $rutaFisica);

                    if ($model->save()) {
                        // Actualizar archivo principal con la nueva versión
                        $archivo->ruta_storage = $model->ruta_storage;
                        $archivo->hash_sha256  = $model->hash_sha256;
                        $archivo->tamano_bytes = $model->tamano_bytes;
                        $archivo->nombre       = $uploadedFile->name;
                        $archivo->save(false);

                        // ✅ Registrar actividad
                        Actividad::registrar('subida', $archivo_id);

                        Yii::$app->session->setFlash('success', '✅ Versión ' . $model->numero_version . ' subida correctamente.');
                        return $this->redirect(['view', 'archivo_id' => $archivo_id]);
                    }
                }
            }
            Yii::$app->session->setFlash('error', '❌ Error al subir la nueva versión.');
        }

        return $this->render('create', compact('model', 'archivo'));
    }

    public function actionDelete($id)
    {
        $version = Version::findOne($id);
        if (!$version) throw new NotFoundHttpException('Versión no encontrada.');

        $archivo_id = $version->archivo_id;

        $total = Version::find()->where(['archivo_id' => $archivo_id])->count();
        if ($total <= 1) {
            Yii::$app->session->setFlash('error', '❌ No puedes eliminar la única versión del archivo.');
            return $this->redirect(['view', 'archivo_id' => $archivo_id]);
        }

        $rutaFisica = Yii::getAlias('@webroot/' . $version->ruta_storage);
        if (is_file($rutaFisica)) unlink($rutaFisica);

        $version->delete();

        // ✅ Registrar actividad
        Actividad::registrar('eliminacion', $archivo_id);

        Yii::$app->session->setFlash('success', '🗑️ Versión eliminada.');
        return $this->redirect(['view', 'archivo_id' => $archivo_id]);
    }

    protected function findArchivo($archivo_id)
    {
        $archivo = Archivo::findOne([
            'id'         => $archivo_id,
            'usuario_id' => Yii::$app->user->id,
            'eliminado'  => 0,
        ]);
        if (!$archivo) throw new NotFoundHttpException('Archivo no encontrado.');
        return $archivo;
    }
}