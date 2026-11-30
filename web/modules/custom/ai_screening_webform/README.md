# AI Screening webform

This module (`ai_screening_webform`) implements a simple form to allow users with the Question editor role to edit
select fields on webform elements.

## Permissions and roles

A number of permissions (cf. [ai_screening_webform.permissions.yml](./ai_screening_webform.permissions.yml)) are used to
control if a user can edit fields and what fields are editable:

| Permission                             | Machine name                             | Description                            |
|----------------------------------------|------------------------------------------|----------------------------------------|
| Administer webform elements            | `administer webform elements`            | Required to be able to edit any fields |
| Administer webform element title       | `administer webform element title`       | Required to edit "title"               |
| Administer webform element description | `administer webform element description` | Required to edit "description"         |
| Administer webform element help title  | `administer webform element help_title`  | Required to edit "help title"          |
| Administer webform element help        | `administer webform element help`        | Required to edit "help"                |

The role Question editor (`question_editor`) has been granted the permissions

* Administer webform elements
* Administer webform element title
* Administer webform element help

(we do currently not use "description" and "help title" on any webforms.)

## Editing a webform element

A form, [WebformElementForm](./src/Form/WebformElementForm.php), on `/admin/ai-screening/webform/{webform}/{element}` is
used to edit an element on a specific form.
