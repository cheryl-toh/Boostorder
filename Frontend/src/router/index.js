import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/AuthPage.vue'),
    meta: { requiresGuest: true }
  },
  {
    path: '/',
    name: 'Home',
    component: () => import('../views/Products.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/cart',
    name: 'Cart',
    component: () => import('../views/Cart.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/orders',
    name: 'Orders',
    component: () => import('../views/Orders.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/checkout/:orderId',
    name: 'Checkout',
    component: () => import('../views/CheckoutPage.vue'),
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation guards - will be set up after Pinia is initialized
export function setupRouterGuards() {
  router.beforeEach(async (to, from, next) => {
    // Dynamically import to ensure Pinia is available
    const { useAuthStore } = await import('../stores/auth')
    const authStore = useAuthStore()
    const isAuthenticated = authStore.isAuthenticated

    console.log('Navigation guard:', {
      to: to.path,
      from: from.path,
      isAuthenticated,
      token: !!authStore.token,
      user: authStore.user,
      requiresAuth: to.meta.requiresAuth,
      requiresGuest: to.meta.requiresGuest
    })

    // If route requires auth and user is not authenticated
    if (to.meta.requiresAuth && !isAuthenticated) {
      console.log('Redirecting to login - not authenticated')
      next('/login')
    }
    // If route requires guest (login/register) and user is already authenticated
    else if (to.meta.requiresGuest && isAuthenticated) {
      console.log('Redirecting to home - already authenticated')
      next('/')
    }
    // Otherwise, proceed
    else {
      console.log('Proceeding to route')
      next()
    }
  })
}

export default router
