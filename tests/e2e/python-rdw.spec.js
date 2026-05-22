import { test, expect } from '@playwright/test';

test.describe('B1: Python RDW Microservice', () => {
    test('Python RDW service health endpoint works', async ({ request }) => {
        const resp = await request.get('http://127.0.0.1:8001/health');
        expect(resp.ok()).toBeTruthy();
        const body = await resp.json();
        expect(body.status).toBe('ok');
        expect(body.service).toBe('rdw-vehicle-lookup');
    });

    test('Python RDW returns 404 for invalid plate', async ({ request }) => {
        const resp = await request.get('http://127.0.0.1:8001/lookup/XX99XXX');
        expect(resp.status()).toBe(404);
    });
});
