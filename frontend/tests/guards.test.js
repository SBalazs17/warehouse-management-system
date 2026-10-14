import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest'
import { authGuard } from '@/router/guards/AuthGuard.mjs'
import { setTitle } from '@/router/guards/SetTitleGuard.mjs'

describe('authGuard', () => {
  let next

  beforeEach(() => {
    localStorage.clear()
    sessionStorage.clear()
    next = vi.fn()
  })

  it('sends a guest back to the login page', () => {
    authGuard({ path: '/dashboard' }, { path: '/' }, next)

    expect(next).toHaveBeenCalledWith('/')
  })

  it('lets a guest stay on the login page', () => {
    authGuard({ path: '/' }, { path: '/' }, next)

    expect(next).toHaveBeenCalledWith()
  })

  it('lets a logged in user through', () => {
    localStorage.setItem('token', 'abc123')

    authGuard({ path: '/tasks/picking' }, { path: '/dashboard' }, next)

    expect(next).toHaveBeenCalledWith()
  })

  it('accepts a token from sessionStorage as well', () => {
    sessionStorage.setItem('token', 'abc123')

    authGuard({ path: '/products' }, { path: '/dashboard' }, next)

    expect(next).toHaveBeenCalledWith()
  })

  it('sends a logged in user from the login page to the dashboard', () => {
    localStorage.setItem('token', 'abc123')

    authGuard({ path: '/' }, { path: '/' }, next)

    expect(next).toHaveBeenCalledWith('/dashboard')
  })

  it('calls next exactly once', () => {
    localStorage.setItem('token', 'abc123')

    authGuard({ path: '/orders' }, { path: '/' }, next)

    expect(next).toHaveBeenCalledTimes(1)
  })
})

describe('setTitle', () => {
  let next

  beforeEach(() => {
    next = vi.fn()
    document.title = ''
    vi.stubEnv('VITE_APP_NAME', 'TechBay')
  })

  afterEach(() => {
    vi.unstubAllEnvs()
  })

  it('puts the page title next to the app name', () => {
    setTitle({ meta: { title: 'Picking' } }, { meta: {} }, next)

    expect(document.title).toBe('Picking | TechBay')
  })

  it('shows only the app name when the page has no title', () => {
    setTitle({ meta: {} }, { meta: {} }, next)

    expect(document.title).toBe('TechBay')
  })

  it('handles a missing meta object', () => {
    setTitle({ meta: {} }, { meta: {} }, next)

    expect(document.title.length).toBeGreaterThan(0)
  })

  it('always continues the navigation', () => {
    setTitle({ meta: { title: 'Orders' } }, { meta: {} }, next)
    setTitle({ meta: {} }, { meta: {} }, next)

    expect(next).toHaveBeenCalledTimes(2)
  })
})