# Ummahevent

Ummahevent schedules a halaqa, a janazah, or an iftar, the masjid that will host it, and the crowd you expect.

![List in Ummahevent](docs/screenshots/list.svg)

![Form in Ummahevent](docs/screenshots/form.svg)

![Pocket view of Ummahevent](docs/screenshots/pocket.svg)

Ummahevent is a Islam desk for **Islamic Event Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Events** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Ummahevent, that week is not a banner. You open **Events** and write **Event** while the date is still true. Ummahevent schedules a halaqa, a janazah, or an iftar, the masjid that will host it, and the crowd you expect.

## How it looks

The three pictures are this product. The list shows saved events rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Event | `event_name` | string | written by the steward |
| Kind | `kind` | select | halaqa, janazah, iftar, class, nikah |
| When | `meets_on` | datetime | written by the steward |
| Masjid | `masjid_name` | string | written by the steward |
| Expected | `expected` | int | written by the steward |
| Confirmed | `confirmed` | bool | written by the steward |
| Plan | `plan` | text | written by the steward |

**Event.** On the Events form this is the string a steward fills for Ummahevent. A saved example from the seeder looks like: Event 1.

**Kind.** On the Events form this is the select a steward fills for Ummahevent. A saved example from the seeder looks like: halaqa.

**When.** On the Events form this is the datetime a steward fills for Ummahevent. A saved example from the seeder looks like: 2026-12-02 07:30.

**Masjid.** On the Events form this is the string a steward fills for Ummahevent. A saved example from the seeder looks like: Masjid 1.

**Expected.** On the Events form this is the int a steward fills for Ummahevent. A saved example from the seeder looks like: 3.

**Confirmed.** On the Events form this is the bool a steward fills for Ummahevent. A saved example from the seeder looks like: yes.

**Plan.** On the Events form this is the text a steward fills for Ummahevent. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Event | Kind | When | Masjid | Expected | Confirmed | Plan |
| --- | --- | --- | --- | --- | --- | --- |
| Event 1 | halaqa | 2026-12-02 07:30 | Masjid 1 | 3 | yes | Notes for plan on record 1. |
| Event 2 | janazah | 2026-12-03 08:30 | Masjid 2 | 7 | no | Notes for plan on record 2. |
| Event 3 | iftar | 2026-12-04 09:30 | Masjid 3 | 11 | yes | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Events can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts events rows and households.
3. Open **Events**. Edit a seeded row or create one.
4. Fill Event, Kind, When, Masjid, Expected, Confirmed, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Ummahevent does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `ummah_events` when a household asks for its own copy.
- Remind stewards the day before a dated **Kind** falls due.
- Let two people edit the same Ummahevent row without overwriting each other’s last note.
- Keep a weekly digest that lists open events rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

