<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/hero-dark.svg"><img src="docs/images/hero-light.svg" width="100%" alt="Four of five answers in the H5P Practice: The leaf are right. The dial shows 80 percent, and the door to the next chapter opens."></picture>

<p align="center">
<a href="https://github.com/Fliega/moodle-availability_icpro/releases"><img src="docs/images/button-download.svg" width="124" alt="Download"></a>
<a href="https://github.com/Fliega/moodle-local_icpro"><img src="docs/images/button-main.svg" width="164" alt="The main plugin"></a>
</p>

An activity in Moodle can wait until a learner has reached something in an H5P. Learners read what they have to do, for example:

> You reach at least 80 % in Practice: The leaf
>
> You reach at least 100 % in "Which pigment absorbs most light in a leaf?" of Practice: The leaf
>
> You watch at least 85 % of the video in Film: Inside a leaf

Turn a rule around with *must not*, and extra help appears only for those who are below 50 %.

**It is an add-on.** It needs [Interactive Content Pro](https://github.com/Fliega/moodle-local_icpro), which reads the results of the
H5P, and does nothing without it.

### One restriction, four fields

Under *Restrict access* of the waiting activity, choose *Add restriction...* and *H5P milestone*.

<img src="docs/screenshots/form.png" width="640" alt="The restriction: the H5P, one question or the whole H5P, result or watched video, and the smallest percentage">

### Before you rely on it

- **Watched video is not for exams.** The browser reports it. It is limited by the time that has passed, but it can be faked.
- Videos count only with *Record steps for heatmap and replay* switched on in Interactive Content Pro.
- Single questions of a protected activity count at once, except in exams with one hand-in at the end.
- If you delete the H5P, the waiting activity stays closed until you change the rule. Copies and restored courses keep the rule and
  use the H5P of the new course.

### Install

Moodle 4.5 to 5.3. Install Interactive Content Pro 1.0.2 or later first, then upload the
[ZIP](https://github.com/Fliega/moodle-availability_icpro/releases) under *Site administration > Plugins > Install plugins*. By hand,
the folder is `availability/condition/icpro` (from 5.1 `public/availability/condition/icpro`).

## Quality

<details>
<summary>11 unit tests and two browser tests from the form to the open page. Not tried in the Moodle app, Firefox or Safari.</summary>

<br>

| What | How much (version 1.0.1) |
|---|---|
| Unit tests | 11 tests with 59 checks, on Moodle 4.5 and 5.3, each with PostgreSQL and MariaDB |
| Browser tests | 2 scenarios with 69 steps in Chrome, on Moodle 4.5 and 5.3 |
| JavaScript tests | 7 tests of the form |

These are small numbers for a small plugin. Try it on your own site first; the [test plan](docs/TEST_PLAN.md) shows how.

</details>

---

Stores no personal data | [Changes](CHANGELOG.md) | [Help](SUPPORT.md) | [Security](SECURITY.md) | [Contribute](CONTRIBUTING.md) | [GPL v3 or later](LICENSE), by [Fliega](http://fliega.com), no warranty
