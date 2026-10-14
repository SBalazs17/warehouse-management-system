import { test, expect } from '@playwright/test'

test.describe('Partners Module E2E Flow', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login')
        await page.fill('input[name="email"]', 'admin@admin.com')
        await page.fill('input[name="password"]', 'secret123')
        await page.click('button[type="submit"]')
        await page.waitForURL('/dashboard')
    })

    test('felhasználó képes keresni a partnerek között', async ({ page }) => {
        await page.goto('/partners')

        // Keresőmező megvárása és kitöltése
        const searchInput = page.locator('input[placeholder="Search partners..."]')
        await expect(searchInput).toBeVisible()
        await searchInput.fill('Alfa Kft')

        // Ellenőrizzük, hogy a táblázat szűrődött és a megfelelő elem maradt ott
        const tableRow = page.locator('table tbody tr').first()
        await expect(tableRow).toContainText('Alfa Kft')
        await expect(page.locator('table tbody tr')).hasCount(1)
    })
})