import { expect, test } from '@playwright/test';

test('language switcher exposes the three native-language links', async ({ page }) => {
  await page.goto('/ru');

  for (const language of ['et', 'en', 'ru']) {
    const link = page.locator(`header a[hreflang="${language}"]`);
    await expect(link).toBeVisible();
    await expect(link).toHaveAttribute('lang', language);
    await expect(link).toHaveAttribute('href', new RegExp(`/${language}(?:$|/)`));
  }
});

test('public responses include the configured security headers', async ({ request }) => {
  const response = await request.get(new URL('/et', process.env.BASE_URL ?? 'http://localhost').toString());
  expect(response.status()).toBe(200);

  const headers = response.headers();
  expect(headers['x-content-type-options']).toBe('nosniff');
  expect(headers['x-frame-options']).toBe('SAMEORIGIN');
  expect(headers['referrer-policy']).toBe('strict-origin-when-cross-origin');
  expect(headers['permissions-policy']).toContain('camera=()');
  expect(headers['content-security-policy']).toContain("default-src 'self'");
  expect(headers['content-security-policy']).toMatch(/nonce-[A-Za-z0-9+/=]+/);
  expect(headers['strict-transport-security']).toBeUndefined();
});
