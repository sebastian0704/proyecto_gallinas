import React, { Component, Suspense, useState } from 'react'
import { HashRouter, Route, Routes } from 'react-router-dom'
import './scss/style.scss'
import { CAlert, CButton, CCard, CCardBody, CCol, CContainer, CForm, CFormInput, CRow } from '@coreui/react'
import adminService from './services/adminService'

const loading = (
  <div className="pt-3 text-center">
    <div className="spinner-border" role="status">
      <span className="visually-hidden">Cargando...</span>
    </div>
    <p>Cargando aplicacion...</p>
  </div>
)

const DefaultLayout = React.lazy(() => import('./layout/DefaultLayout'))

const AppContent = () => {
  return (
    <main>
      <HashRouter>
        <Suspense fallback={loading}>
          <Routes>
            <Route path="*" name="Home" element={<DefaultLayout />} />
          </Routes>
        </Suspense>
      </HashRouter>
    </main>
  )
}

const Login = ({ onLogin }) => {
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')
  const [loadingLogin, setLoadingLogin] = useState(false)

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setLoadingLogin(true)

    try {
      const user = await adminService.login(email, password)
      sessionStorage.setItem('gallinas_user', JSON.stringify(user))
      onLogin(user)
    } catch (error) {
      setError(error.message || 'Usuario o contrasena incorrectos')
    } finally {
      setLoadingLogin(false)
    }
  }

  return (
    <div className="bg-light min-vh-100 d-flex flex-row align-items-center">
      <CContainer>
        <CRow className="justify-content-center">
          <CCol md={6} lg={4}>
            <CCard className="p-4">
              <CCardBody>
                <h1 className="text-center mb-4">Iniciar Sesion</h1>
                {error && <CAlert color="danger">{error}</CAlert>}
                <CForm onSubmit={handleSubmit}>
                  <CFormInput
                    type="email"
                    placeholder="Correo electronico"
                    className="mb-3"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    required
                  />
                  <CFormInput
                    type="password"
                    placeholder="Contrasena"
                    className="mb-4"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    required
                  />
                  <CButton color="primary" className="w-100" type="submit" disabled={loadingLogin}>
                    {loadingLogin ? 'Ingresando...' : 'Ingresar'}
                  </CButton>
                </CForm>
              </CCardBody>
            </CCard>
          </CCol>
        </CRow>
      </CContainer>
    </div>
  )
}

class App extends Component {
  constructor(props) {
    super(props)
    this.state = {
      isAuthenticated: Boolean(sessionStorage.getItem('gallinas_user')),
      user: JSON.parse(sessionStorage.getItem('gallinas_user') || 'null'),
    }
  }

  handleLogin = (user) => {
    this.setState({ isAuthenticated: true, user })
  }

  render() {
    return this.state.isAuthenticated ? <AppContent /> : <Login onLogin={this.handleLogin} />
  }
}

export default App
