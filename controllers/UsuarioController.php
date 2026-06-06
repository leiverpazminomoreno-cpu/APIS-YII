<?php
namespace app\controllers;
use Yii;
use app\models\Usuario;
use app\models\Actividad;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\components\RbacFilter;

class UsuarioController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'rbac' => ['class' => RbacFilter::class],
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['@']]]],
            'verbs'  => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST'], 'toggle' => ['POST']]],
        ];
    }

    public function actionIndex()
    {
        $usuarios = Usuario::find()->orderBy(['creado_en' => SORT_DESC])->all();
        return $this->render('index', compact('usuarios'));
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    // ── PERFIL: cualquier usuario puede editar su propio perfil ──
    public function actionPerfil()
    {
        $model = $this->findModel(Yii::$app->user->id);

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            $model->nombre = $post['nombre'] ?? $model->nombre;
            $model->email  = $post['email']  ?? $model->email;

            // Cambiar contraseña
            if (!empty($post['password_nueva'])) {
                if ($post['password_nueva'] !== $post['password_confirmar']) {
                    Yii::$app->session->setFlash('error', '❌ Las contraseñas no coinciden.');
                    return $this->render('perfil', ['model' => $model]);
                }
                if (strlen($post['password_nueva']) < 6) {
                    Yii::$app->session->setFlash('error', '❌ La contraseña debe tener al menos 6 caracteres.');
                    return $this->render('perfil', ['model' => $model]);
                }
                $model->contrasena_hash = hash('sha256', $post['password_nueva']);
            }

            // Foto de perfil
            $foto = UploadedFile::getInstanceByName('foto');
            if ($foto) {
                $dir = Yii::getAlias('@webroot/uploads/fotos/');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $nombre = uniqid() . '.' . $foto->extension;
                if ($foto->saveAs($dir . $nombre)) {
                    $model->foto = 'uploads/fotos/' . $nombre;
                }
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', '✅ Perfil actualizado correctamente.');
                return $this->redirect(['/usuario/perfil']);
            }
        }

        return $this->render('perfil', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Usuario();
        $model->scenario    = 'create';
        $model->activo      = 1;
        $model->rol         = 'operador';
        $model->cuota_bytes = 5368709120;

        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $foto = UploadedFile::getInstanceByName('Usuario[foto]');
            if ($foto) {
                $dir = Yii::getAlias('@webroot/uploads/fotos/');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $nombre = uniqid() . '.' . $foto->extension;
                if ($foto->saveAs($dir . $nombre)) {
                    $model->foto = 'uploads/fotos/' . $nombre;
                }
            }
            if ($model->save()) {
                Actividad::registrar('subida', null);
                Yii::$app->session->setFlash('success', '✅ Usuario creado correctamente.');
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', compact('model'));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';

        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $foto = UploadedFile::getInstanceByName('Usuario[foto]');
            if ($foto) {
                $dir = Yii::getAlias('@webroot/uploads/fotos/');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $nombre = uniqid() . '.' . $foto->extension;
                if ($foto->saveAs($dir . $nombre)) {
                    $model->foto = 'uploads/fotos/' . $nombre;
                }
            }
            if ($model->save()) {
                Actividad::registrar('edicion', null);
                Yii::$app->session->setFlash('success', '✅ Usuario actualizado.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('update', compact('model'));
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->id == Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', '❌ No puedes eliminarte a ti mismo.');
            return $this->redirect(['index']);
        }
        $model->delete();
        Actividad::registrar('eliminacion', null);
        Yii::$app->session->setFlash('success', '🗑️ Usuario eliminado.');
        return $this->redirect(['index']);
    }

    public function actionToggle($id)
    {
        $model = $this->findModel($id);
        $model->activo = $model->activo ? 0 : 1;
        $model->save(false);
        Actividad::registrar('edicion', null);
        $estado = $model->activo ? 'activado' : 'desactivado';
        Yii::$app->session->setFlash('success', "✅ Usuario $estado.");
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Usuario::findOne($id)) !== null) return $model;
        throw new NotFoundHttpException('El usuario no existe.');
    }
}