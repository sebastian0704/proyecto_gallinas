<?php
declare(strict_types=1);

function handleAlimentacion(string $accion, array $data): mixed
{
    if ($accion === 'listar') {
        return fetchAllRows(
            "SELECT a.id_alimento,
                    a.id_lote,
                    a.id_estado,
                    a.fecha_inicio AS fecha,
                    a.fecha_inicio,
                    a.fecha_fin,
                    a.codigo_alimento,
                    a.codigo_alimento AS tipo_alimento,
                    a.kilos AS cantidad_kg,
                    a.costo_total,
                    a.observaciones,
                    e.descripcion AS estado_nombre,
                    CONCAT('Lote ', l.id_lote, ' - ', l.cantidad, ' gallinas') AS lote_nombre
             FROM alimento a
             JOIN lote l ON l.id_lote = a.id_lote
             JOIN estado e ON e.id_estado = a.id_estado
             ORDER BY a.fecha_inicio DESC, a.id_alimento DESC"
        );
    }

    if ($accion === 'crear') {
        runQuery(
            'INSERT INTO alimento (id_lote, id_estado, kilos, costo_total, fecha_inicio, fecha_fin, codigo_alimento, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                (int) requireValue($data, 'id_lote'),
                (int) value($data, 'id_estado', 1),
                (float) requireValue($data, 'cantidad_kg'),
                value($data, 'costo_total') !== '' ? value($data, 'costo_total') : null,
                requireValue($data, 'fecha'),
                requireValue($data, 'fecha'),
                requireValue($data, 'tipo_alimento'),
                value($data, 'observaciones'),
            ]
        );
        return ['id_alimento' => (int) db()->lastInsertId()];
    }

    if ($accion === 'actualizar') {
        runQuery(
            'UPDATE alimento SET id_lote = ?, id_estado = ?, kilos = ?, costo_total = ?, fecha_inicio = ?, fecha_fin = ?, codigo_alimento = ?, observaciones = ? WHERE id_alimento = ?',
            [
                (int) requireValue($data, 'id_lote'),
                (int) value($data, 'id_estado', 1),
                (float) requireValue($data, 'cantidad_kg'),
                value($data, 'costo_total') !== '' ? value($data, 'costo_total') : null,
                requireValue($data, 'fecha'),
                requireValue($data, 'fecha'),
                requireValue($data, 'tipo_alimento'),
                value($data, 'observaciones'),
                (int) requireValue($data, 'id_alimento'),
            ]
        );
        return ['updated' => true];
    }

    if ($accion === 'eliminar') {
        runQuery('DELETE FROM alimento WHERE id_alimento = ?', [(int) requireValue($data, 'id_alimento')]);
        return ['deleted' => true];
    }

    if ($accion === 'inicializar-tipos-alimento') {
        return ['initialized' => true];
    }

    respond(false, null, 'Accion de alimentacion no soportada', 404);
}
