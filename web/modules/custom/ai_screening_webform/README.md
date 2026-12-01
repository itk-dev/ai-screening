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

## Translations

This module enables editing of _webforms_ and _webform elements_ and internally we use those terms. However, the end
users may use other terms and therefore we use translations with a context, `ai_screening_webform`, to make it possible
to translate "webform", say, to something other than "webformular" in the context of this module.

> [!WARNING]
> It turns out that our current translation setup does out handle contexts! We may add
> <https://github.com/itk-dev/drupal_translation_extractor/> the the mix to handle them.
