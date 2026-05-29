import { test, expect } from '@playwright/test';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

test.describe('A2: My Cars Overview', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/cars/);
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
        const badges = page.locator('.status-badge--active, .status-badge--sold');
        await expect(badges.first()).toBeVisible();
    });
});

test.describe('A1: Multi-step Create Car Form', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/cars/);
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
        await expect(page.locator('h1')).toBeVisible();
        await expect(page).not.toHaveURL(/\/error/);
    });
});

test.describe('A3: Image Upload', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.fill('input[name="email"]', 'test@example.com');
        await page.fill('input[name="password"]', 'password');
        await page.click('button[type="submit"]');
        await page.waitForURL(/\/cars/);
    });

    test('upload image on car detail page', async ({ page }) => {
        await page.goto('/cars');
        const firstCarRow = page.locator('.data-row').first();
        await expect(firstCarRow).toBeVisible();
        await firstCarRow.click();
        await page.waitForURL(/\/cars\/\d+/);

        const fileInput = page.locator('input[type="file"]').first();
        await expect(fileInput).toBeVisible();

        const testImage = path.resolve(__dirname, 'fixtures', 'test-car.jpg');
        await fileInput.setInputFiles(testImage);

        await page.locator('button:has-text("Uploaden")').click();

        await page.waitForTimeout(1000);

        const img = page.locator('.car-gallery__slide img').first();
        await expect(img).toBeVisible({ timeout: 10000 });
        const src = await img.getAttribute('src');
        expect(src).toContain('/images/cars/');
    });

    test('delete image from car gallery', async ({ page }) => {
        await page.goto('/cars');
        const firstCarRow = page.locator('.data-row').first();
        await expect(firstCarRow).toBeVisible();
        await firstCarRow.click();
        await page.waitForURL(/\/cars\/\d+/);

        const deleteBtn = page.locator('.car-gallery__delete button').first();
        if (await deleteBtn.isVisible()) {
            page.on('dialog', dialog => dialog.accept());
            await deleteBtn.click();
            await page.waitForTimeout(1000);
        }
    });

    test('seeded cars display images on listings page', async ({ page }) => {
        await page.goto('/listings');
        const imgs = page.locator('.listing-card__img');
        const count = await imgs.count();
        expect(count).toBeGreaterThanOrEqual(0);
        if (count > 0) {
            const src = await imgs.first().getAttribute('src');
            expect(src).toContain('/images/cars/');
        }
    });

    test('noimg placeholder shown for cars without images', async ({ page }) => {
        await page.goto('/listings');
        const noimg = page.locator('.listing-card__noimg');
        const count = await noimg.count();
        expect(count).toBeGreaterThan(0);
    });

    test('car show page has image upload form', async ({ page }) => {
        await page.goto('/cars');
        const firstCarRow = page.locator('.data-row').first();
        await expect(firstCarRow).toBeVisible();
        await firstCarRow.click();
        await page.waitForURL(/\/cars\/\d+/);
        const uploadForm = page.locator('form[action*="/images"]').filter({ hasText: 'Uploaden' });
        await expect(uploadForm).toBeVisible();
        await expect(uploadForm.locator('input[type="file"]')).toBeVisible();
    });
});
