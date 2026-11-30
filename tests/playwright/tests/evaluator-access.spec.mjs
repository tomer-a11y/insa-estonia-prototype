import { expect, test } from '@playwright/test';

async function loginAsEvaluator(page) {
  const password = process.env.EVALUATOR_PASSWORD;
  if (!password) {
    throw new Error('EVALUATOR_PASSWORD must be provided by the fresh install');
  }

  await page.goto('/et/user/login');
  await page.locator('input[name="name"]').fill('hindaja');
  await page.locator('input[name="pass"]').fill(password);
  await page
    .locator('form#user-login-form button[type="submit"], form#user-login-form input[type="submit"]')
    .last()
    .click();
  await expect(page.locator('input[name="pass"]')).toHaveCount(0);
}

test('evaluator can use the section 5.3 capabilities and reports', async ({ page }) => {
  await loginAsEvaluator(page);

  const allowedPaths = [
    '/admin/content',
    '/node/add',
    '/admin/structure/taxonomy/manage/life_situation/overview',
    '/canvas',
    '/canvas/app/canvas_translate',
    '/admin/reports/insa',
    '/admin/reports/insa/content-model',
    '/admin/reports/insa/modules',
    '/admin/reports/insa/roles',
    '/admin/reports/insa/config',
    '/admin/reports/insa/config/system.site',
  ];

  for (const path of allowedPaths) {
    const response = await page.request.get(new URL(path, page.url()).toString());
    expect(response.status(), `${path} should be available to the evaluator`).toBe(200);
  }
});

test('evaluator cannot access restricted administration pages', async ({ page }) => {
  await loginAsEvaluator(page);

  const restrictedPaths = [
    '/admin/modules',
    '/admin/people',
    '/admin/people/permissions',
    '/admin/config/development/configuration',
  ];

  for (const path of restrictedPaths) {
    const response = await page.request.get(new URL(path, page.url()).toString());
    expect([403, 404], `${path} should be unavailable to the evaluator`).toContain(response.status());
  }
});
