<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Archivo extends ActiveRecord
{
    public static function tableName()
    {
        return 'archivos';
    }

    public function rules()
    {
        return [
            [['usuario_id', 'nombre', 'nombre_almacen', 'tipo_mime', 'hash_sha256', 'ruta_storage'], 'required'],
            [['usuario_id', 'carpeta_id', 'tamano_bytes', 'privado'], 'integer'],
            [['eliminado'], 'boolean'],
            [['nombre', 'nombre_almacen'], 'string', 'max' => 255],
            [['tipo_mime'], 'string', 'max' => 127],
            [['hash_sha256'], 'string', 'max' => 64],
            [['ruta_storage'], 'string', 'max' => 512],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'            => 'ID',
            'usuario_id'    => 'Usuario',
            'carpeta_id'    => 'Carpeta',
            'nombre'        => 'Nombre',
            'nombre_almacen'=> 'Nombre en servidor',
            'tipo_mime'     => 'Tipo',
            'tamano_bytes'  => 'Tamaño',
            'hash_sha256'   => 'Hash SHA-256',
            'ruta_storage'  => 'Ruta',
            'eliminado'     => 'Eliminado',
            'creado_en'     => 'Subido el',
            'modificado_en' => 'Modificado el',
        ];
    }

    // ── Relaciones ──────────────────────────────────────────
    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'usuario_id']);
    }

    public function getCarpeta()
    {
        return $this->hasOne(Carpeta::class, ['id' => 'carpeta_id']);
    }

    public function getVersiones()
    {
        return $this->hasMany(Version::class, ['archivo_id' => 'id'])
            ->orderBy(['numero_version' => SORT_DESC]);
    }

    public function getEtiquetas()
    {
        return $this->hasMany(Etiqueta::class, ['id' => 'etiqueta_id'])
            ->viaTable('etiquetas_archivos', ['archivo_id' => 'id']);
    }

    public function getPermisos()
    {
        return $this->hasMany(Permiso::class, ['archivo_id' => 'id']);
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
        return strtolower(pathinfo($this->nombre, PATHINFO_EXTENSION));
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
            in_array($ext, ['mp4','avi','mov'])               => '🎬',
            in_array($ext, ['mp3','wav'])                     => '🎵',
            default                                          => '📄',
        };
    }

    public function getVersionActual()
    {
        return Version::find()
            ->where(['archivo_id' => $this->id])
            ->orderBy(['numero_version' => SORT_DESC])
            ->one();
    }

    public function getTotalVersiones()
    {
        return Version::find()->where(['archivo_id' => $this->id])->count();
    }
}