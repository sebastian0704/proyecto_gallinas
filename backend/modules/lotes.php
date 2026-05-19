<?php
declare(strict_types=1);

function handleLotes(string $accion, array $data): mixed
{
    if ($accion === 'listar') {
        return fetchAllRows(
            "SELECT l.id_lote,
                    l.id_estado,
                    l.fecha_inicio,
                    l.fecha_fin,
                    l.cantidad,
                    DATE(l.fecha_creo) AS fecha_creo,
                    e.descripcion AS estado_desc,
                    CONCAT('Lote ', l.id_lote) AS lote_nombre
             FROM lote l
             JOIN estado e ON e.id_estado = l.id_estado
             ORDER BY l.id_lote DESC"
        );
    }

    if ($accion === 'crear') {
        runQuery(
            'INSERT INTO lote (id_estado, fecha_inicio, fecha_fin, cantidad) VALUES (?, ?, ?, ?)',
            [
                (int) value($data, 'id_estado', 1),
                requireValue($data, 'fecha_inicio'),
                nullableDate(value($data, 'fecha_fin')),
                (int) requireValue($data, 'cantidad'),
            ]
        );
        return ['id_lote' => (int) db()->lastInsertId()];
    }

    if ($accion === 'actualizar') {
        runQuery(
            'UPDATE lote SET id_estado = ?, fecha_inicio = ?, fecha_fin = ?, cantidad = ? WHERE id_lote = ?',
            [
                (int) value($data, 'id_estado', 1),
                requireValue($data, 'fecha_inicio'),
                nullableDate(value($data, 'fecha_fin')),
                (int) requireValue($data, 'cantidad'),
                (int) requireValue($data, 'id_lote'),
            ]
        );
        return ['updated' => true];
    }

    if ($accion === 'eliminar') {
        runQuery('DELETE FROM lote WHERE id_lote = ?', [(int) requireValue($data, 'id_lote')]);
        return ['deleted' => true];
    }

    respond(false, null, 'Accion de lotes no soportada', 404);
}
