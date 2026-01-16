/**
 * Auth Middleware
 * ตรวจสอบว่า user login แล้วหรือยัง
 * ถ้ายังไม่ login จะ redirect ไปหน้า /login
 */
export default defineNuxtRouteMiddleware((to, from) => {
  const { isAuthenticated, initAuth } = useAuth()

  // Initialize auth state from localStorage
  initAuth()

  // If not authenticated, redirect to login
  if (!isAuthenticated.value) {
    return navigateTo('/login')
  }
})
