/**
 * useApi Composable
 * จัดการการเรียก API พร้อม Token Authentication
 */

interface ApiOptions {
  method?: 'GET' | 'POST' | 'PUT' | 'PATCH' | 'DELETE'
  body?: any
  headers?: Record<string, string>
}

export const useApi = () => {
  const config = useRuntimeConfig()
  const { token } = useAuth()

  /**
   * Make API request with authentication
   */
  const apiFetch = async <T>(endpoint: string, options: ApiOptions = {}): Promise<T> => {
    const headers: Record<string, string> = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      ...options.headers,
    }

    // Add Bearer token if available
    if (token.value) {
      headers['Authorization'] = `Bearer ${token.value}`
    }

    return await $fetch<T>(`${config.public.apiBase}${endpoint}`, {
      method: options.method || 'GET',
      body: options.body,
      headers,
    })
  }

  /**
   * GET request
   */
  const get = <T>(endpoint: string) => {
    return apiFetch<T>(endpoint, { method: 'GET' })
  }

  /**
   * POST request
   */
  const post = <T>(endpoint: string, data?: any) => {
    return apiFetch<T>(endpoint, { method: 'POST', body: data })
  }

  /**
   * PUT request
   */
  const put = <T>(endpoint: string, data?: any) => {
    return apiFetch<T>(endpoint, { method: 'PUT', body: data })
  }

  /**
   * PATCH request
   */
  const patch = <T>(endpoint: string, data?: any) => {
    return apiFetch<T>(endpoint, { method: 'PATCH', body: data })
  }

  /**
   * DELETE request
   */
  const del = <T>(endpoint: string) => {
    return apiFetch<T>(endpoint, { method: 'DELETE' })
  }

  return {
    apiFetch,
    get,
    post,
    put,
    patch,
    del,
  }
}
