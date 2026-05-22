import { test, expect } from '@playwright/test';

test.describe('Authentication', () => {
    test('login page loads', async ({ page }) => {
        await page.goto('/login');
        await expect(page.locator('h1')).toContainText('Inloggen');
    });

    test('register page loads', async ({ page }) => {
        await page.goto('/register');
        await expect(page.locator('h1')).toContainText('Registreren');
    });

    test('login with test credentials works', async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await expect(page).toHaveURL(/\/listings/);
    });

    test('shows error on invalid login', async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'wrong@example.com');
        await page.fill('input[name="password"]', 'wrongpass');
        await page.click('button[type="submit"]');
        await expect(page.locator('text= Ongeldige')).toBeVisible();
    });
});
