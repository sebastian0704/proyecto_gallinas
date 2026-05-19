<?php
declare(strict_types=1);

function handleGastos(string $accion, array $data): mixed
{
    if ($accion === 'categorias') {
        return fetchAllRows('SELECT id_categoria, nombre FROM categoria_gasto ORDER BY id_categoria');
    }

    if ($accion === 'listar') {
        return fetchAllRows(
            "SELECT g.id_gasto,
                    g.id_usuario,
                    g.id_categoria,
                    g.fecha_gasto AS fecha,
                    g.descripcion,
                    g.monto,
                    g.observaciones,
                    c.nombre AS categoria_nombre
             FROM gastos g
             JOIN categoria_gasto c ON c.id_categoria = g.id_categoria
             ORDER BY g.fecha_gasto DESC, g.id_gasto DESC"
        );
    }

    if ($accion === 'crear') {
        db()->beginTransaction();
        try {
            runQuery(
                'INSERT INTO gastos (id_usuario, id_categoria, fecha_gasto, descripcion, monto, observaciones) VALUES (?, ?, ?, ?, ?, ?)',
                [
                    (int) value($data, 'id_usuario', 1),
                    (int) requireValue($data, 'id_categoria'),
                    requireValue($data, 'fecha'),
                    requireValue($data, 'descripcion'),
                    (float) requireValue($data, 'monto'),
                    value($data, 'observaciones'),
                ]
            );
            $id = (int) db()->lastInsertId();
            runQuery(
                'INSERT INTO detalles_gasto (id_gasto, id_estado, descripcion) VALUES (?, 1, ?)',
                [$id, requireValue($data, 'descripcion')]
            );
            db()->commit();
            return ['id_gasto' => $id];
        } catch (Throwable $e) {
            db()->rollBack();
            throw $e;
        }
    }

    if ($accion === 'actualizar') {
        $id = (int) requireValue($data, 'id_gasto');
        db()->beginTransaction();
        try {
            runQuery(
                'UPDATE gastos SET id_categoria = ?, fecha_gasto = ?, descripcion = ?, monto = ?, observaciones = ? WHERE id_gasto = ?',
                [
                    (int) requireValue($data, 'id_categoria'),
                    requireValue($data, 'fecha'),
                    requireValue($data, 'descripcion'),
                    (float) requireValue($data, 'monto'),
                    value($data, 'observaciones'),
                    $id,
                ]
            );
            runQuery(
                'UPDATE detalles_gasto SET descripcion = ? WHERE id_gasto = ?',
                [requireValue($data, 'descripcion'), $id]
            );
            db()->commit();
            return ['updated' => true];
        } catch (Throwable $e) {
            db()->rollBack();
            throw $e;
        }
    }

    if ($accion === 'eliminar') {
        runQuery('DELETE FROM gastos WHERE id_gasto = ?', [(int) requireValue($data, 'id_gasto')]);
        return ['deleted' => true];
    }

    respond(false, null, 'Accion de gastos no soportada', 404);
}
