<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Permiso extends ActiveRecord
{
    public static function tableName()
    {
        return 'permisos';
    }

    public function rules()
    {
        return [
            [['archivo_id', 'usuario_id', 'nivel'], 'required'],
            [['archivo_id', 'usuario_id'], 'integer'],
            [['nivel'], 'in', 'range' => ['lectura', 'escritura', 'admin']],
            [['expira_en'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'          => 'ID',
            'archivo_id'  => 'Archivo',
            'usuario_id'  => 'Usuario',
            'nivel'       => 'Nivel de acceso',
            'expira_en'   => 'Expira en',
            'otorgado_en' => 'Otorgado en',
        ];
    }

    public function getArchivo()
    {
        return $this->hasOne(Archivo::class, ['id' => 'archivo_id']);
    }

    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'usuario_id']);
    }

    public function getNivelBadge()
    {
        return match($this->nivel) {
            'admin'     => ['color' => '#ef4444', 'label' => '👑 Admin',     'bg' => 'rgba(239,68,68,.15)'],
            'escritura' => ['color' => '#f59e0b', 'label' => '✏️ Escritura', 'bg' => 'rgba(245,158,11,.15)'],
            'lectura'   => ['color' => '#10b981', 'label' => '👁️ Lectura',   'bg' => 'rgba(16,185,129,.15)'],
            default     => ['color' => '#64748b', 'label' => $this->nivel,   'bg' => 'rgba(100,116,139,.15)'],
        };
    }

    public function isExpirado()
    {
        if (!$this->expira_en) return false;
        return strtotime($this->expira_en) < time();
    }
}