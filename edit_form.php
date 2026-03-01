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
 * Form for editing custom_welcome block instances.
 *
 * @package     block_custom_welcome
 * @copyright   2026 Renzo Medina <medinast30@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_custom_welcome_edit_form extends block_edit_form {

    /**
     * Extends the configuration form for block_custom_welcome.
     *
     * @param MoodleQuickForm $mform The form being built.
     */
    protected function specific_definition($mform) {

        // Section header title.
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        // Please keep in mind that all elements defined here must start with 'config_'.
        $mform->addElement('editor',  'config_editor',  get_string('blockstring', 'block_custom_welcome'));
        $mform->setDefault('config_editor', 'default value');
        $mform->setType('config_editor', PARAM_TEXT);
        // Add a checkbox element to the form.
        $mform->addElement('advcheckbox', 'config_checkbox', get_string('blockcheckbox', 'block_custom_welcome'),get_string('blockcheckbox:message', 'block_custom_welcome'),array('group' => 1),  array(0, 1));
        $mform->setDefault('config_checkbox', 1);
        // Add a checkbox element to the form to show or hide the date in the block.
        $mform->addElement('advcheckbox',  'config_ratingtime',  get_string('ratingtime', 'block_custom_welcome'),  get_string('ratingtime:message', 'block_custom_welcome'), array('group' => 1),  array(0, 1));
        $mform->setDefault('config_ratingtime', 1);
    }
}
