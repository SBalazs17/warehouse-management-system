import { test, expect } from '@playwright/test'

test.describe('Inventories', () => {

  test.beforeEach(async ({ page }) => {
    await page.goto('/')

    await page.getByLabel('Email').fill('admin@example.com')
    await page.getByLabel('Password').fill('password')

    await page.getByRole('button', {
      name: /login/i
    }).click()

    await page.goto('/inventories')
  })

  test('admin can see inventories', async ({ page }) => {
    await expect(
      page.getByRole('heading', { name: /inventor/i })
    ).toBeVisible()
  })

  test('admin can create an inventory', async ({ page }) => {
    await page.getByRole('link', {
      name: /create inventory/i
    }).click()

    await page.getByLabel('Quantity').fill('10')

    await page.getByRole('button', {
      name: /save|create/i
    }).click()

    await expect(
      page.getByText('10')
    ).toBeVisible()
  })

  test('admin can edit an inventory', async ({ page }) => {
    await page.getByRole('link', {
      name: /edit/i
    }).first().click()

    await page.getByLabel('Quantity').fill('25')

    await page.getByRole('button', {
      name: /save|update/i
    }).click()

    await expect(
      page.getByText('25')
    ).toBeVisible()
  })

  test('admin can delete an inventory', async ({ page }) => {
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