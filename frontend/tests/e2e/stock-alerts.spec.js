import { test, expect } from '@playwright/test'

test.describe('Stock alerts', () => {

  test.beforeEach(async ({ page }) => {
    await page.goto('/')

    await page.getByLabel('Email').fill('admin@example.com')
    await page.getByLabel('Password').fill('password')

    await page.getByRole('button', {
      name: /login/i
    }).click()

    await page.goto('/stock_alerts')
  })

  test('admin can see stock alerts', async ({ page }) => {
    await expect(
      page.getByRole('heading', { name: /stock alert/i })
    ).toBeVisible()
  })

  test('admin can create a stock alert', async ({ page }) => {
    await page.getByRole('link', {
      name: /create stock alert/i
    }).click()

    await page.getByLabel('Name').fill(
      'E2E Stock Alert'
    )

    await page.getByLabel('Message').fill(
      'Stock level is too low.'
    )

    await page.getByRole('button', {
      name: /save|create/i
    }).click()

    await expect(
      page.getByText('E2E Stock Alert')
    ).toBeVisible()
  })

  test('admin can edit a stock alert', async ({ page }) => {
    await page.getByRole('link', {
      name: /edit/i
    }).first().click()

    await page.getByLabel('Name').fill(
      'Updated E2E Stock Alert'
    )

    await page.getByRole('button', {
      name: /save|update/i
    }).click()

    await expect(
      page.getByText('Updated E2E Stock Alert')
    ).toBeVisible()
  })

  test('admin can delete a stock alert', async ({ page }) => {
    await page.getByRole('button', {
      name: /delete/i
    }).first().click()

    await page.getByRole('button', {
      name: /confirm|yes|delete/i
    }).click()

    await expect(
      page.getByText('Deleted successfully')
    ).toBeVisible()
  })

})