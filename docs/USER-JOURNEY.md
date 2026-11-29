# User journey: "I am learning Estonian"

Annex 7 asks how a user reaches what they need (item 3.11 and section 4). This page follows one person through the site, step by step. Each step gives:
- the user's need
- the decision point
- the element on the screen that answers it
- the exact URL on the public test environment, **https://insa.fatfish.dev**
- a screenshot at 375 px, the width of a phone

**Where the screenshots come from:** a fresh local install of commit `8004950`, the commit deployed on https://insa.fatfish.dev, with the same code and sample content. They were taken by `tests/playwright/scripts/journey-screenshots.mjs` on 29 November 2026.
- The public site is behind Cloudflare's bot protection, which turns automated browsers away, so the script couldn't take them there (DECISIONS.md, D16.4).
- The script also opened every path on this page on that install and checked that each shows the documented page.
- People visiting in an ordinary browser aren't affected.

**Persona:** Olga, 34, lives in Tartu, speaks Russian, knows Estonian at A2 level, and searches on her phone.

**Goal:** find an evening Estonian course near home and know how to register.

**Target:** three clicks from the home page to the registration link, all keyboard-operable.

Step 1 is shown in all three languages. Steps 2–4 are in Russian, Olga's language.

## 1. Home: "What is my situation?"

| Eesti | Русский | English |
| --- | --- | --- |
| ![Home page in Estonian at 375 px](screenshots/journey/1-home-et-375.png) | ![Home page in Russian at 375 px](screenshots/journey/1-home-ru-375.png) | ![Home page in English at 375 px](screenshots/journey/1-home-en-375.png) |

- **URL:** https://insa.fatfish.dev/ru (also https://insa.fatfish.dev/et and https://insa.fatfish.dev/en)
- **Need:** understand what the site is for and where to start.
- **Decision point:** which life situation is hers.
- **Answer:**
  - The hero's heading states the site's purpose in one sentence: "Поддержка для жизни в Эстонии, изучения эстонского языка и возвращения домой".
  - Below it are five life-situation cards, each with an icon, a title and one sentence.
  - Olga picks **"Я учу эстонский язык"** (click 1).

## 2. Service list: "Which course fits me?"

![Service list narrowed to A2, evening, Tartu, at 375 px](screenshots/journey/2-list-ru-375.png)

- **URL after click 1:** https://insa.fatfish.dev/ru/uslugi?life_situation=learning
- **URL after narrowing:** https://insa.fatfish.dev/ru/uslugi?life_situation=learning&level=a2&format=evening&city=tartu
- **Need:** see the Estonian courses and narrow them down to her level, her time and her town.
- **Decision point:** which course to open.
- **Answer:** the list opens already filtered by her life situation.
  - **Filters:** four labelled filters (life situation, language level, format, city) in one group, and a "Показать услуги" button. The list doesn't change while she is still choosing an option.
  - **Result count:** "Найдена 1 услуга", announced to screen readers.
  - **Card:** the service card shows the summary, the cost and the tags.
- **Without filtering:** the A2 course is also on the unfiltered list, so three clicks are enough even without the filters. The filters are for narrowing a longer list.
- Olga opens **"Курс эстонского языка A2, вечерний, Тарту"** (click 2).

## 3. Service: "Is this for me, what do I get, what does it cost?"

![Service page in Russian at 375 px](screenshots/journey/3-service-ru-375.png)

- **URL:** https://insa.fatfish.dev/ru/uslugi/kurs-estonskogo-yazyka-a2-vecherniy-tartu
- **Need:** decide whether to register.
- **Decision point:** register, or ask a counsellor first.
- **Answer:**
  - **Orientation:** a back link to her life situation (the short breadcrumb on phones), the title and a two-sentence summary.
  - **The four fixed sections**, in the same order on every service:
    1. **Для кого это?** (Who is it for?)
    2. **Что вы получите?** (What do you get?)
    3. **Стоимость** (Cost)
    4. **Что делать дальше?** (What to do now?)
  - **More information:** "Подробнее" (More details) is a closed accordion between the cost and the next step.

## 4. Next step: "How do I register, and whom can I ask?"

![Next step and counselling contact at 375 px](screenshots/journey/4-next-step-ru-375.png)

- **URL:** the same page, https://insa.fatfish.dev/ru/uslugi/kurs-estonskogo-yazyka-a2-vecherniy-tartu
- **Need:** register, or get help.
- **Decision point:** register now, or call the counselling point.
- **Answer:**
  - **Registration:** the page's one primary button, **"Зарегистрироваться на курс"** (click 3).
    - It leads to the course provider's registration page. In the sample content that is https://example.com/a2-tartu.
    - It is marked as external with an icon and the hidden text "открывает внешний сайт", so screen readers announce it.
  - **Counselling:** below it, the Tartu language counselling point, with phone, email, a booking link, opening hours and the languages counselling is offered in. Its own page is https://insa.fatfish.dev/ru/konsultatsii/yazykovaya-konsultaciya-v-tartu.

## How the journey is checked

The browser test **`tests/playwright/tests/journey.spec.ts`** runs on every test run. It covers:
- **The full journey**, from the home page to the registration page, in Estonian, Russian and English at 375, 834 and 1440 px. That includes:
  - narrowing the list
  - checking the four sections and the counselling contact
  - axe at each step at 375 px
  - following the registration link
- **The three clicks** from the home page to the registration link, without the filters.
- **The journey by keyboard only**, in Russian at 1440 px, with visible focus at each step.
- **`JourneyTest`** (spec section 6) in all three languages.
- **The newcomer's and the returnee's journeys** below.

The test runs against a fresh local install of the same code and content (DECISIONS.md, D14.1). Cloudflare's bot protection turns automated browsers away from the public test environment, so neither the test nor the screenshot script can run there (D16.4).

## Two more journeys, through the same structure

Each starts at a life-situation card on the home page, narrows to one service, and ends at a clear next step. Each is tested in `journey.spec.ts`.

### Samir, newcomer: "I have arrived in Estonia"

**Persona:** Samir, 29, moved to Tallinn six months ago for work. He has a residence permit, reads English, and wants to know how things work in Estonia.

| Step | Need | Decision point | Answer on the screen | URL |
| --- | --- | --- | --- | --- |
| 1. Home | Where do I start? | Which situation is mine | Card **"I have arrived in Estonia"** | https://insa.fatfish.dev/en |
| 2. Service list | What can help me settle in? | Which service to open | The list filtered to his life situation; card **"Welcome programme for newcomers"** | https://insa.fatfish.dev/en/services?life_situation=arrived |
| 3. Service | Am I eligible, what do I get, what does it cost? | Join or not | The four fixed sections: for people who settled in the last five years with a residence permit; an overview of the state, rights and duties; free | https://insa.fatfish.dev/en/services/welcome-programme-newcomers |
| 4. Next step | How do I sign up? | Register now | Primary button **"Register for the programme"** (external; sample address https://example.com/kohanemine), with the counselling line below it | https://insa.fatfish.dev/en/services/welcome-programme-newcomers |

### Kaia, returnee: "I am returning to Estonia"

**Persona:** Kaia, 38, Estonian, has lived in Ireland for twelve years with her family and plans to move back next summer. She reads Estonian.

| Step | Need | Decision point | Answer on the screen | URL |
| --- | --- | --- | --- | --- |
| 1. Home | Where do I start? | Which situation is hers | Card **"Tulen Eestisse tagasi"** | https://insa.fatfish.dev/et |
| 2. Service list | Who can help me plan the move? | Which service to open | The list filtered to her life situation; card **"Nõustamine Eestisse naasjatele"** | https://insa.fatfish.dev/et/teenused?life_situation=returning |
| 3. Service | Is this for me, what do I get, what does it cost? | Contact a counsellor or not | The four fixed sections: for Estonians abroad and their families who plan to return; personal advice and a checklist; free; online or by phone | https://insa.fatfish.dev/et/teenused/noustamine-eestisse-naasjatele |
| 4. Next step | How do I reach a counsellor? | Contact now | Primary button **"Võta ühendust nõustajaga"**, leading to the counselling line's page with phone, email, booking link and opening hours | https://insa.fatfish.dev/et/noustamine/noustamise-infoliin |

The difference matters: Olga and Samir end at a registration form outside the site, while Kaia ends at a person. The next-step component carries both kinds of action, and editors choose per service.
