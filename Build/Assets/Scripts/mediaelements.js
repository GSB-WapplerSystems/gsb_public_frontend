// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

// mediaelements.js

/**
 * Including javascript parts from packages
 */
import 'mediaelement/build/mediaelement-and-player.js';
import 'mediaelement/build/lang/de.js';

/**
 * Import A11Y plugin (JS + CSS)
 */
import './mediaelement/plugins/a11y/a11y.js';
import './mediaelement/plugins/a11y/a11y-i18n.js';
import './mediaelement/plugins/a11y/a11y.css';

/**
 * Including own javascript parts
 */
import './code/mediaelements.js';

/**
 * Include stylesheet parts from packages
 */
import 'mediaelement/src/css/mediaelementplayer.css';
import '../Scss/mediaelements.scss';
