# Slightly Colored Backend

Adds two colored themes to the icons of the TYPO3 backend modules and the loading bar in the backend. An administrator can set a theme as the default; users can choose between the standard TYPO3 theme and the two coloured themes (or they can stick with or select the admin’s suggestion).

## Requirements

- TYPO3 14

## Installation
Composer:

```bash
composer require awit/slightlycoloredbackend
```

TER: `slightlycoloredbackend`

## Configuration

An administrator can set the initial style in **System → Settings → Extension Configuration → Slightly Colored Backend**. The global default is **Standard**.

Each user can override it in **User settings → Backend appearance**. **Use global default** follows the administrator's choice, including future changes to it.

| Style | Appearance |
| --- | --- |
| `Standard` | The unmodified TYPO3 14 module icons and loading bar. |
| `Light colored` | Color accents are added to the module icons used since TYPO3 14. The loading bar has a gray track and an orange moving section. |
| `Colored` | Module icons appear as white logos on colored square backgrounds, similar to older TYPO3 versions. The loading bar has an orange track and a gray moving section. |

Reload the backend after changing the style.

## To do
Add even more icons, e.g., for extensions, as needed

## License
GPL-2.0-or-later. See [LICENSE](LICENSE).

## Author
Andreas Werner — [AWIT](https://awit.biz)
