# Restriction by H5P milestone

Open the next activity when a learner has reached something in an H5P. For example:

- "You reach at least 80 % in the exam"
- "You reach 100 % in this one question"
- "You watch at least 85 % of the video"

This is a small add-on for [Interactive Content Pro](https://github.com/Fliega/moodle-local_icpro). You need both plugins.

[![CI](https://github.com/Fliega/moodle-availability_icpro/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/Fliega/moodle-availability_icpro/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/Fliega/moodle-availability_icpro?include_prereleases&label=release)](https://github.com/Fliega/moodle-availability_icpro/releases)
![Moodle 4.5 to 5.3](https://img.shields.io/badge/Moodle-4.5%20to%205.3-f98012)
[![License: GPL v3 or later](https://img.shields.io/badge/license-GPL--3.0--or--later-blue)](LICENSE)

![The restriction in the settings of an activity](docs/screenshots/form.png)

## How to use it

1. Open the settings of the activity or section that should wait.
2. Under *Restrict access*, choose *Add restriction...* and then *H5P milestone*.
3. Choose the H5P, the whole H5P or one question, what counts (*Result* or *Watched video*), and the smallest percentage.
4. Save.

Learners read what they have to do. In a protected activity, single questions count as soon as they are answered, except in exams
with one hand-in at the end.

You can also turn a rule around with *must not*, for example to show extra help to those who are below 50 %.

## Compatibility

| | |
| --- | --- |
| Component | `availability_icpro` |
| Folder | `availability/condition/icpro` |
| Moodle | 4.5 LTS to 5.3 LTS |
| PHP | 8.1 or later, as your Moodle version needs it |
| Needs | [`local_icpro`](https://github.com/Fliega/moodle-local_icpro) 1.0.0 or later |

## Quality

Version 1.0.0:

| What | How much |
| --- | --- |
| Unit tests | 6 tests with 34 checks, on Moodle 4.5 and 5.3 with PostgreSQL |
| Browser tests | 1 scenario with 35 steps in Chrome, on Moodle 4.5 and 5.3: from the form to the open page |

Not tested: the Moodle app, Firefox and Safari. Tests cannot replace a trial on your own site.

You want to repeat the tests? The steps are in the [test plan](docs/TEST_PLAN.md).

## Installation

1. Install [Interactive Content Pro](https://github.com/Fliega/moodle-local_icpro) first.
2. Download the ZIP file from the [releases page](https://github.com/Fliega/moodle-availability_icpro/releases) and upload it under
   *Site administration > Plugins > Install plugins*. Or copy the folder to `availability/condition/icpro` (in Moodle 5.1 and
   later: `public/availability/condition/icpro`).
3. Open *Site administration > Notifications* and finish the installation.

## Good to know

- The watched share of a video is reported by the browser. It is limited by the time that has passed, but do not use it for exams.
- Videos count only when the H5P opens in the player of Interactive Content Pro. Switch on *Record steps for heatmap and replay*.
- If you delete the H5P, the waiting activity stays closed until you change the restriction.
- Copies, backups and restored courses keep the restriction. It then points to the H5P in the new course.

## Privacy

The plugin stores no personal data. Results belong to Interactive Content Pro.

## Questions and help

- Something does not work, or you have an idea: [SUPPORT.md](SUPPORT.md)
- You found a security problem: [SECURITY.md](SECURITY.md)
- You want to help: [CONTRIBUTING.md](CONTRIBUTING.md)
- What is new: [CHANGELOG.md](CHANGELOG.md)

## License

Copyright 2026 [Fliega](https://github.com/Fliega). Licensed under the [GNU General Public License v3 or later](LICENSE).
Use at your own risk.
