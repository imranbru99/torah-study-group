# Chevrutahall

Chevrutahall names a study pair, the text on the table, and the next time you will sit together.

![List in Chevrutahall](docs/screenshots/list.svg)

![Form in Chevrutahall](docs/screenshots/form.svg)

![Pocket view of Chevrutahall](docs/screenshots/pocket.svg)

Chevrutahall is a Judaism desk for **Torah Study Group**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Chevruta** and **Households**.

## December 2026

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Chevrutahall, that week is not a banner. You open **Chevruta** and write **Pair** while the date is still true. Chevrutahall names a study pair, the text on the table, and the next time you will sit together.

## How it looks

The three pictures are this product. The list shows saved chevruta rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Pair | `pair_name` | string | written by the steward |
| Text | `text_name` | string | written by the steward |
| Next | `next_on` | date | written by the steward |
| Place | `place_name` | string | written by the steward |
| Daf or parasha | `daf_or_parasha` | string | written by the steward |
| Weekly | `weekly` | bool | written by the steward |
| Question you left open | `question` | text | written by the steward |

**Pair.** On the Chevruta form this is the string a steward fills for Chevrutahall. A saved example from the seeder looks like: Pair 1.

**Text.** On the Chevruta form this is the string a steward fills for Chevrutahall. A saved example from the seeder looks like: Text 1.

**Next.** On the Chevruta form this is the date a steward fills for Chevrutahall. A saved example from the seeder looks like: 2026-12-02.

**Place.** On the Chevruta form this is the string a steward fills for Chevrutahall. A saved example from the seeder looks like: Place 1.

**Daf or parasha.** On the Chevruta form this is the string a steward fills for Chevrutahall. A saved example from the seeder looks like: Daf or parasha 1.

**Weekly.** On the Chevruta form this is the bool a steward fills for Chevrutahall. A saved example from the seeder looks like: yes.

**Question you left open.** On the Chevruta form this is the text a steward fills for Chevrutahall. A saved example from the seeder looks like: Notes for question you left open on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Pair | Text | Next | Place | Daf or parasha | Weekly | Question you left open |
| --- | --- | --- | --- | --- | --- | --- |
| Pair 1 | Text 1 | 2026-12-02 | Place 1 | Daf or parasha 1 | yes | Notes for question you left open on record 1. |
| Pair 2 | Text 2 | 2026-12-03 | Place 2 | Daf or parasha 2 | no | Notes for question you left open on record 2. |
| Pair 3 | Text 3 | 2026-12-04 | Place 3 | Daf or parasha 3 | yes | Notes for question you left open on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Chevruta can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts chevruta rows and households.
3. Open **Chevruta**. Edit a seeded row or create one.
4. Fill Pair, Text, Next, Place, Daf or parasha, Weekly, Question you left open.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Chevrutahall does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `chevruta_pairs` when a household asks for its own copy.
- Remind stewards the day before a dated **Text** falls due.
- Let two people edit the same Chevrutahall row without overwriting each other’s last note.
- Keep a weekly digest that lists open chevruta rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

