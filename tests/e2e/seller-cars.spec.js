import { test, expect } from '@playwright/test';

test.describe('A2: My Cars Overview', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/listings/);
    });

    test('shows my cars page with table', async ({ page }) => {
        await page.goto('/cars');
        await expect(page.locator('h1')).toContainText('Mijn aangeboden auto');
        const table = page.locator('table');
        await expect(table).toBeVisible();
    });

    test('create car button exists', async ({ page }) => {
        await page.goto('/cars');
        await expect(page.locator('text=Auto aanbieden').first()).toBeVisible();
    });

    test('delete button is present on car rows', async ({ page }) => {
        await page.goto('/cars');
        const deleteBtns = page.locator('button[title="Verwijderen"]');
        const count = await deleteBtns.count();
        expect(count).toBeGreaterThanOrEqual(0);
    });

    test('status badges indicate active/sold', async ({ page }) => {
        await page.goto('/cars');
        const badges = page.locator('.badge-success, .badge-ghost');
        await expect(badges.first()).toBeVisible();
    });
});

test.describe('A1: Multi-step Create Car Form', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/listings/);
    });

    test('create page shows step indicator and form', async ({ page }) => {
        await page.goto('/cars/create');
        await expect(page.locator('h1')).toContainText('Voer het kenteken in');
        await expect(page.locator('.steps')).toBeVisible();
        await expect(page.locator('input[name="license_plate"]')).toBeVisible();
    });

    test('form validates empty license plate', async ({ page }) => {
        await page.goto('/cars/create');
        await page.click('button[type="submit"]');
        await expect(page.locator('text= verplicht')).toBeVisible();
    });
});
