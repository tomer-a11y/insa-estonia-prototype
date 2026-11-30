import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';

const languages = ['et', 'en', 'ru'];
const widths = [375, 1440];
const routes = {
  home: {
    et: '/et',
    en: '/en',
    ru: '/ru',
  },
  'Service list, unfiltered': {
    et: '/et/teenused',
    en: '/en/services',
    ru: '/ru/uslugi',
  },
  'Service list, filtered': {
    et: '/et/teenused?life_situation=learning&level=a2&format=evening&city=tartu',
    en: '/en/services?life_situation=learning&level=a2&format=evening&city=tartu',
    ru: '/ru/uslugi?life_situation=learning&level=a2&format=evening&city=tartu',
  },
  'Service list, empty': {
    et: '/et/teenused?level=c1',
    en: '/en/services?level=c1',
    ru: '/ru/uslugi?level=c1',
  },
  'Service page': {
    et: '/et/teenused/eesti-keele-kursus-a2-ohtune-tartu',
    en: '/en/services/estonian-course-a2-evening-tartu',
    ru: '/ru/uslugi/kurs-estonskogo-yazyka-a2-vecherniy-tartu',
  },
  'Counselling point': {
    et: '/et/noustamine/keelenoustamine-tartus',
    en: '/en/counselling/language-counselling-tartu',
    ru: '/ru/konsultatsii/yazykovaya-konsultaciya-v-tartu',
  },
  Event: {
    et: '/et/sundmused/eesti-keele-vestlusklubi-tartus',
    en: '/en/events/estonian-conversation-club-tartu',
    ru: '/ru/sobytiya/razgovornyy-klub-estonskogo-yazyka-v-tartu',
  },
  About: {
    et: '/et/meist',
    en: '/en/about',
    ru: '/ru/o-nas',
  },
  'Accessibility statement': {
    et: '/et/ligipaasetavus',
    en: '/en/accessibility',
    ru: '/ru/dostupnost',
  },
  'Privacy notice': {
    et: '/et/isikuandmed',
    en: '/en/privacy',
    ru: '/ru/personalnye-dannye',
  },
};

for (const [pageName, localizedRoutes] of Object.entries(routes)) {
  for (const language of languages) {
    for (const width of widths) {
      test(`${pageName} / ${language} / ${width}px passes axe`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        const response = await page.goto(localizedRoutes[language]);

        expect(response?.status()).toBe(200);
        await expect(page.locator('html')).toHaveAttribute('lang', language);
        await expect(page.locator('main h1')).toHaveCount(1);

        const results = await new AxeBuilder({ page })
          .withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'])
          .analyze();

        expect(results.violations).toEqual([]);
      });
    }
  }
}
