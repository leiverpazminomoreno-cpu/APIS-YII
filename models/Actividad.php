<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Actividad extends ActiveRecord
{
    public static function tableName()
    {
        return 'actividad';
    }

    public function rules()
    {
        return [
            [['usuario_id', 'accion'], 'required'],
            [['usuario_id', 'archivo_id'], 'integer'],
            [['accion'], 'in', 'range' => ['subida','descarga','visualizacion','edicion','eliminacion','restauracion','compartido','permiso_revocado']],
            [['ip_address'], 'string', 'max' => 45],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'         => 'ID',
            'usuario_id' => 'Usuario',
            'archivo_id' => 'Archivo',
            'accion'     => 'Acción',
            'ip_address' => 'IP',
            'fecha'      => 'Fecha',
        ];
    }

    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'usuario_id']);
    }

    public function getArchivo()
    {
        return $this->hasOne(Archivo::class, ['id' => 'archivo_id']);
    }

    public function getAccionBadge()
    {
        return match($this->accion) {
            'subida'           => ['icon' => '📤', 'color' => '#3b82f6', 'bg' => 'rgba(59,130,246,.15)'],
            'descarga'         => ['icon' => '📥', 'color' => '#10b981', 'bg' => 'rgba(16,185,129,.15)'],
            'visualizacion'    => ['icon' => '👁️', 'color' => '#8b5cf6', 'bg' => 'rgba(139,92,246,.15)'],
            'edicion'          => ['icon' => '✏️', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,.15)'],
            'eliminacion'      => ['icon' => '🗑️', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.15)'],
            'restauracion'     => ['icon' => '♻️', 'color' => '#10b981', 'bg' => 'rgba(16,185,129,.15)'],
            'compartido'       => ['icon' => '🔗', 'color' => '#06b6d4', 'bg' => 'rgba(6,182,212,.15)'],
            'permiso_revocado' => ['icon' => '🔒', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.15)'],
            default            => ['icon' => '📋', 'color' => '#64748b', 'bg' => 'rgba(100,116,139,.15)'],
        };
    }

    // Registrar una acción en el log
    public static function registrar($accion, $archivo_id = null)
    {
        $log = new self();
        $log->usuario_id = Yii::$app->user->id;
        $log->archivo_id = $archivo_id;
        $log->accion     = $accion;
        $log->ip_address = Yii::$app->request->userIP;
        $log->save(false);
    }
}