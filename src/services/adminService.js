import { API_CONFIG, getHeaders } from '../config/api'

const API_BASE_URL = API_CONFIG.ADMIN_API_URL

class AdminService {
  async ejecutarAccion(accion, datos = {}) {
    const response = await fetch(API_BASE_URL, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({
        modulo: 'usuarios',
        accion,
        ...datos,
      }),
    })

    const result = await response.json()

    if (!result.success) {
      throw new Error(result.error || 'Error en la operacion')
    }

    return result.data
  }

  listUsers() {
    return this.ejecutarAccion('listar')
  }

  login(email, password) {
    return this.ejecutarAccion('login', { email, password })
  }

  createUser(userData) {
    return this.ejecutarAccion('crear', userData)
  }

  updateUser(userData) {
    return this.ejecutarAccion('actualizar', userData)
  }

  deleteUser(id_usuario) {
    return this.ejecutarAccion('eliminar', { id_usuario })
  }

  listEstados() {
    return this.ejecutarAccion('estados')
  }

  listTiposUsuario() {
    return this.ejecutarAccion('tipos-usuario')
  }
}

export default new AdminService()
