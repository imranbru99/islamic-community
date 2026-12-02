# Nightcircle

Nightcircle names a halaqa, the book being read after Isha, the host, and the date of the next sitting.

![List in Nightcircle](docs/screenshots/list.svg)

![Form in Nightcircle](docs/screenshots/form.svg)

![Pocket view of Nightcircle](docs/screenshots/pocket.svg)

Nightcircle is a Islam desk for **Islamic Community**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Halaqa** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Nightcircle, that week is not a banner. You open **Halaqa** and write **Circle** while the date is still true. Nightcircle names a halaqa, the book being read after Isha, the host, and the date of the next sitting.

## Screens

The three pictures are this product. The list shows saved halaqa rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Circle | `circle_name` | string | written by the steward |
| Book | `book_name` | string | written by the steward |
| Host | `host_name` | string | written by the steward |
| Next sitting | `next_on` | date | written by the steward |
| After Isha | `after_isha` | bool | written by the steward |
| Seats | `seats` | int | written by the steward |
| Topic | `topic` | text | written by the steward |

**Circle.** On the Halaqa form this is the string a steward fills for Nightcircle. A saved example from the seeder looks like: Circle 1.

**Book.** On the Halaqa form this is the string a steward fills for Nightcircle. A saved example from the seeder looks like: Book 1.

**Host.** On the Halaqa form this is the string a steward fills for Nightcircle. A saved example from the seeder looks like: Host 1.

**Next sitting.** On the Halaqa form this is the date a steward fills for Nightcircle. A saved example from the seeder looks like: 2026-12-02.

**After Isha.** On the Halaqa form this is the bool a steward fills for Nightcircle. A saved example from the seeder looks like: yes.

**Seats.** On the Halaqa form this is the int a steward fills for Nightcircle. A saved example from the seeder looks like: 3.

**Topic.** On the Halaqa form this is the text a steward fills for Nightcircle. A saved example from the seeder looks like: Notes for topic on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Circle | Book | Host | Next sitting | After Isha | Seats | Topic |
| --- | --- | --- | --- | --- | --- | --- |
| Circle 1 | Book 1 | Host 1 | 2026-12-02 | yes | 3 | Notes for topic on record 1. |
| Circle 2 | Book 2 | Host 2 | 2026-12-03 | no | 7 | Notes for topic on record 2. |
| Circle 3 | Book 3 | Host 3 | 2026-12-04 | yes | 11 | Notes for topic on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Halaqa can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts halaqa rows and households.
3. Open **Halaqa**. Edit a seeded row or create one.
4. Fill Circle, Book, Host, Next sitting, After Isha, Seats, Topic.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Nightcircle does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `halaqa_nights` when a household asks for its own copy.
- Remind stewards the day before a dated **Book** falls due.
- Let two people edit the same Nightcircle row without overwriting each other’s last note.
- Keep a weekly digest that lists open halaqa rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

