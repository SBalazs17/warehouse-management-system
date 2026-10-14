export function authGuard(to, from, next) {
    const token = localStorage.getItem('token') || sessionStorage.getItem('token')
    const isLoggedIn = token !== null

    if (!isLoggedIn && to.path !== '/') {
      return next('/')
    }

    if (isLoggedIn && to.path === '/') {
      return next('/dashboard')
    }

    next()
}