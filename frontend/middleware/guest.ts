/**
 * Guest Middleware
 * สำหรับหน้าที่เฉพาะ guest เท่านั้น (login, register)
 * ถ้า login แล้วจะ redirect ไปหน้า /dashboard
 */
export default defineNuxtRouteMiddleware((to, from) => {
  const { isAuthenticated, initAuth } = useAuth()

  // Initialize auth state from localStorage
  initAuth()

  // If already authenticated, redirect to dashboard
  if (isAuthenticated.value) {
    return navigateTo('/dashboard')
  }
})
