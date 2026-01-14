import { defineStore } from 'pinia'
import api from '../services/api'

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
    summary: {},
    loading: false
  }),

  getters: {
    totalQuantity: (state) => {
      return state.items.reduce((total, item) => total + item.quantity, 0)
    },
    itemCount: (state) => state.items.length
  },

  actions: {
    async fetchCart() {
      try {
        const response = await api.get('/cart')
        this.items = response.data.data.items || []
        this.summary = response.data.data.summary || {}
      } catch (err) {
        console.error('Error fetching cart:', err)
        this.items = []
        this.summary = {}
      }
    },

    clearCart() {
      this.items = []
      this.summary = {}
    }
  }
})
