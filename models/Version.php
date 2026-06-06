<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Version extends ActiveRecord
{
    public static function tableName()
    {
        return 'versiones';
    }

    public function rules()
    {
        return [
            [['archivo_id', 'ruta_storage', 'hash_sha256'], 'required'],
            [['archivo_id', 'numero_version', 'tamano_bytes'], 'integer'],
            [['ruta_storage'], 'string', 'max' => 512],
            [['hash_sha256'], 'string', 'max' => 64],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'             => 'ID',
            'archivo_id'     => 'Archivo',
            'numero_version' => 'Versión',
            'ruta_storage'   => 'Ruta de almacenamiento',
            'tamano_bytes'   => 'Tamaño',
            'hash_sha256'    => 'Hash SHA-256',
            'creado_en'      => 'Fecha de creación',
        ];
    }

    // ── Relaciones ──────────────────────────────────────────
    public function getArchivo()
    {
        return $this->hasOne(Archivo::class, ['id' => 'archivo_id']);
    }

    // ── Helpers ─────────────────────────────────────────────
    public function getTamanoFormateado()
    {
        $bytes = $this->tamano_bytes;
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 2)    . ' MB';
        if ($bytes >= 1024)       return round($bytes / 1024, 2)       . ' KB';
        return $bytes . ' B';
    }

    public function getExtension()
    {
        return strtolower(pathinfo($this->ruta_storage, PATHINFO_EXTENSION));
    }

    public function getIcono()
    {
        $ext = $this->getExtension();
        return match(true) {
            in_array($ext, ['jpg','jpeg','png','gif','webp']) => '🖼️',
            in_array($ext, ['pdf'])                          => '📕',
            in_array($ext, ['xlsx','xls','csv'])             => '📊',
            in_array($ext, ['docx','doc'])                   => '📝',
            in_array($ext, ['zip','rar','7z'])               => '📦',
            default                                          => '📄',
        };
    }

    // Siguiente número de versión para un archivo
    public static function siguienteNumero($archivo_id)
    {
        $max = self::find()
            ->where(['archivo_id' => $archivo_id])
            ->max('numero_version');
        return ($max ?? 0) + 1;
    }
}