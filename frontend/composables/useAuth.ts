/**
 * useAuth Composable
 * จัดการ Authentication (Login, Register, Logout)
 */

interface User {
  id: number
  name: string
  email: string
  email_verified_at?: string
  created_at?: string
  updated_at?: string
}

interface AuthResponse {
  message: string
  user: User
  token: string
}

// Global state (shared across components)
const user = ref<User | null>(null)
const token = ref<string | null>(null)
const isLoading = ref(false)

export const useAuth = () => {
  const config = useRuntimeConfig()
  const router = useRouter()

  // Computed
  const isAuthenticated = computed(() => !!token.value)

  /**
   * Initialize auth state from localStorage
   */
  const initAuth = () => {
    if (import.meta.client) {
      const savedToken = localStorage.getItem('auth_token')
      const savedUser = localStorage.getItem('auth_user')

      if (savedToken) {
        token.value = savedToken
      }

      if (savedUser) {
        try {
          user.value = JSON.parse(savedUser)
        } catch (e) {
          console.error('Error parsing saved user:', e)
        }
      }
    }
  }

  /**
   * Save auth data to localStorage
   */
  const setAuth = (userData: User, authToken: string) => {
    user.value = userData
    token.value = authToken

    if (import.meta.client) {
      localStorage.setItem('auth_token', authToken)
      localStorage.setItem('auth_user', JSON.stringify(userData))
    }
  }

  /**
   * Clear auth data
   */
  const clearAuth = () => {
    user.value = null
    token.value = null

    if (import.meta.client) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')
    }
  }

  /**
   * Login
   */
  const login = async (email: string, password: string): Promise<AuthResponse> => {
    isLoading.value = true

    try {
      const response = await $fetch<AuthResponse>(`${config.public.apiBase}/login`, {
        method: 'POST',
        body: { email, password },
      })

      setAuth(response.user, response.token)
      return response
    } finally {
      isLoading.value = false
    }
  }

  /**
   * Register
   */
  const register = async (
    name: string,
    email: string,
    password: string,
    password_confirmation: string
  ): Promise<AuthResponse> => {
    isLoading.value = true

    try {
      const response = await $fetch<AuthResponse>(`${config.public.apiBase}/register`, {
        method: 'POST',
        body: { name, email, password, password_confirmation },
      })

      setAuth(response.user, response.token)
      return response
    } finally {
      isLoading.value = false
    }
  }

  /**
   * Logout
   */
  const logout = async () => {
    isLoading.value = true

    try {
      if (token.value) {
        await $fetch(`${config.public.apiBase}/logout`, {
          method: 'POST',
          headers: {
            Authorization: `Bearer ${token.value}`,
          },
        })
      }
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      clearAuth()
      isLoading.value = false
      router.push('/login')
    }
  }

  /**
   * Fetch current user
   */
  const fetchUser = async (): Promise<User | null> => {
    if (!token.value) return null

    try {
      const response = await $fetch<User>(`${config.public.apiBase}/user`, {
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
      })

      user.value = response
      return response
    } catch (error) {
      console.error('Fetch user error:', error)
      clearAuth()
      return null
    }
  }

  return {
    // State
    user,
    token,
    isLoading,
    isAuthenticated,

    // Methods
    initAuth,
    login,
    register,
    logout,
    fetchUser,
  }
}
