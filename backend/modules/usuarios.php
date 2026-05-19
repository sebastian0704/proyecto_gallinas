<?php
declare(strict_types=1);

function handleUsuarios(string $accion, array $data): mixed
{
    if ($accion === 'login') {
        $email = (string) requireValue($data, 'email');
        $password = (string) requireValue($data, 'password');

        $rows = fetchAllRows(
            "SELECT u.id_usuario,
                    u.nombre,
                    u.email,
                    u.password_hash,
                    u.id_estado,
                    e.descripcion AS estado,
                    u.id_tipo_usuario,
                    tu.descripcion AS tipo_usuario,
                    tu.nivel_acceso
             FROM usuario u
             JOIN estado e ON e.id_estado = u.id_estado
             JOIN tipo_usuario tu ON tu.id_tipo_usuario = u.id_tipo_usuario
             WHERE u.email = ?
             LIMIT 1",
            [$email]
        );

        if (!$rows) {
            respond(false, null, 'Usuario o contrasena incorrectos', 401);
        }

        $user = $rows[0];

        if ((int) $user['id_estado'] !== 1) {
            respond(false, null, 'El usuario no esta activo', 403);
        }

        if (!$user['password_hash'] || !password_verify($password, $user['password_hash'])) {
            respond(false, null, 'Usuario o contrasena incorrectos', 401);
        }

        runQuery('UPDATE usuario SET fecha_ultimo_login = NOW() WHERE id_usuario = ?', [(int) $user['id_usuario']]);

        unset($user['password_hash']);
        return $user;
    }

    if ($accion === 'listar') {
        return fetchAllRows(
            "SELECT u.id_usuario,
                    u.nombre,
                    u.email,
                    u.telefono,
                    u.empresa,
                    u.direccion,
                    u.ciudad,
                    u.fecha_creo,
                    u.fecha_ultimo_login,
                    u.id_estado,
                    e.descripcion AS estado,
                    u.id_tipo_usuario,
                    tu.descripcion AS tipo_usuario,
                    tu.nivel_acceso
             FROM usuario u
             JOIN estado e ON e.id_estado = u.id_estado
             JOIN tipo_usuario tu ON tu.id_tipo_usuario = u.id_tipo_usuario
             ORDER BY u.id_usuario DESC"
        );
    }

    if ($accion === 'estados') {
        return fetchAllRows('SELECT id_estado, descripcion FROM estado ORDER BY id_estado');
    }

    if ($accion === 'tipos-usuario') {
        return fetchAllRows(
            'SELECT id_tipo_usuario, descripcion, nivel_acceso FROM tipo_usuario ORDER BY id_tipo_usuario'
        );
    }

    if ($accion === 'crear') {
        $password = value($data, 'password');
        $passwordHash = $password ? password_hash((string) $password, PASSWORD_DEFAULT) : null;

        runQuery(
            "INSERT INTO usuario (
                nombre,
                email,
                telefono,
                empresa,
                direccion,
                ciudad,
                password_hash,
                id_estado,
                id_tipo_usuario
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                requireValue($data, 'nombre'),
                requireValue($data, 'email'),
                value($data, 'telefono'),
                value($data, 'empresa'),
                value($data, 'direccion'),
                value($data, 'ciudad'),
                $passwordHash,
                (int) value($data, 'id_estado', 1),
                (int) value($data, 'id_tipo_usuario', 2),
            ]
        );

        return ['id_usuario' => (int) db()->lastInsertId()];
    }

    if ($accion === 'actualizar') {
        $id = (int) requireValue($data, 'id_usuario');
        $password = value($data, 'password');

        if ($password !== null && $password !== '') {
            runQuery(
                "UPDATE usuario
                 SET nombre = ?,
                     email = ?,
                     telefono = ?,
                     empresa = ?,
                     direccion = ?,
                     ciudad = ?,
                     password_hash = ?,
                     id_estado = ?,
                     id_tipo_usuario = ?
                 WHERE id_usuario = ?",
                [
                    requireValue($data, 'nombre'),
                    requireValue($data, 'email'),
                    value($data, 'telefono'),
                    value($data, 'empresa'),
                    value($data, 'direccion'),
                    value($data, 'ciudad'),
                    password_hash((string) $password, PASSWORD_DEFAULT),
                    (int) value($data, 'id_estado', 1),
                    (int) value($data, 'id_tipo_usuario', 2),
                    $id,
                ]
            );
        } else {
            runQuery(
                "UPDATE usuario
                 SET nombre = ?,
                     email = ?,
                     telefono = ?,
                     empresa = ?,
                     direccion = ?,
                     ciudad = ?,
                     id_estado = ?,
                     id_tipo_usuario = ?
                 WHERE id_usuario = ?",
                [
                    requireValue($data, 'nombre'),
                    requireValue($data, 'email'),
                    value($data, 'telefono'),
                    value($data, 'empresa'),
                    value($data, 'direccion'),
                    value($data, 'ciudad'),
                    (int) value($data, 'id_estado', 1),
                    (int) value($data, 'id_tipo_usuario', 2),
                    $id,
                ]
            );
        }

        return ['updated' => true];
    }

    if ($accion === 'eliminar') {
        runQuery('DELETE FROM usuario WHERE id_usuario = ?', [(int) requireValue($data, 'id_usuario')]);
        return ['deleted' => true];
    }

    respond(false, null, 'Accion de usuarios no soportada', 404);
}
