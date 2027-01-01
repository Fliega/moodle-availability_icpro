@availability @availability_icpro @javascript
Feature: Restrict access by an H5P milestone
  In order to open the next chapter at the right moment
  As a teacher
  I need to ask for a result in an H5P

  Background:
    Given the following "users" exist:
      | username | firstname | lastname |
      | teacher  | Miriam    | Vogt     |
      | ada      | Ada       | O'Neil   |
    And the following "courses" exist:
      | fullname      | shortname |
      | Biology A & B | BIO       |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | BIO    | editingteacher |
      | ada     | BIO    | student        |
    And the following "activities" exist:
      | activity    | course | name           | idnumber | packagefilepath                            |
      | h5pactivity | BIO    | Leaves & roots | leaves   | h5p/tests/fixtures/multiple-choice-2-6.h5p |
      | page        | BIO    | Next chapter   | next     |                                            |
    And the following "local_icpro > settings" exist:
      | activity | shield |
      | leaves   | 1      |

  @_switch_iframe
  Scenario: The next chapter opens after a right answer
    Given I am on the "Next chapter" "page activity editing" page logged in as teacher
    And I expand all fieldsets
    And I click on "Add restriction..." "button"
    And I click on "H5P milestone" "button" in the "Add restriction..." "dialogue"
    And I click on ".availability-item .availability-eye img, .availability-item .availability-eye i" "css_element"
    When I set the field "cm" to "Leaves & roots"
    And I set the field "min" to "80"
    And I press "Save and return to course"
    Then I should see "at least 80 % in Leaves & roots"
    And I am on the "Next chapter" "page activity editing" page
    And I expand all fieldsets
    And the field "min" matches value "80"
    And I press "Save and return to course"
    And I should see "at least 80 % in Leaves & roots"
    And I log out
    And I am on the "BIO" "course" page logged in as ada
    And I should not see "Next chapter" in the "region-main" "region"
    And I am on the "Leaves & roots" "h5pactivity activity" page
    And I switch to "h5p-player" class iframe
    And I switch to "h5p-iframe" class iframe
    And I click on "Correct one" "text" in the ".h5p-question-content" "css_element"
    And I switch to the main frame
    And I switch to "h5p-player" class iframe
    And I press "Hand in"
    And I press "Yes, hand in"
    And I should see "1 of 1 points"
    And I switch to the main frame
    And I am on the "BIO" "course" page
    And I click on "Next chapter" "link" in the "region-main" "region"
    And I should see "Next chapter" in the "page-header" "region"

  @_switch_iframe
  Scenario: Extra help is only there for those who need it, and a wrong percentage is not saved
    Given I am on the "Next chapter" "page activity editing" page logged in as teacher
    And I expand all fieldsets
    And I click on "Add restriction..." "button"
    And I click on "H5P milestone" "button" in the "Add restriction..." "dialogue"
    And I set the field "Restriction type" to "must not"
    And I press "Save and return to course"
    And I should see "Choose an H5P activity for the milestone."
    And I set the field "cm" to "Leaves & roots"
    And I set the field "min" to "101"
    And I press "Save and return to course"
    And I should see "The percentage of the milestone must be a whole number from 1 to 100."
    And I set the field "min" to "50"
    When I press "Save and return to course"
    Then I should see "less than 50 % in Leaves & roots"
    And I log out
    And I am on the "BIO" "course" page logged in as ada
    And "Next chapter" "link" should exist in the "region-main" "region"
    And I am on the "Leaves & roots" "h5pactivity activity" page
    And I switch to "h5p-player" class iframe
    And I switch to "h5p-iframe" class iframe
    And I click on "Correct one" "text" in the ".h5p-question-content" "css_element"
    And I switch to the main frame
    And I switch to "h5p-player" class iframe
    And I press "Hand in"
    And I press "Yes, hand in"
    And I should see "1 of 1 points"
    And I switch to the main frame
    And I am on the "BIO" "course" page
    And "Next chapter" "link" should not exist in the "region-main" "region"
