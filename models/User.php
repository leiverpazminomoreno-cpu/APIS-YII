<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class User extends ActiveRecord implements \yii\web\IdentityInterface
{
    // Constantes de roles
   const ROL_ADMIN    = 'admin';
const ROL_OPERADOR = 'operador';
const ROL_USUARIO  = 'usuario';

    public static function tableName()
    {
        return 'usuarios';
    }

    // ── IdentityInterface ───────────────────────────────────

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'activo' => 1]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // No usamos tokens
    }

    public static function findByUsername($username)
    {
        return static::findOne(['email' => $username, 'activo' => 1]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->contrasena_hash;
    }

    public function validateAuthKey($authKey)
    {
        return $this->contrasena_hash === $authKey;
    }

    public function validatePassword($password)
    {
        return $this->contrasena_hash === hash('sha256', $password);
    }

    // ── Helpers de rol ──────────────────────────────────────

    public function isAdmin()
    {
        return $this->rol === self::ROL_ADMIN;
    }

    public function isOperador()
    {
        return $this->rol === self::ROL_OPERADOR;
    }

    public function isEditor()
    {
        return $this->rol === self::ROL_EDITOR;
    }

   public function canEdit()
{
    return $this->rol === 'admin';
}

public function canDelete()
{
    return $this->rol === 'admin';
}

public function canCreate()
{
    return in_array($this->rol, ['admin', 'operador']);
}
    // ── Atributos ───────────────────────────────────────────

    public function attributeLabels()
    {
        return [
            'id'             => 'ID',
            'nombre'         => 'Nombre',
            'email'          => 'Correo electrónico',
            'contrasena_hash'=> 'Contraseña',
            'rol'            => 'Rol',
            'activo'         => 'Activo',
        ];
    }

    public function getRolBadge()
    {
        $map = [
            'admin'    => ['color' => '#ef4444', 'label' => '👑 Admin'],
            'editor'   => ['color' => '#3b82f6', 'label' => '✏️ Editor'],
            'operador' => ['color' => '#f59e0b', 'label' => '🔧 Operador'],
            'lector'   => ['color' => '#10b981', 'label' => '👁️ Lector'],
        ];
        return $map[$this->rol] ?? ['color' => '#64748b', 'label' => $this->rol];
    }
}