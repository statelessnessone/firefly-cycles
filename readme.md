# firefly-cycles

**Start your month on payday, not on the 1st.**

An unofficial fork of [Firefly III](https://github.com/firefly-iii/firefly-iii), the self-hosted personal finance manager.
It adds one thing: a month that starts on the day you choose.

If you are paid on the 20th, your money runs from the 20th to the 19th. A calendar month cuts that in half, so every budget
shows up twice and the totals mean nothing:

![The budget page with a calendar month: each budget is listed twice](cycles/img/calendar-month.png)

The same data, with the month starting on the 20th:

![The budget page with a financial month from 20 December to 19 January](cycles/img/financial-month.png)

## What is different

- **Financial month.** Go to *Preferences > Layout > View range* and pick *One financial month, starting on day …* (1 to 28).
  The dashboard, budgets, categories, accounts and transaction lists then all use that month. The calendar month is still there.
- **One budget.** You have one budget, made up of components such as groceries and fuel. The budget page shows what is planned,
  spent and left for all of it. This is a change of wording, in English only.

It only changes how you look at your data. Transactions, subscriptions and recurring transactions keep their own dates, and
nothing in the database is converted.

## What it does not do

- Days 29, 30 and 31 are not on offer, because not every month has them.
- Budget amounts you have already set keep their own dates. If they run from the 1st, set new ones for your new month.
- The ready-made month links on the Reports page are still calendar months. You can pick your own dates there.

## Try it

**Make a backup of your database first.** Then, where you now have `docker.io/fireflyiii/core`, use:

```
ghcr.io/statelessnessone/firefly-cycles:6.7.25
```

That is the official image with these changes laid over it, for amd64 and arm64. Your database, settings and uploads stay where
they are. To go back, first choose another view range in Preferences, then use the official image again.

Would you rather build it yourself? The steps are in [cycles/Containerfile](cycles/Containerfile).

### Version numbers

`6.7.25-cycles.1` is Firefly III 6.7.25 with revision 1 of the changes in this fork. The tag `6.7.25` is always the newest revision
for that version of Firefly III. Inside the app you will see the plain Firefly III version.

## Good to know

- **This is not Firefly III, and the Firefly III team does not support it.** Please do not report problems with this fork to
  them. [Report them here](https://github.com/statelessnessone/firefly-cycles/issues).
- **The changes were written with AI (Claude).** The Firefly III project does not accept AI-written code, so this will not be
  offered to them. Decide for yourself if you are comfortable with that.
- **What was tested:** the 373 existing unit tests and 31 new ones pass on 6.7.25, and the main pages were checked in a browser
  with made-up data. It is new and has had few users.
- It is based on version 6.7.25. Newer versions of Firefly III need the changes applied again.

## Thanks

Everything that makes this useful was built by James Cole and the Firefly III contributors. If it helps you,
[support the original project](https://docs.firefly-iii.org/explanation/more-information/donations/#donations). Their own readme
is [here](readme-firefly-iii.md).

The licence is the same as theirs, [AGPL-3.0-or-later](COPYING).

And yes, the person behind this fork cycles too.
