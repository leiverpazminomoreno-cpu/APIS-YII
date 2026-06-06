<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Etiqueta extends ActiveRecord
{
    public static function tableName()
    {
        return 'etiquetas';
    }

    public function rules()
    {
        return [
            [['nombre'], 'required'],
            [['nombre'], 'string', 'max' => 80],
            [['nombre'], 'unique'],
            [['color'], 'string', 'max' => 7],
            [['color'], 'default', 'value' => '#6366F1'],
            [['color'], 'match', 'pattern' => '/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'     => 'ID',
            'nombre' => 'Nombre',
            'color'  => 'Color',
        ];
    }

    public function getArchivos()
    {
        return $this->hasMany(Archivo::class, ['id' => 'archivo_id'])
            ->viaTable('etiquetas_archivos', ['etiqueta_id' => 'id']);
    }

    public function getTotalArchivos()
    {
        return $this->getArchivos()->count();
    }
}