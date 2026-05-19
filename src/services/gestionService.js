import { API_CONFIG, getHeaders } from '../config/api'

const API_BASE_URL = API_CONFIG.GESTION_ENDPOINT

class GestionService {
  async ejecutarAccion(modulo, accion, datos = {}) {
    try {
      const response = await fetch(API_BASE_URL, {
        method: 'POST',
        headers: getHeaders(),
        body: JSON.stringify({
          modulo,
          accion,
          ...datos,
        }),
      })

      const result = await response.json()

      if (!result.success) {
        throw new Error(result.error || 'Error en la operacion')
      }

      return result.data
    } catch (error) {
      console.error(`Error en ${modulo}.${accion}:`, error)
      throw error
    }
  }

  listarLotes() {
    return this.ejecutarAccion('lotes', 'listar')
  }

  crearLote(lote) {
    return this.ejecutarAccion('lotes', 'crear', lote)
  }

  actualizarLote(lote) {
    return this.ejecutarAccion('lotes', 'actualizar', lote)
  }

  eliminarLote(id_lote) {
    return this.ejecutarAccion('lotes', 'eliminar', { id_lote })
  }

  listarProduccion() {
    return this.ejecutarAccion('produccion', 'listar')
  }

  crearProduccion(produccion) {
    return this.ejecutarAccion('produccion', 'crear', produccion)
  }

  actualizarProduccion(produccion) {
    return this.ejecutarAccion('produccion', 'actualizar', produccion)
  }

  eliminarProduccion(id_conteo_huevo) {
    return this.ejecutarAccion('produccion', 'eliminar', { id_conteo_huevo })
  }

  obtenerLotesActivos() {
    return this.ejecutarAccion('produccion', 'lotes-activos')
  }

  obtenerTiposHuevo() {
    return this.ejecutarAccion('produccion', 'tipos-huevo')
  }

  listarAlimentacion() {
    return this.ejecutarAccion('alimentacion', 'listar')
  }

  crearAlimentacion(alimentacion) {
    return this.ejecutarAccion('alimentacion', 'crear', alimentacion)
  }

  actualizarAlimentacion(alimentacion) {
    return this.ejecutarAccion('alimentacion', 'actualizar', alimentacion)
  }

  eliminarAlimentacion(id_alimento) {
    return this.ejecutarAccion('alimentacion', 'eliminar', { id_alimento })
  }

  obtenerTiposAlimento() {
    return Promise.resolve([
      { codigo: 'PONEDORA', descripcion: 'Alimento Ponedora' },
      { codigo: 'LEVANTE', descripcion: 'Alimento Levante' },
      { codigo: 'INICIACION', descripcion: 'Alimento Iniciacion' },
      { codigo: 'ENGORDE', descripcion: 'Alimento Engorde' },
    ])
  }

  inicializarTiposAlimento() {
    return this.ejecutarAccion('alimentacion', 'inicializar-tipos-alimento')
  }

  listarVentas() {
    return this.ejecutarAccion('ventas', 'listar')
  }

  crearVenta(venta) {
    return this.ejecutarAccion('ventas', 'crear', venta)
  }

  actualizarVenta(venta) {
    return this.ejecutarAccion('ventas', 'actualizar', venta)
  }

  eliminarVenta(id_venta) {
    return this.ejecutarAccion('ventas', 'eliminar', { id_venta })
  }

  listarGastos() {
    return this.ejecutarAccion('gastos', 'listar')
  }

  crearGasto(gasto) {
    return this.ejecutarAccion('gastos', 'crear', gasto)
  }

  actualizarGasto(gasto) {
    return this.ejecutarAccion('gastos', 'actualizar', gasto)
  }

  eliminarGasto(id_gasto) {
    return this.ejecutarAccion('gastos', 'eliminar', { id_gasto })
  }

  listarCategoriasGasto() {
    return this.ejecutarAccion('gastos', 'categorias')
  }

  obtenerReporteMensual(mes, anio) {
    return this.ejecutarAccion('reportes', 'mensual', { mes, anio })
  }

  obtenerProduccionDiaria() {
    return this.ejecutarAccion('produccion', 'produccion-diaria')
  }
}

export default new GestionService()
