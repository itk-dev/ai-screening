# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog],
and this project adheres to [Semantic Versioning].

## [Unreleased]

## [0.7.0] - 2026-12-11

- [PR-146](https://github.com/itk-dev/ai-screening/pull/146)
  Added webform element property overrides
- [PR-147](https://github.com/itk-dev/ai-screening/pull/147)
  Added ITK Feedback Client module
- [PR-142](https://github.com/itk-dev/ai-screening/pull/142)
  - Added Question editor role
  - Added controllers to let question editors edit some webform element properties
- [PR-141](https://github.com/itk-dev/ai-screening/pull/141)
  - Stop composer install when a patch does not apply
    (`composer-exit-on-patch-failure`)

## [0.6.4] - 2026-12-09

- [PR-148](https://github.com/itk-dev/ai-screening/pull/148)
  - Updated `drupal/webform` to 6.3.2 (security update).
  - Updated `drupal/publishcontent` to 1.9.0 (security update).

## [0.6.3] - 2026-12-07

- [PR-144](https://github.com/itk-dev/ai-screening/pull/144)
  Security update

## [0.6.2] - 2026-11-30

- [PR-143](https://github.com/itk-dev/ai-screening/pull/143)
  - Updated Drupal core to 11.4.14 (security update).
  - Updated the `symfony/*` and `twig/*` packages that have security advisories.
  - Updated the itkdev-docker templates. nginx blocks the Drupal maintenance scripts and sends only valid CSS and
    JS aggregate names to PHP.
  - Added the `/cron-metrics` endpoint. The `ITKMetricsAuth` traefik middleware protects it.

## [0.6.1] - 2026-11-18

- [PR-140](https://github.com/itk-dev/ai-screening/pull/140)
  - Security update drupal/core 11.4.10 => 11.4.13 ([PSA-2026-11-16](https://www.drupal.org/psa-2026-11-16),
    SA-CORE-2026-017, SA-CORE-2026-018)
  - Updated masterminds/html5 and symfony/* packages that drupal/core-recommended 11.4.13 requires

## [0.6.0] - 2026-10-29

- [PR-138](https://github.com/itk-dev/ai-screening/pull/138)
  - Update drupal core ^11.4
  - Update contrib modules minor versions

## [0.5.8] - 2026-10-26

- [PR-139](https://github.com/itk-dev/ai-screening/pull/139)
  - Use maintained `nginx/nginx-unprivileged` docker image

## [0.5.7] - 2026-09-24

- [PR-137](https://github.com/itk-dev/ai-screening/pull/137)
  - Security drupal core update 11.4.7 => 11.4.10

## [0.5.6] - 2026-09-24

- [PR-136](https://github.com/itk-dev/ai-screening/pull/136)
  - Security update
  - Core update - 11.4.7

## [0.5.3] - 2026-07-01

- [PR-134](https://github.com/itk-dev/ai-screening/pull/134)
  Security update

## [0.5.2] - 2026-05-20

- [PR-](https://github.com/itk-dev/ai-screening/pull/)
  - Drupal core security update

## [0.5.1] - 2026-04-16

- [PR-132](https://github.com/itk-dev/ai-screening/pull/132)
  Security updates

## [0.5.0] - 2026-03-10

- [PR-130](https://github.com/itk-dev/ai-screening/pull/130)
  Added automatic evaluation of "Law" ("Må vi?") tracks

## [0.4.0] - 2026-01-29

- [PR-126](https://github.com/itk-dev/ai-screening/pull/126)
  Updated translation files
- [PR-127](https://github.com/itk-dev/ai-screening/pull/127)
  Updated field titles and descriptions
- [PR-124](https://github.com/itk-dev/ai-screening/pull/124)
  Added info badge on unpublished content
- [PR-123](https://github.com/itk-dev/ai-screening/pull/123)
  Replaced "bortfald" with "ændring" in select places
- [PR-118](https://github.com/itk-dev/ai-screening/pull/118)
  Added view-only access
- [PR-122](https://github.com/itk-dev/ai-screening/pull/122)
  - Added dates to screenings view.
  - Updated project dates when relates entities are updates.
- [PR-115](https://github.com/itk-dev/ai-screening/pull/115)
  - Allowed multiple departments on screening
- [PR-114](https://github.com/itk-dev/ai-screening/pull/114)
  - Replaced "projekt" (and "project") with "screening" in user-facing texts
- [PR-116](https://github.com/itk-dev/ai-screening/pull/116)
  - Translated some field labels to Danish
- [PR-119](https://github.com/itk-dev/ai-screening/pull/119)
  Used drafts to save submission on navigation
- [PR-120](https://github.com/itk-dev/ai-screening/pull/120)
  Hide login form
- [PR-113](https://github.com/itk-dev/ai-screening/pull/113)
  - Updated project template
  - Cleaned up code
  - Applied patch updates
- [PR-110](https://github.com/itk-dev/ai-screening/pull/110)
  - Security updates.
- [PR-108](https://github.com/itk-dev/ai-screening/pull/108)
  - Use free font-awesome icon.

## [0.3.3]

- [PR-107](https://github.com/itk-dev/ai-screening/pull/107)
  - Calculate ethics evaluation automatically.
- [PR-106](https://github.com/itk-dev/ai-screening/pull/106)
  - Change ethics and complexity tracks.

## [0.3.2]

- [PR-105](https://github.com/itk-dev/ai-screening/pull/105)
  - Add bubble chart colors

## [0.3.1]

- [PR-104](https://github.com/itk-dev/ai-screening/pull/104)
  - Change bubblechart evaluation.

## [0.3.0]

- [PR-103](https://github.com/itk-dev/ai-screening/pull/103)
  - Add dump-autoload to woodpecker stg
- [PR-102](https://github.com/itk-dev/ai-screening/pull/102)
  - Add missing translations to contrib translations
- [PR-101](https://github.com/itk-dev/ai-screening/pull/101)
  - Fix bugs in complexity track
  - Add ordering to project tracks
  - Change yellow color nuance
- [PR-100](https://github.com/itk-dev/ai-screening/pull/100)
  - Add missing translations to contributed modules and themes
  - Add confirmation step when project state changes in project edit form.

## [0.2.0] - [0.2.1]

- [PR-98](https://github.com/itk-dev/ai-screening/pull/98)
  - Change bullets in webform progress
  - Translate strings
  - Remove (TODOS) in webform descriptions
  - Set department field on project to be required
  - Change help text from color code reference to high/average/low
  - Remove capitalization in webform element
- [PR-97](https://github.com/itk-dev/ai-screening/pull/97)
  - Fix bugs in law track webform
- [PR-93](https://github.com/itk-dev/ai-screening/pull/93)
  - Translation

## [0.1.0]

- [PR-94](https://github.com/itk-dev/ai-screening/pull/94)
  - Update docker setup for auto deploy
  - Add woodpecker workflow files
- [PR-92](https://github.com/itk-dev/ai-screening/pull/92)
  - Update drupal core
- [PR-91](https://github.com/itk-dev/ai-screening/pull/91)
  - Updated ethics track
- [PR-90](https://github.com/itk-dev/ai-screening/pull/90)
  - Add css ids to certain sections.
  - Add print stylesheet
  - Add project view template
- [PR-89](https://github.com/itk-dev/ai-screening/pull/89)
  - JS filter for law report
  - Changes in report display
  - Automaitc calculation of law track
  - Changes to law webform.
  - Further support for multiple tools under each track in relation to config storage and report display.
- [PR-88](https://github.com/itk-dev/ai-screening/pull/88)
  - Update report for law track
  - Update maa_vi webform
- [PR-87](https://github.com/itk-dev/ai-screening/pull/87)
  - Security updates
- [PR-85](https://github.com/itk-dev/ai-screening/pull/85)
  - Changed tool header
- [PR-84](https://github.com/itk-dev/ai-screening/pull/84)
  Implemented form element value formatting
- [PR-83](https://github.com/itk-dev/ai-screening/pull/83)
  - Move labels out of graph.
  - Change color and bubble size
  - Add information about overridden evaluation
- [PR-82](https://github.com/itk-dev/ai-screening/pull/82)
  Added Yes/no stop webform element
- [PR-81](https://github.com/itk-dev/ai-screening/pull/81)
  - Added availability icons and text to status
- [PR-80](https://github.com/itk-dev/ai-screening/pull/80)
  - Added static select webform element
- [PR-79](https://github.com/itk-dev/ai-screening/pull/79)
  - Added back buttons on several pages
- [PR-77](https://github.com/itk-dev/ai-screening/pull/77)
  - Added translation functionality
  - Added .po files
- [PR-76](https://github.com/itk-dev/ai-screening/pull/76)
  - Align the green color
  - Add default colors to base tailwind config
  - Change description length in views
  - Fix table cells
- [PR-75](https://github.com/itk-dev/ai-screening/pull/75)
  - Added configurable report types
- [PR-73](https://github.com/itk-dev/ai-screening/pull/73)
  - Added colors to graphs
  - Added possibility to display graphs of multiple projects
- [PR-72](https://github.com/itk-dev/ai-screening/pull/72)
  - Added cache context
  - Added cache tag
  - Added js dependencies
  - Fixed bug in frontpage stats
  - Added group member role to group AddUser
- [PR-71](https://github.com/itk-dev/ai-screening/pull/71)
  - Added link to chart
  - Changed display of form submission values
  - Removed navigation link to next submission from form
  - Replaced {Empty} string with 'None'|t as per design
- [PR-70](https://github.com/itk-dev/ai-screening/pull/70)
  - Added manual evaluation to project tracks
- [PR-67](https://github.com/itk-dev/ai-screening/pull/67)
  - Add max values calculation.
  - Add track tool sum calculation
  - Add track calculation
- [PR-66](https://github.com/itk-dev/ai-screening/pull/66)
  Add threshold configuration page and apply it to graphs.
- [PR-65](https://github.com/itk-dev/ai-screening/pull/65)
  Add reporting module with graph.js
- [PR-62](https://github.com/itk-dev/ai-screening/pull/62)
  Force custom theme on webform submissions
- [PR-61](https://github.com/itk-dev/ai-screening/pull/61)
  Add project state support active/finished
  Remove stats block caching
- [PR-60](https://github.com/itk-dev/ai-screening/pull/60)
  Project track configuration
- [PR-59](https://github.com/itk-dev/ai-screening/pull/59)
  Add tailwind classes to style user image
- [PR-58](https://github.com/itk-dev/ai-screening/pull/58)
  Added theming for messages
- [PR-55](https://github.com/itk-dev/ai-screening/pull/55)
  Add formAlter and submitGroupsForm to handle group stuff in edit project
- [PR-53](https://github.com/itk-dev/ai-screening/pull/53)
  Changed views display and themed pager
- [PR-50](https://github.com/itk-dev/ai-screening/pull/50)
  Add status and evaluation colors
- [PR-49](https://github.com/itk-dev/ai-screening/pull/49)
  Proper cache invalidation
- [PR-48](https://github.com/itk-dev/ai-screening/pull/48)
  Access checks in Twig
- [PR-47](https://github.com/itk-dev/ai-screening/pull/47)
  User pages theming
- [PR-46](https://github.com/itk-dev/ai-screening/pull/46)
  2991: Added breadcrumb trails
- [PR-45](https://github.com/itk-dev/ai-screening/pull/45)
  Added webform progress styling/theming
- [PR-40](https://github.com/itk-dev/ai-screening/pull/40)
  Add [field group](https://www.drupal.org/project/field_group) module
  Create fieldset template (and styling in `project-styles.css`)
  Hide html-editor help text
  Remove published from project view
  Add breadcrumb twig
  Add clean: false to GA to keep site files generated by site install
- [PR-39](https://github.com/itk-dev/ai-screening/pull/39)
  Added Playwright tests
- [PR-42](https://github.com/itk-dev/ai-screening/pull/42)
  Added theming for project track.
  Added Enum for Evaluation values.
  Opdated status Enum
  Updated form for project track
- [PR-41](https://github.com/itk-dev/ai-screening/pull/41)
  Remove include of site-search
- [PR-36](https://github.com/itk-dev/ai-screening/pull/36)
  Handled empty arrays
  Update default site settings
- [PR-37](https://github.com/itk-dev/ai-screening/pull/37)
  Updated user menu
- [PR-35](https://github.com/itk-dev/ai-screening/pull/35)
  Added frontpage
  Changed project view
  Added twig function for project status display
- [PR-34](https://github.com/itk-dev/ai-screening/pull/34)
  Added Drupal update check
- [PR-33](https://github.com/itk-dev/ai-screening/pull/33)
  OIDC tweaks
- [PR-32](https://github.com/itk-dev/ai-screening/pull/32)
  2938: Use x icon for navbutton when navigation is opened
- [PR-31](https://github.com/itk-dev/ai-screening/pull/31)
  Create a base file for the title (with title and "controls")
  Changed `views-view.html.twig` to `views-view--projects.html.twig`
- [PR-30](https://github.com/itk-dev/ai-screening/pull/30)
  Tailwind classes to make the menu appear on large screens and be toggleable on small screens
- [PR-29](https://github.com/itk-dev/ai-screening/pull/29)
  2937: Entity access check updates
- [PR-28](https://github.com/itk-dev/ai-screening/pull/28)
  Add patch for missing menu active trail on views
  Add menu item for projects in view instead of as content
  Add better exposed filters
  Style projects view
- [PR-27](https://github.com/itk-dev/ai-screening/pull/27)
  Added project node template
- [PR-26](https://github.com/itk-dev/ai-screening/pull/26)
  OpenID Connect changes
- [PR-25](https://github.com/itk-dev/ai-screening/pull/25)
  Status component
- [PR-24](https://github.com/itk-dev/ai-screening/pull/24)
  Access control
- [PR-21](https://github.com/itk-dev/ai-screening/pull/21)
  Added project track tool entity
- [PR-23](https://github.com/itk-dev/ai-screening/pull/23)
  Theme header
- [PR-22](https://github.com/itk-dev/ai-screening/pull/22)
  Base elements styling
- [PR-18](https://github.com/itk-dev/ai-screening/pull/18)
  Added submission data to track
- [PR-20](https://github.com/itk-dev/ai-screening/pull/20)
  Add site branding block to navigation
  Remove field_ui from `core.extension.yml` and remove a field_ui related config file
  Add `menu_ui`, `field_ui` and `views_ui` to ignored the list of modules excluded from import/export in `settings.php`
  Style the side-menu with tailwind
  Add `description` and `authored_by` to the projects view, and remove the labels
- [PR-18](https://github.com/itk-dev/ai-screening/pull/18)
  Added submission data to track
- [PR-17](https://github.com/itk-dev/ai-screening/pull/17)
  Added fixtures
- [PR-16](https://github.com/itk-dev/ai-screening/pull/16)
  2846: Radio button cousin
- [PR-15](https://github.com/itk-dev/ai-screening/pull/15)
  Development settings
- [PR-14](https://github.com/itk-dev/ai-screening/pull/14)
  Added custom event and event handling
- [PR-4](https://github.com/itk-dev/ai-screening/pull/4)
  OpenID Connect and user settings
- [PR-13](https://github.com/itk-dev/ai-screening/pull/13)
  Projects view added
- [PR-12](https://github.com/itk-dev/ai-screening/pull/12)
  Updated theme build
- [PR-7](https://github.com/itk-dev/ai-screening/pull/7)
  Events
- [PR-9](https://github.com/itk-dev/ai-screening/pull/9)
  Fixes to theme setup
- [PR-8](https://github.com/itk-dev/ai-screening/pull/8)
  Added webform module and config
- [PR-6](https://github.com/itk-dev/ai-screening/pull/6)
  Added ai_screening_project_track module
- [PR-5](https://github.com/itk-dev/ai-screening/pull/5)
  Enable theme
  Update linter path to templates folder in `composer.json`
- [PR-3](https://github.com/itk-dev/ai-screening/pull/3)
  Deployment
- [PR-2](https://github.com/itk-dev/ai-screening/pull/2)
  Add ai_screening_project module
- [PR-1](https://github.com/itk-dev/ai-screening/pull/1)
  Setup custom drupal theme

[Keep a Changelog]: https://keepachangelog.com/en/1.1.0/
[Semantic Versioning]: https://semver.org/spec/v2.0.0.html
[Unreleased]: https://github.com/itk-dev/ai-screening/compare/0.7.0...HEAD
[0.7.0]: https://github.com/itk-dev/ai-screening/compare/0.6.4...0.7.0
[0.6.4]: https://github.com/itk-dev/ai-screening/compare/0.6.3...0.6.4
[0.6.3]: https://github.com/itk-dev/ai-screening/compare/0.6.2...0.6.3
[0.6.2]: https://github.com/itk-dev/ai-screening/compare/0.6.1...0.6.2
[0.6.1]: https://github.com/itk-dev/ai-screening/compare/0.6.0...0.6.1
[0.6.0]: https://github.com/itk-dev/ai-screening/compare/0.5.8...0.6.0
[0.5.8]: https://github.com/itk-dev/ai-screening/compare/0.5.7...0.5.8
[0.5.7]: https://github.com/itk-dev/ai-screening/compare/0.5.6...0.5.7
[0.5.6]: https://github.com/itk-dev/ai-screening/compare/0.5.5...0.5.6
[0.5.3]: https://github.com/itk-dev/ai-screening/compare/0.5.2...0.5.3
[0.5.2]: https://github.com/itk-dev/ai-screening/compare/0.5.1...0.5.2
[0.5.1]: https://github.com/itk-dev/ai-screening/compare/0.5.0...0.5.1
[0.5.0]: https://github.com/itk-dev/ai-screening/compare/0.4.0...0.5.0
[0.4.0]: https://github.com/itk-dev/ai-screening/compare/0.3.4...0.4.0
[0.1.0]: https://github.com/itk-dev/ai-screening/releases/tag/0.1.0
