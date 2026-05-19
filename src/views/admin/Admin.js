import React, { useEffect, useState } from 'react'
import {
  CAlert,
  CBadge,
  CButton,
  CCard,
  CCardBody,
  CCardHeader,
  CCol,
  CForm,
  CFormInput,
  CFormLabel,
  CFormSelect,
  CModal,
  CModalBody,
  CModalFooter,
  CModalHeader,
  CModalTitle,
  CRow,
  CSpinner,
  CTable,
  CTableBody,
  CTableDataCell,
  CTableHead,
  CTableHeaderCell,
  CTableRow,
} from '@coreui/react'
import CIcon from '@coreui/icons-react'
import { cilPencil, cilTrash, cilUserPlus } from '@coreui/icons'
import adminService from '../../services/adminService'

const emptyForm = {
  nombre: '',
  email: '',
  telefono: '',
  empresa: '',
  direccion: '',
  ciudad: '',
  password: '',
  id_estado: 1,
  id_tipo_usuario: 2,
}

const Admin = () => {
  const [users, setUsers] = useState([])
  const [estados, setEstados] = useState([])
  const [tiposUsuario, setTiposUsuario] = useState([])
  const [loading, setLoading] = useState(true)
  const [showModal, setShowModal] = useState(false)
  const [editingUser, setEditingUser] = useState(null)
  const [alert, setAlert] = useState(null)
  const [formData, setFormData] = useState(emptyForm)

  useEffect(() => {
    loadData()
  }, [])

  const showAlert = (message, color = 'info') => {
    setAlert({ message, color })
    setTimeout(() => setAlert(null), 5000)
  }

  const loadData = async () => {
    try {
      setLoading(true)
      const [usersData, estadosData, tiposData] = await Promise.all([
        adminService.listUsers(),
        adminService.listEstados(),
        adminService.listTiposUsuario(),
      ])
      setUsers(usersData)
      setEstados(estadosData)
      setTiposUsuario(tiposData)
    } catch (error) {
      showAlert('Error cargando usuarios: ' + error.message, 'danger')
    } finally {
      setLoading(false)
    }
  }

  const handleCreateUser = () => {
    setEditingUser(null)
    setFormData(emptyForm)
    setShowModal(true)
  }

  const handleEditUser = (user) => {
    setEditingUser(user)
    setFormData({
      id_usuario: user.id_usuario,
      nombre: user.nombre || '',
      email: user.email || '',
      telefono: user.telefono || '',
      empresa: user.empresa || '',
      direccion: user.direccion || '',
      ciudad: user.ciudad || '',
      password: '',
      id_estado: user.id_estado || 1,
      id_tipo_usuario: user.id_tipo_usuario || 2,
    })
    setShowModal(true)
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    try {
      if (editingUser) {
        await adminService.updateUser(formData)
        showAlert('Usuario actualizado exitosamente', 'success')
      } else {
        await adminService.createUser(formData)
        showAlert('Usuario creado exitosamente', 'success')
      }
      setShowModal(false)
      loadData()
    } catch (error) {
      showAlert('Error al guardar usuario: ' + error.message, 'danger')
    }
  }

  const handleDeleteUser = async (user) => {
    if (window.confirm(`Esta seguro de eliminar al usuario ${user.email}?`)) {
      try {
        await adminService.deleteUser(user.id_usuario)
        showAlert('Usuario eliminado exitosamente', 'success')
        loadData()
      } catch (error) {
        showAlert('Error al eliminar usuario: ' + error.message, 'danger')
      }
    }
  }

  const getEstadoBadge = (estado) => {
    const color = estado === 'ACTIVO' ? 'success' : estado === 'INACTIVO' ? 'warning' : 'secondary'
    return <CBadge color={color}>{estado}</CBadge>
  }

  return (
    <>
      <CRow>
        <CCol>
          <CCard>
            <CCardHeader className="d-flex justify-content-between align-items-center">
              <h4 className="mb-0">Administracion de Usuarios</h4>
              <CButton color="primary" onClick={handleCreateUser}>
                <CIcon icon={cilUserPlus} className="me-2" />
                Crear Usuario
              </CButton>
            </CCardHeader>
            <CCardBody>
              {alert && (
                <CAlert color={alert.color} dismissible onClose={() => setAlert(null)}>
                  {alert.message}
                </CAlert>
              )}

              <CTable hover responsive>
                <CTableHead>
                  <CTableRow>
                    <CTableHeaderCell>ID</CTableHeaderCell>
                    <CTableHeaderCell>Nombre</CTableHeaderCell>
                    <CTableHeaderCell>Email</CTableHeaderCell>
                    <CTableHeaderCell>Telefono</CTableHeaderCell>
                    <CTableHeaderCell>Empresa</CTableHeaderCell>
                    <CTableHeaderCell>Ciudad</CTableHeaderCell>
                    <CTableHeaderCell>Tipo</CTableHeaderCell>
                    <CTableHeaderCell>Estado</CTableHeaderCell>
                    <CTableHeaderCell>Acciones</CTableHeaderCell>
                  </CTableRow>
                </CTableHead>
                <CTableBody>
                  {loading ? (
                    <CTableRow>
                      <CTableDataCell colSpan="9" className="text-center">
                        <CSpinner size="sm" /> Cargando usuarios...
                      </CTableDataCell>
                    </CTableRow>
                  ) : users.length === 0 ? (
                    <CTableRow>
                      <CTableDataCell colSpan="9" className="text-center">
                        No hay usuarios registrados
                      </CTableDataCell>
                    </CTableRow>
                  ) : (
                    users.map((user) => (
                      <CTableRow key={user.id_usuario}>
                        <CTableDataCell>{user.id_usuario}</CTableDataCell>
                        <CTableDataCell>{user.nombre}</CTableDataCell>
                        <CTableDataCell>{user.email}</CTableDataCell>
                        <CTableDataCell>{user.telefono || '-'}</CTableDataCell>
                        <CTableDataCell>{user.empresa || '-'}</CTableDataCell>
                        <CTableDataCell>{user.ciudad || '-'}</CTableDataCell>
                        <CTableDataCell>{user.tipo_usuario}</CTableDataCell>
                        <CTableDataCell>{getEstadoBadge(user.estado)}</CTableDataCell>
                        <CTableDataCell>
                          <CButton
                            color="info"
                            size="sm"
                            onClick={() => handleEditUser(user)}
                            className="me-2"
                          >
                            <CIcon icon={cilPencil} />
                          </CButton>
                          <CButton color="danger" size="sm" onClick={() => handleDeleteUser(user)}>
                            <CIcon icon={cilTrash} />
                          </CButton>
                        </CTableDataCell>
                      </CTableRow>
                    ))
                  )}
                </CTableBody>
              </CTable>
            </CCardBody>
          </CCard>
        </CCol>
      </CRow>

      <CModal visible={showModal} onClose={() => setShowModal(false)} size="lg">
        <CModalHeader>
          <CModalTitle>{editingUser ? 'Editar Usuario' : 'Crear Usuario'}</CModalTitle>
        </CModalHeader>
        <CForm onSubmit={handleSubmit}>
          <CModalBody>
            <CRow>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Nombre</CFormLabel>
                  <CFormInput
                    value={formData.nombre}
                    onChange={(e) => setFormData({ ...formData, nombre: e.target.value })}
                    required
                  />
                </div>
              </CCol>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Email</CFormLabel>
                  <CFormInput
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    required
                  />
                </div>
              </CCol>
            </CRow>

            <CRow>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Telefono</CFormLabel>
                  <CFormInput
                    value={formData.telefono}
                    onChange={(e) => setFormData({ ...formData, telefono: e.target.value })}
                  />
                </div>
              </CCol>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Empresa</CFormLabel>
                  <CFormInput
                    value={formData.empresa}
                    onChange={(e) => setFormData({ ...formData, empresa: e.target.value })}
                  />
                </div>
              </CCol>
            </CRow>

            <CRow>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Direccion</CFormLabel>
                  <CFormInput
                    value={formData.direccion}
                    onChange={(e) => setFormData({ ...formData, direccion: e.target.value })}
                  />
                </div>
              </CCol>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Ciudad</CFormLabel>
                  <CFormInput
                    value={formData.ciudad}
                    onChange={(e) => setFormData({ ...formData, ciudad: e.target.value })}
                  />
                </div>
              </CCol>
            </CRow>

            <CRow>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Estado</CFormLabel>
                  <CFormSelect
                    value={formData.id_estado}
                    onChange={(e) => setFormData({ ...formData, id_estado: parseInt(e.target.value) })}
                  >
                    {estados.map((estado) => (
                      <option key={estado.id_estado} value={estado.id_estado}>
                        {estado.descripcion}
                      </option>
                    ))}
                  </CFormSelect>
                </div>
              </CCol>
              <CCol md={6}>
                <div className="mb-3">
                  <CFormLabel>Tipo de Usuario</CFormLabel>
                  <CFormSelect
                    value={formData.id_tipo_usuario}
                    onChange={(e) =>
                      setFormData({ ...formData, id_tipo_usuario: parseInt(e.target.value) })
                    }
                  >
                    {tiposUsuario.map((tipo) => (
                      <option key={tipo.id_tipo_usuario} value={tipo.id_tipo_usuario}>
                        {tipo.descripcion}
                      </option>
                    ))}
                  </CFormSelect>
                </div>
              </CCol>
            </CRow>

            <div className="mb-3">
              <CFormLabel>
                Contrasena {editingUser ? '(dejar vacia para no cambiarla)' : ''}
              </CFormLabel>
              <CFormInput
                type="password"
                value={formData.password}
                onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                required={!editingUser}
              />
            </div>
          </CModalBody>
          <CModalFooter>
            <CButton color="secondary" onClick={() => setShowModal(false)}>
              Cancelar
            </CButton>
            <CButton color="primary" type="submit">
              {editingUser ? 'Actualizar' : 'Crear'}
            </CButton>
          </CModalFooter>
        </CForm>
      </CModal>
    </>
  )
}

export default Admin
