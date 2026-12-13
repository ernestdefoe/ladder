# Ladder

**Post-count ranks for Flarum 2. Members climb a ladder of groups and hold exactly one rung at a time.**

Set up a ladder of ranks, each with a name, icon, colour and post threshold.
As members post, they move up: on reaching 10 posts they leave *Rebobinando*
and join *Teleadicto*, and at 25 they leave that for *Recreativo*. Each rank is
an ordinary Flarum group, so the badge shows anywhere Flarum shows a group,
and a member's other groups (Admin, Mod, anything you assigned by hand) are
never touched.

[![Flarum](https://img.shields.io/badge/Flarum-2.0-orange)](https://flarum.org)
[![Licence](https://img.shields.io/badge/licence-MIT-blue)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777bb4)](https://www.php.net)

![The ranks banner: every rank as a card in its own colour, with the posts it takes](screenshots/banner.png)

---

## What you get

- **Exclusive ranks.** A member holds one rung group at a time: the highest
  one their post count has reached. This is the difference from badge-style
  extensions, where every level reached stays attached and a long-time member
  ends up wearing all of them.
- **One-screen setup.** Add a rung and Ladder creates its group for you, with
  name, icon, colour and threshold together, and a live preview of the badge.
  You can also turn a group you already have into a rung.
- **No permission chores.** Rank groups need no permissions at all, since every
  member already has the Member group's. If you *do* want a rank to unlock
  something, grant it once on that rank and every rank above inherits it. See
  [Permissions](#permissions).
- **Applied straight away.** Any change to the ladder re-ranks the whole forum
  in the background of the admin page, with a progress bar. There's no "saved
  but not applied" state.
- **A ranks banner, made for you.** Your whole ladder as one poster: a card
  per rank in its colour, with its icon and post range, under a title and
  tagline. It's drawn from the ladder, so it updates the moment you change a
  rank. Give a rank a picture and it fills that rank's card instead of the
  icon. It sits at the top of the Ranks page, and optionally in your home
  page's hero.
- **A public Ranks page** at `/ranks`, built from the ladder itself, so it can't
  go out of date. Signed-in members see their rank and how many posts it takes
  to reach the next one.
- **A notification** when a member reaches a new rank. Members can switch it off
  in their notification settings like any other.
- **Works on any host.** Rank changes happen as the post is saved, with no queue
  worker or cron needed. Re-ranking runs from the browser in small slices, so
  it fits inside a shared host's time limits too.

![The Ranks page: where you stand, how far it is to the next rank, and every rank on the ladder](screenshots/ranks-page.png)

| Admin | Editing a rung | On a phone |
|---|---|---|
| ![The ladder in the admin panel](screenshots/admin.png) | ![Editing a rung](screenshots/rung-modal.png) | ![The Ranks page on a phone](screenshots/ranks-phone.png) |

---

## Installation

```bash
composer require ernestdefoe/ladder
php flarum extension:enable ernestdefoe-ladder
php flarum cache:clear
```

Enabling runs its migrations; you can also enable **Ladder** in the admin panel instead of with the command. Then add your rungs.

### Updating

```bash
composer update ernestdefoe/ladder
php flarum migrate
php flarum cache:clear
```

---

## Setting up a ladder

1. Open **Admin → Ladder** and click **Add a rung**.
2. Give it a name, the number of posts that reaches it, an icon (a Font
   Awesome class such as `fas fa-tv`) and a colour. A description is optional
   and shows on the Ranks page.
3. Save. Ladder creates the group and re-ranks every member.

Start with a rung at **0 posts** so every member has a rank from the day they
join. New members are placed on it when they register.

The list sorts itself by threshold, since a rung's place on the ladder *is* its
post count.

### Removing a rung

- A rung whose group **Ladder created** is removed together with its group,
  and its members move down to the rung below.
- A rung made from a group **you already had** only stops being a rung. The
  group and its members stay exactly as they are.

---

## The ranks banner

The banner is built from your ladder, with no image to make or keep up to
date. Each rank is a card with its name in a bar of its colour, its icon
glowing on that colour, and the posts it takes underneath.

- **Title and tagline:** set under **Banner title** and **Banner tagline**.
  Leave the title empty to use your forum's name.
- **Pictures:** edit a rank and choose a **Banner picture** to show artwork on
  its card instead of the icon. Tall pictures fit best, about 3 wide by 5
  high. Uploads are resized and converted to WebP for you.
- **Where it shows:** always at the top of the Ranks page. Turn on **Also show
  the banner on the home page** to put it in the home page's hero, under the
  welcome message.
- **Long ladders:** every rank fits on one row on a desktop screen. Names
  shrink to fit their card, and on a phone the row scrolls sideways a card at
  a time.

---

## How ranking works

- The count is the member's **comment count**, the same number Flarum shows on
  their profile. Posts held for approval count from the moment they're
  approved.
- A member is re-ranked when they post, when one of their posts is deleted, and
  when a held post of theirs is approved.
- **No demotion by default.** Once a rank is reached it's kept, even if posts
  are deleted or points taken away later. Deleting a thread or pruning spam
  shouldn't strip a rank someone earned in public. Turn on **Move members down
  when they fall below their rank** for a strict ranking.
- **Exempt groups.** Members of any group you list under **Groups that never get
  a rank** are kept off the ladder entirely. Useful for bots and staff accounts.

---

## On profiles, and who holds each rank

- **Every member's profile** shows their rank, their count, and a bar towards
  the next rank ("12 more posts until Sam reaches Veteran", or "to reach" on
  your own profile). Members kept off the ladder show nothing.
- **Click a rank's member count** on the Ranks page to see who holds it,
  highest count first. It's offered to whoever may list members at all (the
  same *Search users* permission that core's user search uses), so a forum that
  keeps its membership private stays private.

## Ranking by points, money or Renown level instead of posts

If you run [Leaderboard](https://discuss.flarum.org/d/38834),
[FoF Gamification](https://github.com/FriendsOfFlarum/gamification),
[Money](https://github.com/AntoineFr/flarum-ext-money) or
[Renown](https://github.com/ernestdefoe/renown), the ladder page offers
**Rank members by**: Posts, Leaderboard points, Gamification points, Money or Renown level. Pick one and everyone is re-ranked straight away; the thresholds stay
as they are, so check they still make sense.

- **Leaderboard points** count everything Leaderboard scores: posts, likes,
  reactions, best answers, daily logins and the rest. Leaderboard doesn't
  announce when points change, so a member's rank is checked whenever they use
  the forum, at most every two minutes. Points earned while they're away, like
  likes on their posts, show up on their next visit, still with no cron job.
- **Gamification points** are the votes a member's posts have received. FoF
  Gamification announces every change, so ranks move the moment a vote is cast.
- **Money** is each member's balance from Money. Money announces every change,
  including its add-ons that do the same (such as Engagement Money) and an
  admin's edit, so a member joins, say, a VIP rung the moment their balance
  reaches it. With **Move members down** off (the default) a rank stays after
  the money is spent; turn it on if it should go with the money. Only whole
  amounts count: 999.5 is short of a 1000 rung.
- **Renown level** is each member's level (1 to 100) from Renown. Ranks move
  the moment a member levels up; Renown's quiet changes (its history replay,
  XP taken back) re-rank without a "promoted" alert. A threshold can't be above
  100. A Prestige starts the climb again at level 1: turn on **Move members
  down** if that should cost the rank too.
- Members see "points" everywhere the page would otherwise say "posts". In
  money mode they see amounts in your forum's own money name ("250 coins").
- If the extension you chose is turned off, Ladder goes back to counting posts
  rather than treating everyone as having 0 points.

---

## Permissions

Ranks are **exclusive for display and cumulative for permissions.**

Most ladders need no permissions at all: every confirmed member already has
the Member group's permissions, so a rank group can be just a badge.

If you want a rank to unlock something, such as uploads at *Recreativo*, grant
that permission to *Recreativo* only. With **Higher ranks keep the permissions
of lower ones** switched on (the default), members on *Radio*, *Leyenda* and
every rank above also have it, while still wearing just their own badge. You
never have to tick the same permission on every rung.

Switch it off if you want each rank's permissions to apply to that rank alone.

---

## Seeding a ladder from a terminal

A ladder is normally built in the admin panel, a rung at a time with a live
preview. For a scripted install, a staging forum that should match production,
or a ladder you would rather keep in version control, there is a console
command:

```bash
php flarum ladder:seed
```

With no options it creates a plain six-rung starter ladder — Newcomer, Member,
Regular, Contributor, Veteran, Legend — and ranks every member on it. Nobody is
notified. Tune the thresholds afterwards under **Admin → Ladder**: the defaults
guess at an average forum, and on a small one a ladder nobody can climb is just
a badge.

The starter ladder follows **Rank members by**: posts 0, 10, 50, 150, 500 and
1500 (points use the same numbers), or Renown levels 1, 10, 25, 50, 75 and 100.
When ranking by money it asks for a file instead, since what a rank should cost
depends on your forum's money. Thresholds in a file are checked the way the rung
editor checks them: a Renown level can't be above 100.

To seed your own ladder, describe it in a JSON file:

```json
[
  { "name": "Newcomer", "minPosts": 0, "icon": "fas fa-seedling", "color": "#64748b", "description": "Just joined." },
  { "name": "Regular", "minPosts": 50, "icon": "fas fa-comments", "color": "#10b981" },
  { "name": "Veteran", "minPosts": 500, "icon": "fas fa-shield-halved", "color": "#f59e0b" }
]
```

```bash
php flarum ladder:seed --file=ladder.json
```

`name` and `minPosts` are required. `namePlural`, `icon`, `color` and
`description` are optional, and every field is checked the same way the admin
page checks it. Rungs may be listed in any order and are sorted by threshold
for you. A file shaped `{"rungs": [...]}` is accepted too, so a ladder copied
out of the `/api/ladder` response can be fed straight back in.

| Option | |
|---|---|
| `--file=FILE`, `-f` | Seed from a JSON file instead of the starter ladder. |
| `--dry-run` | Print the rungs that would be created and write nothing. |
| `--force` | Add rungs even if the ladder already has some. Thresholds already taken are skipped. |

Without `--force` the command refuses a forum that already has rungs, so it
cannot quietly rearrange a ladder you built by hand. Each rung it creates owns
its group, exactly as the admin page does, so removing that rung later removes
the group with it.

## Re-ranking from a terminal

The admin page re-ranks from the browser. For a large forum, or a scheduled
fix-up, there's a console command:

```bash
php flarum ladder:sync
```

It puts every member on the rung they have earned and reports how many changed.
It sends no notifications. Neither does a re-rank from the admin page, so
switching Ladder on for an established forum doesn't send every member an
alert at once.

---

## Requirements

- Flarum 2.0
- PHP 8.3 or newer

## Translations

Every string is in `locale/en.yml`. Copy it to your language's code to
translate.

## Support

- **Support forum:** [Ladder on ernestdefoe.online](https://ernestdefoe.online/d/104)
- **Flarum community:** [Ladder on discuss.flarum.org](https://discuss.flarum.org/d/39974-ladder)
- **Bug reports:** [GitHub issues](https://github.com/ernestdefoe/ladder/issues)

## Licence

MIT. See [LICENSE](LICENSE).
