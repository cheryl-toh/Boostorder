<!-- eslint-disable vue/multi-word-component-names -->
<template>
  <div class="cart-container">
    <h1>Shopping Cart</h1>
    
    <div v-if="loading" class="loading">
      <p>Loading cart...</p>
    </div>

    <div v-else-if="cartItems.length === 0" class="empty-cart">
      <p>Your cart is empty</p>
      <router-link to="/" class="btn-shop">Continue Shopping</router-link>
    </div>

    <div v-else class="cart-content">
      <div class="cart-items">
        <div v-for="item in cartItems" :key="item.id" class="cart-item">
          <div class="item-image">
            <img :src="item.image || 'https://via.placeholder.com/100'" :alt="item.name" />
          </div>
          <div class="item-info">
            <h3>{{ item.name }}</h3>
            <p class="item-price">${{ item.price }} each</p>
          </div>
          <div class="item-actions">
            <div class="quantity-control">
              <button 
                @click="decreaseQuantity(item)" 
                class="btn-quantity"
                :disabled="updatingQuantity[item.product_id]"
              >
                -
              </button>
              <span class="quantity-display">{{ item.quantity }}</span>
              <button 
                @click="increaseQuantity(item)" 
                class="btn-quantity"
                :disabled="updatingQuantity[item.product_id]"
              >
                +
              </button>
            </div>
            <span class="item-total">${{ (item.price * item.quantity).toFixed(2) }}</span>
          </div>
        </div>
      </div>

      <div class="cart-summary">
        <h2>Order Summary</h2>
        <div class="summary-row total">
          <span>Total:</span>
          <span>${{ cartSummary.total }}</span>
        </div>
        <button @click="checkout" class="btn-checkout">Proceed to Checkout</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '../stores/cart'
import api from '../services/api'

const router = useRouter()
const cartStore = useCartStore()
const cartItems = ref([])
const cartSummary = ref({})
const loading = ref(false)
const updatingQuantity = reactive({})
const updateTimeouts = reactive({})

const fetchCart = async () => {
  loading.value = true
  try {
    const response = await api.get('/cart')
    cartItems.value = response.data.data.items
    console.log('Cart items:', cartItems.value)
    console.log('Cart summary:', response.data.data.summary)
    cartSummary.value = response.data.data.summary
    // Update cart store to refresh badge
    await cartStore.fetchCart()
  } catch (err) {
    console.error('Error fetching cart:', err)
  } finally {
    loading.value = false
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

const increaseQuantity = (item) => {
  const newQuantity = item.quantity + 1
  // Update local state immediately for responsive UI
  item.quantity = newQuantity
  // Debounce API call
  debouncedUpdate(item.product_id, newQuantity)
}

const decreaseQuantity = (item) => {
  const newQuantity = item.quantity - 1
  
  if (newQuantity === 0) {
    // Immediately update to 0 (which removes the item)
    updateQuantityAPI(item.product_id, 0)
    // Optimistically update UI
    cartItems.value = cartItems.value.filter(i => i.product_id !== item.product_id)
  } else {
    // Update local state immediately for responsive UI
    item.quantity = newQuantity
    // Debounce API call
    debouncedUpdate(item.product_id, newQuantity)
  }
}

const checkout = async () => {
  try {
    const response = await api.post('/order/checkout')
    const orderData = response.data.data
    // Pass the created order data to checkout page
    router.push({
      name: 'Checkout',
      params: { orderId: orderData.id },
      state: { order: orderData }
    })
  } catch (err) {
    alert(err.response?.data?.message || 'Failed to checkout')
    console.error('Error during checkout:', err)
  }
}

onMounted(() => {
  fetchCart()
})
</script>

<style scoped>
.cart-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 20px;
}

h1 {
  font-size: 36px;
  color: #333;
  margin-bottom: 30px;
}

.loading,
.empty-cart {
  text-align: center;
  padding: 60px 20px;
}

.btn-shop {
  display: inline-block;
  margin-top: 20px;
  background: #667eea;
  color: white;
  padding: 12px 24px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s ease;
}

.btn-shop:hover {
  background: #5568d3;
}

.cart-content {
  display: grid;
  grid-template-columns: 1fr 350px;
  gap: 30px;
}

.cart-items {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.cart-item {
  background: white;
  padding: 16px;
  border-radius: 12px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  display: flex;
  gap: 15px;
  align-items: center;
}

.item-image {
  width: 60px;
  height: 60px;
  border-radius: 6px;
  overflow: hidden;
  background: #f5f5f5;
  flex-shrink: 0;
}

.item-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.item-info {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.item-info h3 {
  font-size: 16px;
  color: #333;
  margin-bottom: 4px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.item-price {
  color: #666;
  font-size: 13px;
}

.item-actions {
  display: flex;
  align-items: center;
  gap: 20px;
}

.quantity-control {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #f5f5f5;
  border-radius: 8px;
  padding: 4px;
}

.btn-quantity {
  background: white;
  color: #667eea;
  border: 1px solid #e0e0e0;
  width: 32px;
  height: 32px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 18px;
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
  min-width: 30px;
  text-align: center;
  font-weight: 600;
  font-size: 16px;
  color: #333;
}

.item-total {
  font-size: 20px;
  font-weight: 700;
  color: #667eea;
  min-width: 80px;
  text-align: right;
}

.cart-summary {
  background: white;
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  height: fit-content;
  position: sticky;
  top: 20px;
}

.cart-summary h2 {
  font-size: 24px;
  color: #333;
  margin-bottom: 20px;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  color: #666;
  font-size: 16px;
}

.summary-row.total {
  border-top: 2px solid #e0e0e0;
  margin-top: 10px;
  padding-top: 20px;
  font-size: 20px;
  font-weight: 700;
  color: #333;
}

.btn-checkout {
  width: 100%;
  margin-top: 20px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 14px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-checkout:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

@media (max-width: 768px) {
  .cart-content {
    grid-template-columns: 1fr;
  }
  
  .cart-summary {
    position: static;
  }

  .cart-item {
    flex-wrap: wrap;
  }

  .item-image {
    width: 60px;
    height: 60px;
  }

  .item-info {
    flex: 1;
    min-width: 150px;
  }

  .item-actions {
    width: 100%;
    flex-wrap: wrap;
    justify-content: space-between;
  }
}
</style>
