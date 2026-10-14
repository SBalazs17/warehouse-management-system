import { test, expect } from '@playwright/test'

test.describe('Categories', () => {

  test('admin can create a category', async ({ page }) => {

    await page.goto('/')

    await page.getByLabel('Email').fill('admin@example.com')
    await page.getByLabel('Password').fill('password')

    await page.getByRole('button', {
      name: /login/i
    }).click()

    await page.goto('/categories')

    await page.getByRole('link', {
      name: /create category/i
    }).click()

    await page.getByLabel('Name').fill('E2E Category')

    await page.getByRole('button', {
      name: /save|create/i
    }).click()

    await expect(
      page.getByText('E2E Category')
    ).toBeVisible()
  })

})