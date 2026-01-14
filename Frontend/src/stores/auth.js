import { defineStore } from 'pinia'
import { authService } from '../services/authService'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: authService.getStoredUser(),
    token: authService.getToken(),
    loading: false,
    error: null
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    currentUser: (state) => state.user
  },

  actions: {
    async login(email, password) {
      this.loading = true
      this.error = null
      try {
        const data = await authService.login(email, password)
        console.log('Pinia store - received data:', data)
        
        this.user = data.user
        this.token = data.token
        
        return data
      } catch (error) {
        this.error = error.response?.data?.message || 'Login failed'
        console.error('Login error:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async register(name, email, password, password_confirmation) {
      this.loading = true
      this.error = null
      try {
        const data = await authService.register(name, email, password, password_confirmation)
        
        this.user = data.user
        this.token = data.token
        
        return data
      } catch (error) {
        this.error = error.response?.data?.message || 'Registration failed'
        console.error('Registration error:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      this.loading = true
      try {
        await authService.logout()
        this.user = null
        this.token = null
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.loading = false
      }
    },

    async checkAuth() {
      if (!this.token) return false
      
      try {
        const user = await authService.getCurrentUser()
        this.user = user
        return true
      } catch {
        this.user = null
        this.token = null
        return false
      }
    },

    clearError() {
      this.error = null
    }
  }
})
