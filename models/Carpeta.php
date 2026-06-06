<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Carpeta extends ActiveRecord
{
    public static function tableName()
    {
        return 'carpetas';
    }

    public function rules()
    {
        return [
            [['nombre', 'usuario_id'], 'required'],
            [['nombre'], 'string', 'max' => 255],
            [['usuario_id', 'padre_id'], 'integer'],
            [['padre_id'], 'default', 'value' => null],
            [['padre_id'], 'exist', 'targetClass' => self::class, 'targetAttribute' => 'id', 'allowArray' => false, 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'            => 'ID',
            'usuario_id'    => 'Usuario',
            'padre_id'      => 'Carpeta padre',
            'nombre'        => 'Nombre',
            'ruta'          => 'Ruta',
            'creado_en'     => 'Creado en',
            'modificado_en' => 'Modificado en',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Construir ruta automáticamente
            if ($this->padre_id) {
                $padre = Carpeta::findOne($this->padre_id);
                $this->ruta = ($padre ? $padre->ruta : '/') . $this->nombre . '/';
            } else {
                $this->ruta = '/' . $this->nombre . '/';
            }
            return true;
        }
        return false;
    }

    // ── Relaciones ──────────────────────────────────────────
    public function getPadre()
    {
        return $this->hasOne(Carpeta::class, ['id' => 'padre_id']);
    }

    public function getSubcarpetas()
    {
        return $this->hasMany(Carpeta::class, ['padre_id' => 'id']);
    }

    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'usuario_id']);
    }

    // ── Helpers ─────────────────────────────────────────────

    /** Devuelve todas las carpetas raíz del usuario */
    public static function getRaices($usuario_id)
    {
        return self::find()
            ->where(['usuario_id' => $usuario_id, 'padre_id' => null])
            ->orderBy(['nombre' => SORT_ASC])
            ->all();
    }

    /** Lista plana para un <select>, con indentación visual */
    public static function getListaParaSelect($usuario_id, $excluir_id = null)
    {
        $query = self::find();
        if ($usuario_id !== null) {
            $query->where(['usuario_id' => $usuario_id]);
        }
        $carpetas = $query
            ->andWhere($excluir_id ? ['<>', 'id', $excluir_id] : '1=1')
            ->orderBy(['ruta' => SORT_ASC])
            ->all();

        $lista = ['' => '— Sin carpeta padre (raíz) —'];
        foreach ($carpetas as $c) {
            $nivel = substr_count($c->ruta, '/') - 2; // profundidad
            $lista[$c->id] = str_repeat('　', $nivel) . '📁 ' . $c->nombre;
        }
        return $lista;
    }

    /** Cuenta archivos directos */
    public function getTotalArchivos()
    {
        return \app\models\Archivo::find()
            ->where(['carpeta_id' => $this->id, 'eliminado' => 0])
            ->count();
    }

    /** Icono según profundidad de la ruta */
    public function getIcono()
    {
        $nivel = substr_count($this->ruta, '/') - 2;
        return $nivel === 0 ? '🗂️' : '📁';
    }
}