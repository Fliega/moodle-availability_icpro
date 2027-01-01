# Test plan

Tester: ______  Date: ______  Plugin version: ______  Moodle: ______  Database: ______  Browser: ______

Copy this file before you tick anything. The number of a case never changes. New cases get new numbers.

## Before you start

- A test site with Moodle 4.5 to 5.3 and Interactive Content Pro.
- A course with a teacher and two learners, Ada and Ben.
- An H5P activity "The leaf" with two questions and *Keep answers on the server* switched on.
- An H5P activity "Film" with an Interactive Video of one or two minutes and *Record steps for heatmap and replay* switched on.
- Two pages: "Next chapter" and "Extra help".

## Automatic tests

| What | Command | Passed when |
|---|---|---|
| Unit tests | `vendor/bin/phpunit --testsuite availability_icpro_testsuite` | OK, no failures |
| Browser | `php admin/tool/behat/cli/run.php --tags=@availability_icpro` | all scenarios passed |
| JavaScript | `node --test 'tests/js/*.test.mjs'` in the folder of the plugin, Node 22.15 or newer | all tests passed |

## Cases

- [ ] TP-01 Restrict "Next chapter" to 80 % in "The leaf". Ada sees that it is closed and reads why. (Browser test)
- [ ] TP-02 Ada answers all questions right and hands in. "Next chapter" is open, for Ben it is still closed.
- [ ] TP-03 Restrict to 100 % in the first question only. Ada answers it right without handing in, goes back, and the page is open.
- [ ] TP-04 Restrict to 85 % of "Film". Jump to the end: the page stays closed. Watch the film: it opens.
- [ ] TP-05 Restrict "Extra help" with *must not* and 50 %. Who has less than 50 %, or no attempt, sees it. Others do not.
- [ ] TP-06 Leave the activity empty, or enter 0, 101 or "abc". The form names the mistake and does not save.
- [ ] TP-07 Delete "The leaf". "Next chapter" stays closed, and the teacher reads that the activity no longer exists.
- [ ] TP-08 Copy the course, and restore a backup in a new course. The restriction names the H5P of the new course. (Unit test)
- [ ] TP-12 Open the settings of "Next chapter" again. The form shows the chosen H5P and percentage, and saving changes nothing.
  (Browser test)
- [ ] TP-09 Use an activity named "Leaves & roots". The name looks the same in the form and on the course page.
- [ ] TP-10 Open the participants or the grader report of a course with many learners. Nothing gets slow.
- [ ] TP-11 Use the form with the keyboard only, and at 390 pixels.
- [ ] TP-13 Restrict to 60 % in an essay question. It stays closed after handing in and after a grade of 50 %, and opens after 70 %.
  (Unit test)
- [ ] TP-14 Restrict to one question, then exchange the H5P for another file. Open the settings of the restricted page: the part is
  "one question", and saving does not change the restriction. (JavaScript test)
- [ ] TP-15 Copy only "Next chapter" into another course, without its H5P. It stays closed there, and the text says that the activity
  no longer exists. (Unit test)
- [ ] TP-16 A question is named "Is p<0.05 small?". The menu *Part of the H5P* shows the whole name. (JavaScript test)
- [ ] TP-17 Ada reaches 100 % in an H5P of another course. A page that names this H5P in its condition stays closed. (Unit test)

## How to find a bug

- Look at the table `local_icpro_progress`: it has the best result and the watched share for each person and part.
- *The page does not open although the video was watched.* The H5P opened in the normal player. Switch on *Record steps*.
- *The page opens late.* The course page has to be loaded again.
