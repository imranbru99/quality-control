# Qualitydesk

Qualitydesk records a check on a batch, the result, and the defect if it failed.

![List of Quality Control records in Qualitydesk](docs/screenshots/list.svg)

![New Quality form in Qualitydesk](docs/screenshots/form.svg)

![Pocket view of Qualitydesk](docs/screenshots/pocket.svg)

Qualitydesk is the Quality Control for a person in Accra. The only working list in the admin is **Quality**. Records live in `quality_checks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Qualitydesk when they need batch written down before the day moves on. Qualitydesk records a check on a batch, the result, and the defect if it failed. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Quality, and add a row. Each row is one quality control entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Qualitydesk screens, not a shared mock. The list shows saved rows. The form shows a new quality entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Batch, Result, Defect, Checked.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Batch | `batch` | string | free value |
| Result | `result` | select | pass, fail, hold |
| Defect | `defect` | string | free value |
| Checked | `checked_on` | date | free value |

- **Batch** (`batch`) is the string a person fills when they are working in Qualitydesk. On the Quality screen it is not optional decoration. Example: Batch 1.
- **Result** (`result`) is the select a person fills when they are working in Qualitydesk. On the Quality screen it is not optional decoration. Example: pass.
- **Defect** (`defect`) is the string a person fills when they are working in Qualitydesk. On the Quality screen it is not optional decoration. Example: Defect 1.
- **Checked** (`checked_on`) is the date a person fills when they are working in Qualitydesk. On the Quality screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Batch | Result | Defect | Checked |
| --- | --- | --- | --- |
| Batch 1 | pass | Defect 1 | 2026-12-02 |
| Batch 2 | fail | Defect 2 | 2026-12-03 |
| Batch 3 | hold | Defect 3 | 2026-12-04 |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many quality rows exist.
3. Open **Quality**.
4. Create a row. Start with **Batch**.
5. Fill Result, Defect, Checked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Qualitydesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on quality control.

## Road ahead

- Export the `quality_checks` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Result** falls due.
- Let two people share one Qualitydesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open quality rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

