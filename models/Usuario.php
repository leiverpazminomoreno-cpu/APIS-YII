<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Usuario extends ActiveRecord
{
    public $password_nueva;

    public static function tableName()
    {
        return 'usuarios';
    }

    public function rules()
    {
        return [
            [['nombre', 'email', 'rol'], 'required'],
            [['nombre'], 'string', 'max' => 100],
            [['email'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['rol'], 'in', 'range' => ['admin', 'operador', 'usuario']],
            [['activo'], 'boolean'],
            [['cuota_bytes', 'usado_bytes'], 'integer', 'min' => 0],
            [['password_nueva'], 'string', 'min' => 6],
            // password_nueva requerida solo al crear
            [['password_nueva'], 'required', 'on' => 'create'],
            [['foto'], 'string', 'max' => 255],
            [['foto'], 'default', 'value' => null],
        ];
    }

    public function scenarios()
    {
        return array_merge(parent::scenarios(), [
            'create' => ['nombre', 'email', 'password_nueva', 'rol', 'activo', 'cuota_bytes'],
            'update' => ['nombre', 'email', 'password_nueva', 'rol', 'activo', 'cuota_bytes'],
            'create' => ['nombre', 'email', 'password_nueva', 'rol', 'activo', 'cuota_bytes', 'foto'],
            'update' => ['nombre', 'email', 'password_nueva', 'rol', 'activo', 'cuota_bytes', 'foto'], 
        ]);
    }

    public function attributeLabels()
    {
        return [
            'id'             => 'ID',
            'nombre'         => 'Nombre',
            'email'          => 'Correo electrónico',
            'contrasena_hash'=> 'Contraseña',
            'password_nueva' => 'Contraseña',
            'cuota_bytes'    => 'Cuota (bytes)',
            'usado_bytes'    => 'Espacio usado (bytes)',
            'rol'            => 'Rol',
            'activo'         => 'Activo',
            'creado_en'      => 'Creado en',
            'ultimo_acceso'  => 'Último acceso',
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->password_nueva)) {
                $this->contrasena_hash = hash('sha256', $this->password_nueva);
            }
            return true;
        }
        return false;
    }

    // Helpers de presentación
    public function getRolBadge()
    {
        $map = [
            'admin'  => ['color' => '#ef4444', 'label' => '👑 Admin'],
            'editor' => ['color' => '#3b82f6', 'label' => '✏️ Operador'],
            'lector' => ['color' => '#10b981', 'label' => '👁️ Usuario'],
        ];
        return $map[$this->rol] ?? ['color' => '#64748b', 'label' => $this->rol];
    }

    public function getCuotaFormateada()
    {
        return $this->formatBytes($this->cuota_bytes);
    }

    public function getUsadoFormateado()
    {
        return $this->formatBytes($this->usado_bytes);
    }

    public function getPorcentajeUso()
    {
        if ($this->cuota_bytes == 0) return 0;
        return round(($this->usado_bytes / $this->cuota_bytes) * 100, 1);
    }

    private function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 2)    . ' MB';
        if ($bytes >= 1024)       return round($bytes / 1024, 2)       . ' KB';
        return $bytes . ' B';
    }
}