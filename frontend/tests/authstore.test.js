import { describe, it, expect, beforeEach, vi } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { api } from '@utils/http.mjs'

vi.mock('@utils/http.mjs', () => ({
  api: {
    get: vi.fn(),
    post: vi.fn(),
    defaults: { headers: { common: {} } }
  }
}))

describe('AuthStore', () => {
  beforeEach(() => {
    localStorage.clear()
    sessionStorage.clear()
    delete api.defaults.headers.common['Authorization']
    setActivePinia(createPinia())
    vi.clearAllMocks()
  })

  it('starts without a user', () => {
    const authStore = useAuthStore()

    expect(authStore.user).toBeNull()
    expect(authStore.isLoggedIn).toBe(false)
  })

  it('remembers the token in localStorage when remember is true', () => {
    const authStore = useAuthStore()

    authStore.setToken('abc123', true)

    expect(localStorage.getItem('token')).toBe('abc123')
    expect(sessionStorage.getItem('token')).toBeNull()
    expect(authStore.isLoggedIn).toBe(true)
  })

  it('keeps the token in sessionStorage when remember is false', () => {
    const authStore = useAuthStore()

    authStore.setToken('abc123', false)

    expect(sessionStorage.getItem('token')).toBe('abc123')
    expect(localStorage.getItem('token')).toBeNull()
  })

  it('does not keep the token in both places', () => {
    const authStore = useAuthStore()

    authStore.setToken('first', true)
    authStore.setToken('second', false)

    expect(localStorage.getItem('token')).toBeNull()
    expect(sessionStorage.getItem('token')).toBe('second')
  })

  it('sets the authorization header', () => {
    const authStore = useAuthStore()

    authStore.setToken('abc123', true)

    expect(api.defaults.headers.common['Authorization']).toBe('Bearer abc123')
  })

  it('clears everything on clearToken', () => {
    const authStore = useAuthStore()

    authStore.setToken('abc123', true)
    authStore.user = { id: 1, name: 'Admin' }

    authStore.clearToken()

    expect(authStore.token).toBeNull()
    expect(authStore.user).toBeNull()
    expect(authStore.isLoggedIn).toBe(false)
    expect(localStorage.getItem('token')).toBeNull()
    expect(sessionStorage.getItem('token')).toBeNull()
    expect(api.defaults.headers.common['Authorization']).toBeUndefined()
  })

  it('stores the token and the user after a successful login', async () => {
    api.post.mockResolvedValue({
      data: {
        token: 'login-token',
        user: { id: 5, name: 'Worker User', role: 'worker' }
      }
    })

    const authStore = useAuthStore()

    await authStore.login('worker@example.com', 'password123', true)

    expect(api.post).toHaveBeenCalledWith('login', {
      email: 'worker@example.com',
      password: 'password123'
    })
    expect(authStore.user.role).toBe('worker')
    expect(localStorage.getItem('token')).toBe('login-token')
  })

  it('leaves the store empty when the login fails', async () => {
    api.post.mockRejectedValue({ response: { status: 422 } })

    const authStore = useAuthStore()

    await expect(authStore.login('worker@example.com', 'wrong')).rejects.toBeTruthy()

    expect(authStore.user).toBeNull()
    expect(authStore.isLoggedIn).toBe(false)
    expect(localStorage.getItem('token')).toBeNull()
  })

  it('fetchUser puts the user into the store', async () => {
    api.get.mockResolvedValue({
      data: { data: { id: 3, name: 'Manager User', role: 'manager' } }
    })

    const authStore = useAuthStore()

    await authStore.fetchUser()

    expect(api.get).toHaveBeenCalledWith('me')
    expect(authStore.user.role).toBe('manager')
  })

  it('logout clears the token even when the request fails', async () => {
    api.post.mockRejectedValue(new Error('network'))

    const authStore = useAuthStore()
    authStore.setToken('abc123', true)
    authStore.user = { id: 1, name: 'Admin' }

    await expect(authStore.logout()).rejects.toBeTruthy()

    expect(authStore.token).toBeNull()
    expect(authStore.user).toBeNull()
    expect(localStorage.getItem('token')).toBeNull()
  })
})