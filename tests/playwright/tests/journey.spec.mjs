import { expect, test } from '@playwright/test';
import path from 'node:path';

const journeys = {
  et: {
    homeCard: 'Õpin eesti keelt',
    list: '/et/teenused',
    course: 'eesti-keele-kursus-a2-ohtune-tartu',
    courseTitle: /Eesti keele kursus A2, õhtune, Tartu/i,
  },
  en: {
    homeCard: 'I am learning Estonian',
    list: '/en/services',
    course: 'estonian-course-a2-evening-tartu',
    courseTitle: /Estonian course A2, evening, Tartu/i,
  },
  ru: {
    homeCard: 'Я учу эстонский язык',
    list: '/ru/uslugi',
    course: 'kurs-estonskogo-yazyka-a2-vecherniy-tartu',
    courseTitle: /Курс эстонского языка A2, вечерний, Тарту/i,
  },
};

const viewports = [
  { width: 375, height: 812 },
  { width: 834, height: 1112 },
  { width: 1440, height: 900 },
];

async function saveJourneyScreenshot(page, language, width, step) {
  if (process.env.SCREENSHOTS !== '1') {
    return;
  }
  const filename = `journey-${language}-${width}-${step}.png`;
  await page.screenshot({
    path: path.resolve(process.cwd(), '../../docs/screenshots', filename),
    fullPage: true,
  });
}

for (const [language, journey] of Object.entries(journeys)) {
  for (const viewport of viewports) {
    test(`journey / ${language} / ${viewport.width}px`, async ({ page }) => {
      await page.setViewportSize(viewport);
      await page.route('https://example.com/a2-tartu', (route) => route.fulfill({
        status: 200,
        contentType: 'text/html',
        body: '<title>Registration test target</title>',
      }));
      await page.goto(`/${language}`);

      const learningCard = page
        .locator('#main-content')
        .getByRole('link', { name: journey.homeCard, exact: true });
      await expect(learningCard).toBeVisible();
      await saveJourneyScreenshot(page, language, viewport.width, '1-home');
      await learningCard.click();
      await expect(page).toHaveURL(new RegExp(`${journey.list.replaceAll('/', '\\/')}\\?life_situation=learning`));

      await page.locator('select[name="level"]').selectOption('a2');
      await page.locator('select[name="format"]').selectOption('evening');
      await page.locator('select[name="city"]').selectOption('tartu');
      await page.locator('form.views-exposed-form button[type="submit"], form.views-exposed-form input[type="submit"]').last().click();

      await expect(page).toHaveURL(/life_situation=learning.*level=a2.*format=evening.*city=tartu/);
      await expect(page.getByRole('status')).toBeVisible();
      await saveJourneyScreenshot(page, language, viewport.width, '2-list');

      const courseLink = page.getByRole('link', { name: journey.courseTitle });
      await expect(courseLink).toBeVisible();
      await courseLink.click();

      await expect(page).toHaveURL(new RegExp(`/${journey.course}$`));
      await expect(page.locator('main h1')).toBeVisible();
      await saveJourneyScreenshot(page, language, viewport.width, '3-service');
      const registrationLink = page.locator('a[href="https://example.com/a2-tartu"]');
      await expect(registrationLink).toBeVisible();
      await saveJourneyScreenshot(page, language, viewport.width, '4-next-step');
      await registrationLink.click();
      await expect(page).toHaveURL('https://example.com/a2-tartu');
    });
  }
}

test('Russian journey works by keyboard only with visible focus', async ({ page }) => {
  await page.setViewportSize({ width: 1440, height: 900 });
  await page.route('https://example.com/a2-tartu', (route) => route.fulfill({
    status: 200,
    contentType: 'text/html',
    body: '<title>Registration test target</title>',
  }));
  await page.goto('/ru');

  async function tabToHref(partialHref) {
    for (let index = 0; index < 80; index += 1) {
      await page.keyboard.press('Tab');
      const focused = page.locator(':focus');
      const href = await focused.getAttribute('href').catch(() => null);
      if (href?.includes(partialHref)) {
        const visibleFocus = await focused.evaluate((element) => {
          const candidates = [element, element.parentElement].filter(Boolean);
          return candidates.some((candidate) => {
            const style = getComputedStyle(candidate);
            return (style.outlineStyle !== 'none' && style.outlineWidth !== '0px')
              || style.boxShadow !== 'none';
          });
        });
        expect(visibleFocus).toBe(true);
        return;
      }
    }
    throw new Error(`Could not tab to a link containing ${partialHref}`);
  }

  await tabToHref('life_situation=learning');
  await page.keyboard.press('Enter');
  await expect(page).toHaveURL(/\/ru\/uslugi\?life_situation=learning/);

  await tabToHref('kurs-estonskogo-yazyka-a2-vecherniy-tartu');
  await page.keyboard.press('Enter');
  await expect(page).toHaveURL(/kurs-estonskogo-yazyka-a2-vecherniy-tartu$/);

  await tabToHref('https://example.com/a2-tartu');
  await expect(page.locator(':focus')).toHaveAttribute('href', 'https://example.com/a2-tartu');
  await page.keyboard.press('Enter');
  await expect(page).toHaveURL('https://example.com/a2-tartu');
});

test('newcomer journey reaches the registration action', async ({ page }) => {
  await page.route('https://example.com/kohanemine', (route) => route.fulfill({
    status: 200,
    contentType: 'text/html',
    body: '<title>Registration test target</title>',
  }));
  await page.goto('/en');

  await page
    .locator('#main-content')
    .getByRole('link', { name: 'I have arrived in Estonia', exact: true })
    .click();
  await expect(page).toHaveURL(/\/en\/services\?life_situation=arrived$/);
  await page
    .locator('#main-content')
    .getByRole('link', { name: 'Welcome programme for newcomers', exact: true })
    .click();
  await expect(page).toHaveURL(/\/en\/services\/welcome-programme-newcomers$/);
  const registrationLink = page.locator('a[href="https://example.com/kohanemine"]');
  await expect(page.getByRole('link', { name: /Register for the programme/ })).toHaveCount(1);
  await registrationLink.click();
  await expect(page).toHaveURL('https://example.com/kohanemine');
});

test('returnee journey reaches the counselling line', async ({ page }) => {
  await page.goto('/et');

  await page
    .locator('#main-content')
    .getByRole('link', { name: 'Tulen Eestisse tagasi', exact: true })
    .click();
  await expect(page).toHaveURL(/\/et\/teenused\?life_situation=returning$/);
  await page
    .locator('#main-content')
    .getByRole('link', { name: 'Nõustamine Eestisse naasjatele', exact: true })
    .click();
  await expect(page).toHaveURL(/\/et\/teenused\/noustamine-eestisse-naasjatele$/);
  await page.getByRole('link', { name: 'Võta ühendust nõustajaga', exact: true }).click();
  await expect(page).toHaveURL(/\/et\/noustamine\/noustamise-infoliin$/);
});
