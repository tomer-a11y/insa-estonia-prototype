# Lisa 7 – valmis tekstid lahenduskirjeldusele

## a) Automatiseeritud tulemuste kokkuvõte

Live saidil insa.fatfish.dev kontrolliti 2026. aasta novembril automaatse
axe-tööriistaga 10 lehestaatust 3 keeles ja 2 ekraanilaiusel, kokku 60
kontrolli. Kasutati axe reegikogumeid `wcag2a`, `wcag2aa`, `wcag21a`,
`wcag21aa` ja `wcag22aa`. Kõigis 60 kontrollis tuvastati 0 rikkumist ning 0
tulemust, mis vajab käsitsi ülevaatust.

| Tööriist | Kontrollitud | Vead | Vajab käsitsi ülevaatust |
| --- | --- | ---: | ---: |
| axe-core 4.14.1 | 60 lehekontrolli | 0 | 0 |
| Lighthouse | Lighthouse'i tulemusi ei saanud käivitada | — | — |

Töökeskkonnas ei olnud Lighthouse'i ja DDEV-i käivitamiseks vajalikke vahendeid,
seega Lighthouse'i mobiili- või töölauaskoorid ning auditite tulemusi ei ole
selles materjalis võltsitud ega oletatud.

## b) Käsitsi kontrolli mall

Käsitsi kontrollis [kontrollija nimi] kuupäeval [kuupäev] klaviatuuri-
navigatsiooni, nähtavat fookust, pealkirjade struktuuri, vormiväljade
sildistamist ja veateateid ning piltide alternatiivtekste eesti- ja
venekeelsetel lehtedel laiustel 375 px ja 1440 px. Tulemused: klaviatuurinavigatsioon
[OK/VIGA], nähtav fookus [OK/VIGA], pealkirjad [OK/VIGA], vormiväljad
[OK/VIGA], alternatiivtekstid [OK/VIGA]. Leitud probleemide kirjeldus:
[kirjeldus].

## c) Lõplikud testide arvud

Värske install ja kogu testikomplekt läbisid 30. novembril 2026
[GitHub Actionsi käivituses nr 10](https://github.com/tomer-a11y/insa-estonia-prototype/actions/runs/46361321904).
Serveris Dockerit ega DDEV-i ei käivitatud.

| Tööriist | Tulemus |
| --- | --- |
| PHPCS | 34 faili, 0 viga, 0 hoiatust |
| PHPStan, tase 6 | 0 viga |
| PHPUnit | 37 kokku, 37 läbitud, 0 ebaõnnestunud, 0 vahele jäetud |
| Playwright | 76 kokku, 76 läbitud, 0 ebaõnnestunud, 0 vahele jäetud |

## d) Tehisintellekti kasutuse osakaal

Tehisintellekti pakutav osakaal lahenduse käsitsi kirjutatud failide arvestuses on
95-97%. PENDING TOMER APPROVAL. Osakaal hõlmab koodi, seadistusi, teste,
näidissisu ja dokumentatsiooni. Inimesed on määranud arhitektuuri, infostruktuuri,
disaini, otsused ja teksti ülevaatuse.
