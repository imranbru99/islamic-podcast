# Deencast

Deencast queues a lesson, the speaker, the fiqh or seerah topic, and the minute you had reached when you stopped.

![List in Deencast](docs/screenshots/list.svg)

![Form in Deencast](docs/screenshots/form.svg)

![Pocket view of Deencast](docs/screenshots/pocket.svg)

Deencast is a Islam desk for **Islamic Podcast**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Lessons** and **Households**.

## Why it exists now

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Deencast, that week is not a banner. You open **Lessons** and write **Lesson** while the date is still true. Deencast queues a lesson, the speaker, the fiqh or seerah topic, and the minute you had reached when you stopped.

## Pictures

The three pictures are this product. The list shows saved lessons rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Lesson | `lesson_title` | string | written by the steward |
| Speaker | `speaker_name` | string | written by the steward |
| Topic | `topic_name` | select | fiqh, seerah, tafsir, arabic, character |
| Heard | `heard_on` | date | written by the steward |
| Minute | `paused_minute` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Takeaway | `takeaway` | text | written by the steward |

**Lesson.** On the Lessons form this is the string a steward fills for Deencast. A saved example from the seeder looks like: Lesson 1.

**Speaker.** On the Lessons form this is the string a steward fills for Deencast. A saved example from the seeder looks like: Speaker 1.

**Topic.** On the Lessons form this is the select a steward fills for Deencast. A saved example from the seeder looks like: fiqh.

**Heard.** On the Lessons form this is the date a steward fills for Deencast. A saved example from the seeder looks like: 2026-12-02.

**Minute.** On the Lessons form this is the int a steward fills for Deencast. A saved example from the seeder looks like: 3.

**Finished.** On the Lessons form this is the bool a steward fills for Deencast. A saved example from the seeder looks like: yes.

**Takeaway.** On the Lessons form this is the text a steward fills for Deencast. A saved example from the seeder looks like: Notes for takeaway on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Lesson | Speaker | Topic | Heard | Minute | Finished | Takeaway |
| --- | --- | --- | --- | --- | --- | --- |
| Lesson 1 | Speaker 1 | fiqh | 2026-12-02 | 3 | yes | Notes for takeaway on record 1. |
| Lesson 2 | Speaker 2 | seerah | 2026-12-03 | 7 | no | Notes for takeaway on record 2. |
| Lesson 3 | Speaker 3 | tafsir | 2026-12-04 | 11 | yes | Notes for takeaway on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Lessons can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts lessons rows and households.
3. Open **Lessons**. Edit a seeded row or create one.
4. Fill Lesson, Speaker, Topic, Heard, Minute, Finished, Takeaway.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Deencast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `deen_episodes` when a household asks for its own copy.
- Remind stewards the day before a dated **Speaker** falls due.
- Let two people edit the same Deencast row without overwriting each other’s last note.
- Keep a weekly digest that lists open lessons rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

