<?php
declare(strict_types=1);

function handleReportes(string $accion, array $data): mixed
{
    if ($accion === 'mensual') {
        $month = (int) requireValue($data, 'mes');
        $year = (int) requireValue($data, 'anio');

        $ventas = fetchAllRows(
            'SELECT COALESCE(SUM(total_venta), 0) AS total FROM ventas WHERE MONTH(fecha_venta) = ? AND YEAR(fecha_venta) = ?',
            [$month, $year]
        )[0]['total'];
        $gastos = fetchAllRows(
            'SELECT COALESCE(SUM(monto), 0) AS total FROM gastos WHERE MONTH(fecha_gasto) = ? AND YEAR(fecha_gasto) = ?',
            [$month, $year]
        )[0]['total'];
        $alimentacion = fetchAllRows(
            'SELECT COALESCE(SUM(costo_total), 0) AS total FROM alimento WHERE MONTH(fecha_inicio) = ? AND YEAR(fecha_inicio) = ?',
            [$month, $year]
        )[0]['total'];
        $produccion = fetchAllRows(
            'SELECT COALESCE(SUM(cantidad_buenos), 0) AS buenos, COALESCE(SUM(cantidad_danados), 0) AS rotos
             FROM conteo_huevo
             WHERE MONTH(fecha_conteo) = ? AND YEAR(fecha_conteo) = ?',
            [$month, $year]
        )[0];

        return [
            'total_ventas' => $ventas,
            'total_gastos' => $gastos,
            'total_alimentacion' => $alimentacion,
            'total_huevos_buenos' => $produccion['buenos'],
            'total_huevos_rotos' => $produccion['rotos'],
        ];
    }

    respond(false, null, 'Accion de reportes no soportada', 404);
}
