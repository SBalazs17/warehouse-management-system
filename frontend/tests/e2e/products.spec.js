import { test, expect } from '@playwright/test'

test('admin can create a product', async ({ page }) => {

  await page.goto('/')

  await page.getByLabel('Email').fill('admin@example.com')
  await page.getByLabel('Password').fill('password')

  await page.getByRole('button', {
    name: /login/i
  }).click()

  await page.goto('/products')

  await page.getByRole('link', {
    name: /create product/i
  }).click()

  await page.getByLabel('Name').fill('E2E Product')
  await page.getByLabel('SKU').fill('E2E-001')
  await page.getByLabel('EAN').fill('1234567890123')

  await page.getByRole('button', {
    name: /save|create/i
  }).click()

  await expect(
    page.getByText('E2E Product')
  ).toBeVisible()
})