<?php
declare(strict_types=1);

function handleProduccion(string $accion, array $data): mixed
{
    if ($accion === 'listar') {
        return fetchAllRows(
            "SELECT c.id_conteo_huevo,
                    c.id_lote,
                    c.fecha_conteo,
                    c.cantidad_buenos,
                    c.cantidad_danados,
                    th.id_tipo_huevo,
                    th.descripcion AS tipo_huevo,
                    CONCAT('Lote ', l.id_lote, ' - ', l.cantidad, ' gallinas') AS lote_nombre
             FROM conteo_huevo c
             JOIN lote l ON l.id_lote = c.id_lote
             LEFT JOIN tipo_conteo_huevo tch ON tch.id_conteo_huevo = c.id_conteo_huevo
             LEFT JOIN tipo_huevo th ON th.id_tipo_huevo = tch.id_tipo_huevo
             ORDER BY c.fecha_conteo DESC, c.id_conteo_huevo DESC"
        );
    }

    if ($accion === 'lotes-activos') {
        return fetchAllRows(
            "SELECT id_lote, cantidad, fecha_inicio, DATE(fecha_creo) AS fecha_creo
             FROM lote
             WHERE id_estado = 1
             ORDER BY id_lote DESC"
        );
    }

    if ($accion === 'tipos-huevo') {
        return fetchAllRows('SELECT id_tipo_huevo, descripcion FROM tipo_huevo ORDER BY id_tipo_huevo');
    }

    if ($accion === 'crear') {
        db()->beginTransaction();
        try {
            runQuery(
                'INSERT INTO conteo_huevo (id_lote, fecha_conteo, cantidad_danados, cantidad_buenos) VALUES (?, ?, ?, ?)',
                [
                    (int) requireValue($data, 'id_lote'),
                    requireValue($data, 'fecha_conteo'),
                    (int) value($data, 'cantidad_danados', 0),
                    (int) value($data, 'cantidad_buenos', 0),
                ]
            );
            $id = (int) db()->lastInsertId();
            if (value($data, 'id_tipo_huevo')) {
                runQuery(
                    'INSERT INTO tipo_conteo_huevo (id_tipo_huevo, id_conteo_huevo, cantidad) VALUES (?, ?, ?)',
                    [(int) $data['id_tipo_huevo'], $id, (int) value($data, 'cantidad_buenos', 0)]
                );
            }
            db()->commit();
            return ['id_conteo_huevo' => $id];
        } catch (Throwable $e) {
            db()->rollBack();
            throw $e;
        }
    }

    if ($accion === 'actualizar') {
        $id = (int) requireValue($data, 'id_conteo_huevo');
        db()->beginTransaction();
        try {
            runQuery(
                'UPDATE conteo_huevo SET id_lote = ?, fecha_conteo = ?, cantidad_danados = ?, cantidad_buenos = ? WHERE id_conteo_huevo = ?',
                [
                    (int) requireValue($data, 'id_lote'),
                    requireValue($data, 'fecha_conteo'),
                    (int) value($data, 'cantidad_danados', 0),
                    (int) value($data, 'cantidad_buenos', 0),
                    $id,
                ]
            );
            runQuery('DELETE FROM tipo_conteo_huevo WHERE id_conteo_huevo = ?', [$id]);
            if (value($data, 'id_tipo_huevo')) {
                runQuery(
                    'INSERT INTO tipo_conteo_huevo (id_tipo_huevo, id_conteo_huevo, cantidad) VALUES (?, ?, ?)',
                    [(int) $data['id_tipo_huevo'], $id, (int) value($data, 'cantidad_buenos', 0)]
                );
            }
            db()->commit();
            return ['updated' => true];
        } catch (Throwable $e) {
            db()->rollBack();
            throw $e;
        }
    }

    if ($accion === 'eliminar') {
        $id = (int) value($data, 'id_conteo_huevo', value($data, 'id_produccion'));
        if (!$id) {
            respond(false, null, 'Falta el id_conteo_huevo', 422);
        }
        runQuery('DELETE FROM conteo_huevo WHERE id_conteo_huevo = ?', [$id]);
        return ['deleted' => true];
    }

    if ($accion === 'produccion-diaria') {
        return fetchAllRows(
            "SELECT fecha_conteo AS fecha,
                    SUM(cantidad_buenos) AS huevos_buenos,
                    SUM(cantidad_danados) AS huevos_rotos
             FROM conteo_huevo
             GROUP BY fecha_conteo
             ORDER BY fecha_conteo DESC
             LIMIT 30"
        );
    }

    respond(false, null, 'Accion de produccion no soportada', 404);
}
