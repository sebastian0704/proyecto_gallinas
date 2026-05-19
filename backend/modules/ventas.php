<?php
declare(strict_types=1);

function handleVentas(string $accion, array $data): mixed
{
    if ($accion === 'listar') {
        return fetchAllRows(
            "SELECT id_venta,
                    id_usuario,
                    fecha_venta AS fecha,
                    cliente,
                    cantidad_panales,
                    precio_panal,
                    total_venta,
                    observaciones
             FROM ventas
             ORDER BY fecha_venta DESC, id_venta DESC"
        );
    }

    if ($accion === 'crear') {
        runQuery(
            'INSERT INTO ventas (id_usuario, fecha_venta, cliente, cantidad_panales, precio_panal, total_venta, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                (int) value($data, 'id_usuario', 1),
                requireValue($data, 'fecha'),
                requireValue($data, 'cliente'),
                (int) requireValue($data, 'cantidad_panales'),
                (float) requireValue($data, 'precio_panal'),
                (float) requireValue($data, 'total_venta'),
                value($data, 'observaciones'),
            ]
        );
        return ['id_venta' => (int) db()->lastInsertId()];
    }

    if ($accion === 'actualizar') {
        runQuery(
            'UPDATE ventas SET fecha_venta = ?, cliente = ?, cantidad_panales = ?, precio_panal = ?, total_venta = ?, observaciones = ? WHERE id_venta = ?',
            [
                requireValue($data, 'fecha'),
                requireValue($data, 'cliente'),
                (int) requireValue($data, 'cantidad_panales'),
                (float) requireValue($data, 'precio_panal'),
                (float) requireValue($data, 'total_venta'),
                value($data, 'observaciones'),
                (int) requireValue($data, 'id_venta'),
            ]
        );
        return ['updated' => true];
    }

    if ($accion === 'eliminar') {
        runQuery('DELETE FROM ventas WHERE id_venta = ?', [(int) requireValue($data, 'id_venta')]);
        return ['deleted' => true];
    }

    respond(false, null, 'Accion de ventas no soportada', 404);
}
