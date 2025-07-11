<!--
SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund

SPDX-License-Identifier: GPL-3.0-or-later
-->

<!-- PROJECT SHIELDS -->
# GSB&nbsp;11 Extension gsb_public_frontend

[![TYPO3 13][typo3-image]][typo3-url]

## About

The extension `gsb_public_frontend` contains the assets for building a website with Government Side Builder&nbsp;11.

> Note: If you have installed `gsb_frontend`, the combination of `EXT:gsb_public_frontend` and `EXT:gsb_private_frontend` is a direct replacement. See the documentation in this [README.md](#upgrading-from-extgsb_frontend)

It is part of the Government Side Builder&nbsp;11.

[Learn more about the GSB&nbsp;11][gsb11-readme-url].

## Installation

The best way to install this extension is to start with the [GSB Sitepackage Kickstarter][kickstarter-url] extension.

## Quick installation without GSB Sitepackage Kickstarter

In a composer-based TYPO3 installation you can install the extension `EXT:gsb_public_frontend` via composer:

```sh
composer require itzbund/gsb-public-frontend
```

In TYPO3 installations above version 11.5 the extension will be automatically installed. You do not have to activate it manually.

## Upgrading from `EXT:gsb_frontend`

There is no configuration needed for `EXT:gsb_private_frontend` once it is installed, but the static Typoscript template of `EXT:gsb_public_frontend` has to be added. This can be done by running the upgarde wizard provided by `EXT:gsb_public_frontend`,
or by adding the static typoscript template for `EXT:gsb_public_frontend` in the all places where the static typoscript template for `EXT:gsb_frontend` was added.

On the command line you can upgrade via `vendor/bin/typo3 upgrade:run gsbpublicfrontend_verifyConfigurationWizard` (on standard composer based installations. Otherwise: depending on your project structure).

See the [official documentation for upgrade wizards][typo3-upgrade-wizard] for other options.

## Usage

Check and start with the [GSB Sitepackage Kickstarter][kickstarter-url]. There you get more information.

## Contribute

As with TYPO3, we encourage you to join the project by submitting changes. Development of the GSB&nbsp;11 happens mainly in the GSB&nbsp;11 TYPO3 extension repositories.

To get started, have a look at our [detailed contribution walkthrough][contribution-url].

<!-- MARKDOWN LINKS & IMAGES -->
<!-- https://www.markdownguide.org/basic-syntax/#reference-style-links -->
[gsb11-readme-url]: https://gitlab.opencode.de/bmi/government-site-builder-11/extensions
[kickstarter-url]: https://gitlab.opencode.de/bmi/government-site-builder-11/extensions/gsb-sitepackage-kickstarter
[contribution-url]: https://git.gsb-itzbund.de/gsb11/extensions/gitlab-profile/-/blob/main/CONTRIBUTING.md
[typo3-image]: https://img.shields.io/badge/TYPO3-13-orange.svg
[typo3-url]: https://get.typo3.org/version/13
[typo3-upgrade-wizard]: https://docs.typo3.org/m/typo3/reference-coreapi/main/en-us/Administration/Upgrade/Major/PostupgradeTasks/Index.html#run-the-upgrade-wizard
