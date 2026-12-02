# Repeatask

Repeatask stores a task that returns on a cadence, with the last done date and the next one.

![List of Recurring Tasks records in Repeatask](docs/screenshots/list.svg)

![New Repeat form in Repeatask](docs/screenshots/form.svg)

![Pocket view of Repeatask](docs/screenshots/pocket.svg)

Repeatask is the Recurring Tasks for a person in Montreal. The only working list in the admin is **Repeat**. Records live in `repeat_tasks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Repeatask when they need task written down before the day moves on. Repeatask stores a task that returns on a cadence, with the last done date and the next one. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Repeat, and add a row. Each row is one recurring tasks entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Repeatask screens, not a shared mock. The list shows saved rows. The form shows a new repeat entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Cadence, Last done, Next.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Cadence | `cadence` | select | daily, weekly, monthly |
| Last done | `last_done` | date | free value |
| Next | `next_on` | date | free value |
| Active | `active` | bool | free value |

- **Task** (`task`) is the string a person fills when they are working in Repeatask. On the Repeat screen it is not optional decoration. Example: Task 1.
- **Cadence** (`cadence`) is the select a person fills when they are working in Repeatask. On the Repeat screen it is not optional decoration. Example: daily.
- **Last done** (`last_done`) is the date a person fills when they are working in Repeatask. On the Repeat screen it is not optional decoration. Example: 2026-12-02.
- **Next** (`next_on`) is the date a person fills when they are working in Repeatask. On the Repeat screen it is not optional decoration. Example: 2026-12-02.
- **Active** (`active`) is the bool a person fills when they are working in Repeatask. On the Repeat screen it is not optional decoration. Example: yes.

## Three saved records

| Task | Cadence | Last done | Next | Active |
| --- | --- | --- | --- | --- |
| Task 1 | daily | 2026-12-02 | 2026-12-02 | yes |
| Task 2 | weekly | 2026-12-03 | 2026-12-03 | no |
| Task 3 | monthly | 2026-12-04 | 2026-12-04 | yes |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many repeat rows exist.
3. Open **Repeat**.
4. Create a row. Start with **Task**.
5. Fill Cadence, Last done, Next, Active.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Repeatask does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on recurring tasks.

## What ships next

- Export the `repeat_tasks` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Cadence** falls due.
- Let two people share one Repeatask login without overwriting each other's last edit.
- Add a quiet weekly email that lists open repeat rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

