# Authentication Setup for BoostOrder Frontend

This document explains the authentication system implemented in the Vue.js frontend.

## Features

✅ **User Registration & Login**
- Beautiful, modern authentication page with form validation
- Toggle between login and register modes
- Error handling and loading states

✅ **Route Protection**
- Authenticated routes (requires login): Home, Products, Cart, Orders
- Guest routes (redirects if logged in): Login/Register page
- Automatic redirect to login if not authenticated
- Automatic redirect to home if already logged in and trying to access login

✅ **State Management**
- Pinia store for managing authentication state
- Persistent storage using localStorage
- Token-based authentication with automatic header injection

✅ **Modern UI/UX**
- Responsive design that works on all devices
- Gradient backgrounds and smooth animations
- Clean navigation header with user info and logout button
- Consistent styling across all pages

## Project Structure

```
Frontend/src/
├── services/
│   ├── api.js              # Axios instance with interceptors
│   └── authService.js      # Authentication API calls
├── stores/
│   └── auth.js             # Pinia auth store
├── router/
│   └── index.js            # Vue Router with navigation guards
├── views/
│   ├── AuthPage.vue        # Login/Register page
│   ├── Products.vue        # Home/Products listing (protected)
│   ├── Cart.vue            # Shopping cart (protected)
│   └── Orders.vue          # User orders (protected)
├── App.vue                 # Main app component with header
└── main.js                 # App entry point
```

## How It Works

### 1. Authentication Flow

**Login/Register:**
1. User enters credentials on `/login` page
2. Form submits to backend API (`/api/login` or `/api/register`)
3. Backend returns JWT token and user data
4. Token and user stored in localStorage
5. User redirected to home page (`/`)

**Logout:**
1. User clicks logout button in header
2. API call to `/api/logout` (optional, clears server-side session)
3. Token and user data removed from localStorage
4. User redirected to login page

### 2. Route Guards

The router uses `beforeEach` navigation guard to:
- Check if route requires authentication (`meta.requiresAuth`)
- Check if route requires guest status (`meta.requiresGuest`)
- Redirect to `/login` if authentication required but not logged in
- Redirect to `/` if already logged in and trying to access login page

### 3. API Integration

**Axios Interceptors:**
- **Request Interceptor:** Automatically adds `Authorization: Bearer {token}` header to all requests
- **Response Interceptor:** Handles 401 (Unauthorized) errors by clearing auth state and redirecting to login

### 4. State Management

**Pinia Auth Store** (`stores/auth.js`):
- `state`: user, token, loading, error
- `getters`: isAuthenticated, currentUser
- `actions`: login, register, logout, checkAuth

## Configuration

### API Base URL

The API base URL is configured in `src/services/api.js`:

```javascript
baseURL: 'http://localhost:8000/api'
```

You can change this to match your backend API URL. For production, consider using environment variables:

```javascript
baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'
```

Then create a `.env` file:
```
VITE_API_BASE_URL=http://localhost:8000/api
```

### CORS Configuration

Make sure your Laravel backend has CORS properly configured to accept requests from the frontend. The frontend sends requests with `withCredentials: true` for cookie-based sessions.

## Running the Application

1. **Install dependencies:**
   ```bash
   npm install
   ```

2. **Start development server:**
   ```bash
   npm run dev
   ```

3. **Build for production:**
   ```bash
   npm run build
   ```

## Backend API Endpoints

The frontend expects the following API endpoints:

**Public:**
- `POST /api/login` - Login with email and password
- `POST /api/register` - Register new user

**Protected (requires authentication):**
- `GET /api/user` - Get current user
- `POST /api/logout` - Logout user
- `GET /api/product` - Get all products
- `GET /api/cart` - Get user's cart
- `POST /api/cart/add` - Add product to cart
- `POST /api/cart/remove` - Remove product from cart
- `GET /api/order` - Get user's orders
- `POST /api/order/checkout` - Create order from cart
- `POST /api/order/{orderId}/pay` - Pay for order

## Styling

The application uses a consistent color scheme:
- Primary Gradient: `#667eea` to `#764ba2`
- Background: `#f5f7fa`
- White cards with subtle shadows
- Responsive design with mobile breakpoints

## Security Considerations

1. **Token Storage:** JWT tokens are stored in localStorage (consider httpOnly cookies for production)
2. **HTTPS:** Always use HTTPS in production
3. **Token Expiration:** Implement token refresh mechanism for long-lived sessions
4. **CSRF Protection:** Enable CSRF protection if using session-based auth
5. **Input Validation:** Always validate user input on both frontend and backend

## Future Enhancements

- [ ] Add "Remember Me" functionality
- [ ] Implement password reset flow
- [ ] Add email verification
- [ ] Implement token refresh mechanism
- [ ] Add OAuth/Social login options
- [ ] Add profile management page
- [ ] Implement better error messages
- [ ] Add loading skeletons for better UX
