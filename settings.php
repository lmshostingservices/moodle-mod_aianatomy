<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Admin settings for mod_aianatomy.
 *
 * @package    mod_aianatomy
 * @copyright  2026 LMS Hosting Services
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    // Access is managed here; reading settings never buys access or verifies credentials remotely.
    $unlockstate = \mod_aianatomy\local\unlock::state();
    $actionurl = new moodle_url('/mod/aianatomy/activation.php');
    $settingsurl = new moodle_url('/admin/settings.php', ['section' => 'modsettingaianatomy']);
    $access = s(
        get_string(
            'act_settings_status',
            'mod_aianatomy',
            get_string('act_status_' . $unlockstate['status'], 'mod_aianatomy')
        )
    );
    $access .= ' ' . html_writer::tag(
        'button',
        get_string('act_check', 'mod_aianatomy'),
        [
            'type' => 'submit', 'name' => 'action', 'value' => 'check',
            'formaction' => $actionurl->out(false), 'formmethod' => 'post', 'class' => 'btn btn-secondary btn-sm',
        ]
    );
    $access .= ' ' . html_writer::link(
        new moodle_url($settingsurl, ['unlockreview' => 1]),
        get_string('act_unlock', 'mod_aianatomy'),
        ['class' => 'btn btn-secondary btn-sm']
    );
    if (optional_param('unlockreview', 0, PARAM_BOOL)) {
        // Only an explicit review performs the free remote check. Confirmation is bound to the live ZIP and price.
        $review = \mod_aianatomy\local\unlock::review();
        if ($review['canbuy'] && $review['release']['price'] === 50) {
            $release = $review['release'];
            $access .= html_writer::tag(
                'p',
                s(
                    get_string(
                        'act_confirm',
                        'mod_aianatomy',
                        (object)[
                            'price' => 50,
                            'balance' => !empty($review['state']['unlimited'])
                                ? get_string('act_balance_unlimited', 'mod_aianatomy')
                                : ($review['state']['credits'] ?? get_string('act_balance_unknown', 'mod_aianatomy')),
                            'release' => $release['version'] . ', SHA-256 ' . $release['sha'],
                        ]
                    )
                )
            );
            foreach (['confirm' => 1, 'expected' => 50, 'sha' => $release['sha']] as $name => $value) {
                $access .= html_writer::empty_tag(
                    'input',
                    [
                        'type' => 'hidden', 'name' => $name, 'value' => $value,
                    ]
                );
            }
            $access .= html_writer::tag(
                'button',
                get_string('act_confirmbutton', 'mod_aianatomy', 50),
                [
                    'type' => 'submit', 'name' => 'action', 'value' => 'unlock',
                    'formaction' => $actionurl->out(false), 'formmethod' => 'post', 'class' => 'btn btn-primary',
                ]
            );
        } else {
            $access .= html_writer::div(
                s(
                    get_string(
                        'act_blocked_' . ($review['blocked'] ?: 'release'),
                        'mod_aianatomy'
                    )
                ),
                'alert alert-warning'
            );
        }
    }
    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/activationheading',
            get_string('activation', 'mod_aianatomy'),
            html_writer::div($access, $unlockstate['status'] === 'unlocked' ? 'alert alert-success' : 'alert alert-info')
        )
    );

    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/aiheading',
            get_string('aisettings', 'mod_aianatomy'),
            get_string('aisettings_desc', 'mod_aianatomy')
        )
    );

    // Credentials: Central Config (local_aiconfig) first; this plugin's pair only as a complete pair.
    $source = \mod_aianatomy\local\credentials::source();
    $status = get_string('credentials_' . $source, 'mod_aianatomy');
    if (!\mod_aianatomy\local\credentials::central_installed()) {
        $status .= ' ' . get_string('credentials_nocentral', 'mod_aianatomy');
    }
    if ($source !== 'missing') {
        // Credentials being set is not the same as AI Anatomy being unlocked for this site.
        $status .= ' ' . get_string('act_notproof', 'mod_aianatomy');
    }
    $configlink = \mod_aianatomy\local\credentials::central_installed()
        ? html_writer::link(
            new moodle_url('/admin/settings.php', ['section' => 'local_aiconfig']),
            get_string('act_configurecentral', 'mod_aianatomy')
        ) : '';
    // Bring your own AI: say which parts run on the site's own AI.
    $ownai = '';
    foreach (['text', 'voice'] as $service) {
        if (\mod_aianatomy\byok::uses($service)) {
            $ownai .= html_writer::div(
                html_writer::tag('i', '', ['class' => 'fa fa-microchip me-2', 'aria-hidden' => 'true']) .
                    s(get_string('byok_settings_' . $service, 'mod_aianatomy')),
                'alert alert-success d-flex align-items-center py-2'
            );
        }
    }
    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/credentialstatus',
            get_string('credentials', 'mod_aianatomy'),
            $ownai . html_writer::div(
                s($status) . ' ' . $configlink,
                $source === 'missing' && !$ownai ? 'alert alert-warning' : 'alert alert-info'
            )
        )
    );
    // The LMS Labs endpoints are built in (see \mod_aianatomy\local\ai\endpoints); shown here for information.
    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/endpoints',
            get_string('lmslabs_endpoints', 'mod_aianatomy'),
            get_string(
                'lmslabs_endpoints_desc',
                'mod_aianatomy',
                (object)[
                    'text' => s(\mod_aianatomy\local\ai\endpoints::text()),
                    'speech' => s(\mod_aianatomy\local\ai\endpoints::speech()),
                ]
            )
        )
    );
    $settings->add(
        new admin_setting_configcheckbox(
            'mod_aianatomy/lmslabs_useown',
            get_string('lmslabs_useown', 'mod_aianatomy'),
            get_string('lmslabs_useown_desc', 'mod_aianatomy'),
            0
        )
    );
    $settings->add(
        new admin_setting_configtext(
            'mod_aianatomy/lmslabs_siteid',
            get_string('lmslabs_siteid', 'mod_aianatomy'),
            get_string('lmslabs_siteid_desc', 'mod_aianatomy'),
            '',
            PARAM_TEXT,
            30
        )
    );
    $settings->add(
        new admin_setting_configpasswordunmask(
            'mod_aianatomy/lmslabs_apikey',
            get_string('lmslabs_apikey', 'mod_aianatomy'),
            get_string('lmslabs_apikey_desc', 'mod_aianatomy'),
            ''
        )
    );
    $settings->add(
        new admin_setting_configtext(
            'mod_aianatomy/lmslabs_timeout',
            get_string('lmslabs_timeout', 'mod_aianatomy'),
            '',
            100,
            PARAM_INT,
            6
        )
    );

    // Voiceover: LMS Labs text to speech (Chirp 3 HD voices), paid with LMS Labs AI credits.
    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/voiceheading',
            get_string('voicesettings', 'mod_aianatomy'),
            get_string('voicesettings_desc', 'mod_aianatomy')
        )
    );
    // Voice catalogue status (which of the eight voices LMS Labs offers for how many languages).
    $caps = \mod_aianatomy\local\ai\tts_lmslabs::capabilities();
    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/voicecatalogue',
            get_string('voicecatalogue', 'mod_aianatomy'),
            html_writer::div(
                s(
                    $caps === null ? get_string('voicecatalogue_unknown', 'mod_aianatomy')
                    : get_string('voicecatalogue_known', 'mod_aianatomy', count($caps))
                ),
                'alert alert-info'
            )
        )
    );
    $settings->add(
        new admin_setting_configcheckbox(
            'mod_aianatomy/lmslabs_tts_studentgenerate',
            get_string('lmslabs_tts_studentgenerate', 'mod_aianatomy'),
            get_string('lmslabs_tts_studentgenerate_desc', 'mod_aianatomy'),
            1
        )
    );

    $settings->add(
        new admin_setting_heading(
            'mod_aianatomy/defaultsheading',
            get_string('defaults', 'mod_aianatomy'),
            ''
        )
    );
    $settings->add(
        new admin_setting_configcheckbox(
            'mod_aianatomy/defaultsounds',
            get_string('defaultsounds', 'mod_aianatomy'),
            get_string('defaultsounds_desc', 'mod_aianatomy'),
            1
        )
    );
}
