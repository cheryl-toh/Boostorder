import api from './api'

export const authService = {
  async login(email, password) {
    const response = await api.post('/login', { email, password })
    console.log('Login response:', response)
    console.log('Login response:', response.data)
    
    // Backend returns { data: user, access_token: token }
    const token = response.data.access_token || response.data.token
    const user = response.data.data || response.data.user
    
    if (token && user) {
      localStorage.setItem('token', token)
      localStorage.setItem('user', JSON.stringify(user))
      console.log('Token and user stored in localStorage')
    } else {
      console.error('Missing token or user in response:', { token: !!token, user: !!user })
    }
    
    return { token, user }
  },

  async register(name, email, password, password_confirmation) {
    const response = await api.post('/register', {
      name,
      email,
      password,
      password_confirmation
    })
    console.log('Register response:', response.data)
    
    // Backend returns { data: user, access_token: token }
    const token = response.data.access_token || response.data.token
    const user = response.data.data || response.data.user
    
    if (token && user) {
      localStorage.setItem('token', token)
      localStorage.setItem('user', JSON.stringify(user))
      console.log('Token and user stored in localStorage')
    } else {
      console.error('Missing token or user in response:', { token: !!token, user: !!user })
    }
    
    return { token, user }
  },

  async logout() {
    try {
      await api.post('/logout')
    } finally {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
    }
  },

  async getCurrentUser() {
    const response = await api.get('/user')
    return response.data
  },

  getStoredUser() {
    const user = localStorage.getItem('user')
    return user ? JSON.parse(user) : null
  },

  getToken() {
    return localStorage.getItem('token')
  },

  isAuthenticated() {
    return !!this.getToken()
  }
}
