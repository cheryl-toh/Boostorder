<!-- eslint-disable vue/multi-word-component-names -->
<template>
  <div class="checkout-container">
    <div class="checkout-header">
      <button @click="goBack" class="btn-back">
        <span class="arrow">←</span> Back
      </button>
      <h1>Checkout</h1>
    </div>

    <div v-if="loading" class="loading">
      <p>Loading order details...</p>
    </div>

    <div v-else-if="error" class="error">
      <p>{{ error }}</p>
      <button @click="fetchOrderDetails" class="btn-retry">Retry</button>
    </div>

    <div v-else-if="order" class="checkout-content">
      <div class="order-details">
        <h2>Order #{{ order.id }}</h2>
        <p class="order-date">{{ formatDate(order.created_at) }}</p>
        
        <div class="order-items">
          <h3>Items</h3>
          <div v-for="item in order.items" :key="item.id" class="order-item">
            <div class="item-image">
              <img :src="item.product?.image || 'https://via.placeholder.com/60'" :alt="item.product?.name" />
            </div>
            <div class="item-details">
              <h4>{{ item.product?.name }}</h4>
              <p>${{ item.price }} × {{ item.quantity }}</p>
            </div>
            <div class="item-total">
              ${{ (item.price * item.quantity).toFixed(2) }}
            </div>
          </div>
        </div>

        <div class="order-summary">
          <div class="summary-row total">
            <span>Total:</span>
            <span>${{ order.total }}</span>
          </div>
        </div>

        <div class="order-status">
          <span :class="['status-badge', order.status]">{{ order.status }}</span>
        </div>
      </div>

      <div class="payment-section">
        <h3>Payment</h3>
        <p class="payment-info">Complete your payment to finalize this order.</p>
        
        <button 
          v-if="order.status === 'pending'"
          @click="confirmPayment" 
          class="btn-confirm-payment"
          :disabled="paying"
        >
          {{ paying ? 'Processing...' : 'Confirm Payment' }}
        </button>

        <div v-else class="payment-completed">
          <p>✓ Payment completed successfully!</p>
          <router-link to="/orders" class="btn-view-orders">View My Orders</router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import api from '../services/api'

const router = useRouter()
const route = useRoute()

const order = ref(null)
const loading = ref(false)
const error = ref(null)
const paying = ref(false)

const orderId = route.params.orderId

// Check if order data was passed from previous page
const passedOrderData = history.state?.order

const fetchOrderDetails = async () => {
  // If order data was passed, use it directly
  if (passedOrderData && passedOrderData.id === parseInt(orderId)) {
    order.value = passedOrderData
    return
  }

  // Otherwise, fetch from API
  loading.value = true
  error.value = null
  try {
    const response = await api.get(`/order/${orderId}`)
    order.value = response.data.data
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to load order details'
    console.error('Error fetching order:', err)
  } finally {
    loading.value = false
  }
}

const confirmPayment = async () => {
  paying.value = true
  try {
    await api.post(`/order/${orderId}/pay`)
    await fetchOrderDetails() // Refresh order to show updated status
    setTimeout(() => {
      router.push('/orders')
    }, 1500)
  } catch (err) {
    alert(err.response?.data?.message || 'Payment failed')
    console.error('Error processing payment:', err)
  } finally {
    paying.value = false
  }
}

const goBack = () => {
  router.back()
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(() => {
  fetchOrderDetails()
})
</script>

<style scoped>
.checkout-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 40px 20px;
}

.checkout-header {
  display: flex;
  align-items: center;
  gap: 20px;
  margin-bottom: 30px;
}

.btn-back {
  background: white;
  border: 2px solid #e0e0e0;
  padding: 10px 20px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 500;
  color: #333;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s ease;
}

.btn-back:hover {
  border-color: #667eea;
  color: #667eea;
}

.arrow {
  font-size: 20px;
}

.checkout-header h1 {
  font-size: 32px;
  color: #333;
  margin: 0;
}

.loading,
.error {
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
}

.checkout-content {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.order-details {
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.order-details h2 {
  font-size: 24px;
  color: #333;
  margin-bottom: 5px;
}

.order-date {
  color: #666;
  font-size: 14px;
  margin-bottom: 20px;
}

.order-items h3 {
  font-size: 18px;
  color: #333;
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 2px solid #f0f0f0;
}

.order-item {
  display: flex;
  gap: 15px;
  align-items: center;
  padding: 15px 0;
  border-bottom: 2px solid #f0f0f0;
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

.item-details {
  flex: 1;
}

.item-details h4 {
  font-size: 16px;
  color: #333;
  margin-bottom: 4px;
}

.item-details p {
  font-size: 13px;
  color: #666;
}

.item-total {
  font-size: 18px;
  font-weight: 600;
  color: #667eea;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  padding: 8px 0;
  font-size: 16px;
  color: #666;
}

.summary-row.total {
  font-size: 20px;
  font-weight: 700;
  color: #333;
  padding-top: 15px;
  margin-top: 10px;
}

.order-status {
  margin-top: 20px;
}

.status-badge {
  display: inline-block;
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 14px;
  font-weight: 600;
  text-transform: uppercase;
}

.status-badge.pending {
  background: #fff3cd;
  color: #856404;
}

.status-badge.paid {
  background: #d4edda;
  color: #155724;
}

.status-badge.completed {
  background: #d1ecf1;
  color: #0c5460;
}

.payment-section {
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.payment-section h3 {
  font-size: 20px;
  color: #333;
  margin-bottom: 10px;
}

.payment-info {
  color: #666;
  margin-bottom: 20px;
}

.btn-confirm-payment {
  width: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 16px;
  border-radius: 8px;
  font-size: 18px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-confirm-payment:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.btn-confirm-payment:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.payment-completed {
  text-align: center;
  padding: 20px;
}

.payment-completed p {
  font-size: 18px;
  color: #155724;
  margin-bottom: 20px;
}

.btn-view-orders {
  display: inline-block;
  background: #667eea;
  color: white;
  padding: 12px 32px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s ease;
}

.btn-view-orders:hover {
  background: #5568d3;
}

@media (max-width: 768px) {
  .checkout-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .order-item {
    flex-wrap: wrap;
  }

  .item-total {
    width: 100%;
    text-align: right;
    margin-top: 10px;
  }
}
</style>
