import { test, expect } from '@playwright/test';

test.describe('B4: Tag Statistics', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/listings/);
    });

    test('admin tags page shows tag table', async ({ page }) => {
        await page.goto('/admin/tags');
        await expect(page.locator('h1')).toContainText('Tag statistieken');
        const table = page.locator('table');
        await expect(table).toBeVisible();
    });

    test('tags have usage counts', async ({ page }) => {
        await page.goto('/admin/tags');
        const rows = page.locator('table tbody tr');
        const count = await rows.count();
        expect(count).toBeGreaterThanOrEqual(1);
    });
});

test.describe('B5: Suspicious Sellers', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/listings/);
    });

    test('sellers page shows suspicious users', async ({ page }) => {
        await page.goto('/admin/sellers');
        await expect(page.locator('h1')).toContainText('Opvallende aanbieders');
        const riskBadges = page.locator('.badge-error, .badge-warning, .badge-ghost');
        const count = await riskBadges.count();
        expect(count).toBeGreaterThanOrEqual(1);
    });
});

test.describe('B6: Admin Dashboard', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/listings/);
    });

    test('dashboard loads with stats', async ({ page }) => {
        await page.goto('/admin/dashboard');
        await expect(page.locator('text=DASHBOARD')).toBeVisible();
        await expect(page.locator('#total-cars')).toBeVisible();
    });

    test('dashboard updates with live data', async ({ page }) => {
        await page.goto('/admin/dashboard');
        await page.waitForTimeout(1500);
        const totalText = await page.locator('#total-cars').textContent();
        const total = parseInt(totalText);
        expect(total).toBeGreaterThan(0);
    });
});
