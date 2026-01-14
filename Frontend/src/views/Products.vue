<!-- eslint-disable vue/multi-word-component-names -->
<template>
  <div class="products-container">
    <div class="header">
      <h1>Products</h1>
      <p class="subtitle">Browse our amazing collection</p>
    </div>

    <div v-if="loading" class="loading">
      <p>Loading products...</p>
    </div>

    <div v-else-if="error" class="error">
      <p>{{ error }}</p>
      <button @click="fetchProducts" class="btn-retry">Retry</button>
    </div>

    <div v-else-if="products.length === 0" class="empty">
      <p>No products available at the moment.</p>
    </div>

    <div v-else class="products-grid">
      <div v-for="product in products" :key="product.id" class="product-card">
        <div class="product-image">
          <img :src="product.image" :alt="product.name" />
        </div>
        <div class="product-info">
          <h3>{{ product.name }}</h3>
          <p class="product-description">{{ truncateDescription(product.description) }}</p>
          <div class="product-footer">
            <span class="product-price">${{ product.price }}</span>
            
            <!-- Show quantity controls if product is in cart -->
            <div v-if="isInCart(product.id)" class="quantity-control">
              <button 
                @click="decreaseQuantity(product.id)" 
                class="btn-quantity"
                :disabled="updatingQuantity[product.id]"
              >
                -
              </button>
              <span class="quantity-display">{{ getCartQuantity(product.id) }}</span>
              <button 
                @click="increaseQuantity(product.id)" 
                class="btn-quantity"
                :disabled="updatingQuantity[product.id]"
              >
                +
              </button>
            </div>
            
            <!-- Show Add to Cart button if product is not in cart -->
            <button 
              v-else
              @click="addToCart(product)" 
              class="btn-add-cart" 
              :disabled="addingToCart[product.id]"
            >
              {{ addingToCart[product.id] ? 'Adding...' : 'Add to Cart' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useCartStore } from '../stores/cart'
import api from '../services/api'

const cartStore = useCartStore()
const products = ref([])
const cartItems = ref([])
const loading = ref(false)
const error = ref(null)
const addingToCart = reactive({})
const updatingQuantity = reactive({})
const updateTimeouts = reactive({})

const fetchProducts = async () => {
  loading.value = true
  error.value = null
  try {
    const response = await api.get('/product')
    products.value = response.data.data
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to load products'
    console.error('Error fetching products:', err)
  } finally {
    loading.value = false
  }
}

const fetchCart = async () => {
  try {
    const response = await api.get('/cart')
    cartItems.value = response.data.data.items || []
    // Update cart store to refresh badge
    await cartStore.fetchCart()
  } catch (err) {
    console.error('Error fetching cart:', err)
  }
}

const isInCart = (productId) => {
  return cartItems.value.some(item => item.product_id === productId)
}

const getCartQuantity = (productId) => {
  const item = cartItems.value.find(item => item.product_id === productId)
  return item ? item.quantity : 0
}

const addToCart = async (product) => {
  addingToCart[product.id] = true
  try {
    await api.post('/cart/add', {
      product_id: product.id,
      quantity: 1
    })
    await fetchCart() // Refresh cart to show quantity controls
  } catch (err) {
    alert(err.response?.data?.message || 'Failed to add product to cart')
    console.error('Error adding to cart:', err)
  } finally {
    addingToCart[product.id] = false
  }
}

const updateQuantityAPI = async (productId, newQuantity) => {
  try {
    updatingQuantity[productId] = true
    await api.post('/cart/update-quantity', {
      product_id: productId,
      quantity: newQuantity
    })
    await fetchCart()
  } catch (err) {
    alert(err.response?.data?.message || 'Failed to update quantity')
    console.error('Error updating quantity:', err)
    await fetchCart() // Reload to reset quantity
  } finally {
    updatingQuantity[productId] = false
  }
}

const debouncedUpdate = (productId, newQuantity) => {
  // Clear existing timeout for this product
  if (updateTimeouts[productId]) {
    clearTimeout(updateTimeouts[productId])
  }

  // Set new timeout
  updateTimeouts[productId] = setTimeout(() => {
    updateQuantityAPI(productId, newQuantity)
  }, 500) // 0.5 second delay
}

const increaseQuantity = (productId) => {
  const item = cartItems.value.find(item => item.product_id === productId)
  if (item) {
    const newQuantity = item.quantity + 1
    // Update local state immediately for responsive UI
    item.quantity = newQuantity
    // Debounce API call
    debouncedUpdate(productId, newQuantity)
  }
}

const decreaseQuantity = (productId) => {
  const item = cartItems.value.find(item => item.product_id === productId)
  if (item) {
    const newQuantity = item.quantity - 1
    
    if (newQuantity === 0) {
      // Immediately update to 0 (which removes the item)
      updateQuantityAPI(productId, 0)
      // Optimistically update UI
      cartItems.value = cartItems.value.filter(i => i.product_id !== productId)
    } else {
      // Update local state immediately for responsive UI
      item.quantity = newQuantity
      // Debounce API call
      debouncedUpdate(productId, newQuantity)
    }
  }
}

const truncateDescription = (description) => {
  if (!description) return ''
  if (description.length <= 50) return description
  return description.substring(0, 50) + '...'
}

onMounted(async () => {
  await fetchProducts()
  await fetchCart()
})
</script>

<style scoped>
.products-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 20px;
}

.header {
  text-align: center;
  margin-bottom: 40px;
}

.header h1 {
  font-size: 42px;
  color: #333;
  margin-bottom: 10px;
}

.subtitle {
  font-size: 18px;
  color: #666;
}

.loading,
.error,
.empty {
  text-align: center;
  padding: 60px 20px;
  font-size: 18px;
  color: #666;
}

.error {
  color: #c33;
}

.btn-retry {
  margin-top: 20px;
  background: #667eea;
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.btn-retry:hover {
  background: #5568d3;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 30px;
}

.product-card {
  background: white;
  /* border-radius: 12px; */
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
}

.product-image {
  width: 100%;
  padding-top: 100%; /* 1:1 Aspect Ratio - Makes it square */
  position: relative;
  overflow: hidden;
  background: #f5f5f5;
}

.product-image img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.product-info {
  padding: 20px;
}

.product-info h3 {
  font-size: 20px;
  color: #333;
  margin-bottom: 10px;
}

.product-description {
  font-size: 14px;
  color: #666;
  margin-bottom: 15px;
  line-height: 1.5;
  min-height: 42px;
}

.product-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 15px;
}

.product-price {
  font-size: 24px;
  font-weight: 700;
  color: #667eea;
}

.quantity-control {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #f5f5f5;
  border-radius: 8px;
  padding: 4px;
}

.btn-quantity {
  background: white;
  color: #667eea;
  border: 1px solid #e0e0e0;
  width: 30px;
  height: 30px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.btn-quantity:hover:not(:disabled) {
  background: #667eea;
  color: white;
  border-color: #667eea;
}

.btn-quantity:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.quantity-display {
  min-width: 25px;
  text-align: center;
  font-weight: 600;
  font-size: 14px;
  color: #333;
}

.btn-add-cart {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-add-cart:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.btn-add-cart:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>
