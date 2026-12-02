# Salvationline

Salvationline places a biblical event in its era, names the book that tells it, and records the order you teach it in class.

![List in Salvationline](docs/screenshots/list.svg)

![Form in Salvationline](docs/screenshots/form.svg)

![Pocket view of Salvationline](docs/screenshots/pocket.svg)

Salvationline is a Christianity desk for **Bible Timeline**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Timeline** and **Households**.

## December 2026

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Salvationline, that week is not a banner. You open **Timeline** and write **Event** while the date is still true. Salvationline places a biblical event in its era, names the book that tells it, and records the order you teach it in class.

## How it looks

The three pictures are this product. The list shows saved timeline rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Event | `event_name` | string | written by the steward |
| Era | `era_name` | string | written by the steward |
| Book | `book_name` | string | written by the steward |
| Teaching order | `teach_order` | int | written by the steward |
| Canon note | `canon_note` | string | written by the steward |
| Core for class | `core` | bool | written by the steward |
| Summary | `summary` | text | written by the steward |

**Event.** On the Timeline form this is the string a steward fills for Salvationline. A saved example from the seeder looks like: Event 1.

**Era.** On the Timeline form this is the string a steward fills for Salvationline. A saved example from the seeder looks like: Era 1.

**Book.** On the Timeline form this is the string a steward fills for Salvationline. A saved example from the seeder looks like: Book 1.

**Teaching order.** On the Timeline form this is the int a steward fills for Salvationline. A saved example from the seeder looks like: 3.

**Canon note.** On the Timeline form this is the string a steward fills for Salvationline. A saved example from the seeder looks like: Canon note 1.

**Core for class.** On the Timeline form this is the bool a steward fills for Salvationline. A saved example from the seeder looks like: yes.

**Summary.** On the Timeline form this is the text a steward fills for Salvationline. A saved example from the seeder looks like: Notes for summary on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Event | Era | Book | Teaching order | Canon note | Core for class | Summary |
| --- | --- | --- | --- | --- | --- | --- |
| Event 1 | Era 1 | Book 1 | 3 | Canon note 1 | yes | Notes for summary on record 1. |
| Event 2 | Era 2 | Book 2 | 7 | Canon note 2 | no | Notes for summary on record 2. |
| Event 3 | Era 3 | Book 3 | 11 | Canon note 3 | yes | Notes for summary on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Timeline can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts timeline rows and households.
3. Open **Timeline**. Edit a seeded row or create one.
4. Fill Event, Era, Book, Teaching order, Canon note, Core for class, Summary.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Salvationline does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `timeline_events` when a household asks for its own copy.
- Remind stewards the day before a dated **Era** falls due.
- Let two people edit the same Salvationline row without overwriting each other’s last note.
- Keep a weekly digest that lists open timeline rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

