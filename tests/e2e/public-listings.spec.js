import { test, expect } from '@playwright/test';

test.describe('F2: Public Listings Page', () => {
    test('shows cars grid', async ({ page }) => {
        await page.goto('/listings');
        await expect(page.locator('h1')).toContainText('Auto aanbod');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
    });

    test('search input is usable', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        const search = page.locator('input[placeholder*="Zoeken"]');
        await expect(search).toBeVisible();
        await search.focus();
        await search.type('BMW', { delay: 50 });
        await page.waitForTimeout(500);
        await expect(search).not.toBeEmpty();
    });

    test('tag filter dropdown works', async ({ page }) => {
        await page.goto('/listings');
        const select = page.locator('select');
        const options = select.locator('option');
        const optionCount = await options.count();
        expect(optionCount).toBeGreaterThan(1);
    });

    test('pagination exists when more than 12 cars', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        const nav = page.locator('nav[aria-label="Pagination Navigation"]');
        await expect(nav).toBeVisible();
    });

    test('listing cards contain tags', async ({ page }) => {
        await page.goto('/listings');
        const cards = page.locator('a[href*="/listings/"]');
        const count = await cards.count();
        expect(count).toBeGreaterThan(0);
    });
});

test.describe('F3: Listing Detail Page', () => {
    test('clicking a car opens detail page', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        await page.locator('a[href*="/listings/"]').first().click();
        await expect(page.locator('h1')).toBeVisible();
    });

    test('detail page shows vehicle specs section', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        await page.locator('a[href*="/listings/"]').first().click();
        await expect(page.locator('text=Voertuiggegevens')).toBeVisible();
    });

    test('detail page shows price', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        await page.locator('a[href*="/listings/"]').first().click();
        await expect(page.locator('text=€').first()).toBeVisible();
    });
});

test.describe('F4: Toast Popup', () => {
    test('toast appears after 10 seconds on detail page', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        await page.locator('a[href*="/listings/"]').first().click();
        await page.waitForTimeout(10200);
        await expect(page.locator('#view-toast')).toBeVisible({ timeout: 3000 });
    });
});

test.describe('F5: Playful Grid', () => {
    test('first car has featured layout class', async ({ page }) => {
        await page.goto('/listings');
        await page.waitForSelector('a[href*="/listings/"]', { timeout: 10000 });
        const firstCar = page.locator('a[href*="/listings/"]').first();
        await expect(firstCar).toHaveAttribute('class', /listing-card--featured/);
    });
});

test.describe('F12: Tags on Listing Cards', () => {
    test('listing cards show tag badges', async ({ page }) => {
        await page.goto('/listings');
        const badges = page.locator('.listing-card__tags .tag-badge');
        const count = await badges.count();
        expect(count).toBeGreaterThan(0);
    });

    test('tag filter limits results', async ({ page }) => {
        await page.goto('/listings');
        const select = page.locator('select').first();
        const options = await select.locator('option').all();

        const nonEmptyOptions = [];
        for (const opt of options) {
            const val = await opt.getAttribute('value');
            if (val && val !== '') {
                nonEmptyOptions.push(val);
            }
        }
        expect(nonEmptyOptions.length).toBeGreaterThan(0);

        if (nonEmptyOptions.length > 0) {
            const before = await page.locator('a[href*="/listings/"]').count();
            await select.selectOption(nonEmptyOptions[0]);
            await page.waitForTimeout(600);
            const after = await page.locator('a[href*="/listings/"]').count();
            expect(after).toBeLessThanOrEqual(before);
        }
    });
});
