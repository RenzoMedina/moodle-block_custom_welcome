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
 * Block custom_welcome is defined here.
 *
 * @package     block_custom_welcome
 * @copyright   2026 Renzo Medina <medinast30@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_custom_welcome extends block_base {

    /**
     * Initializes class member variables.
     */
    public function init() {
        // Needed by Moodle to differentiate between blocks.
        $this->title = get_string('pluginname', 'block_custom_welcome');
    }

    /**
     * Returns the block contents.
     *
     * @return stdClass The block contents.
     */
    public function get_content() {

        if ($this->content !== null) {
            return $this->content;
        }

        if (empty($this->instance)) {
            $this->content = '';
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->items = [];
        $this->content->icons = [];
        $this->content->footer = '';

        if (!empty($this->config->text)) {
            $this->content->text = $this->config->text;
        } else {
            // Obtiene el nombre del usuario y un mensaje de bienvenida basado en la hora del día.
            global $USER, $OUTPUT;
            // obtiene la hora actual del sistema para determinar el mensaje de bienvenida adecuado
            $day = \core\di::get(\core\clock::class)->time();
            //Obtiene la fecha actual del sistema para mostrarla en el bloque
            $datetoday = userdate($day, get_string('strftimedaydate', 'langconfig'));
            //formatea la hora para mostrar un mensaje de bienvenida adecuado según la hora del día
            $today = usergetdate($day);
            $istoday = $today['hours'] < 12 ? get_string('good_morning', 'block_custom_welcome') : ($today['hours'] < 18 ? get_string('good_afternoon', 'block_custom_welcome') : get_string('good_evening', 'block_custom_welcome'));
            // Si el usuario ha personalizado el mensaje de bienvenida, se utiliza ese mensaje. De lo contrario, se muestra un mensaje predeterminado.
            $message  = $this->config->editor['text'] ? $this->config->editor['text'] : "Tu esfuerzo suma, tu curiosidad guía. Moodle está aquí para acompañarte en tu viaje";
            // Verifica si las opciones de mostrar la fecha y el mensaje personalizado están habilitadas en la configuración del bloque.
            $truedate = isset($this->config->ratingtime) ? !empty($this->config->ratingtime) : true;
            $truephrase = isset($this->config->checkbox) ? !empty($this->config->checkbox) : true;
            $data = [
                // Verifica si el usuario ha iniciado sesión y obtiene su nombre para personalizar el mensaje de bienvenida.
                'has_user' => !empty($USER->id),
                // Obteniendo el nombre del usuario para personalizar el mensaje de bienvenida.
                'user_name' => $USER->firstname,
                'message' => $istoday,
                'phrase' => $truephrase ? $message : '',
                'date_now' => $truedate ? $datetoday : '',
            ];
            $this->content->text = $OUTPUT->render_from_template("block_custom_welcome/main", $data);
        }

        return $this->content;
    }

    /**
     * Defines configuration data.
     *
     * The function is called immediately after init().
     */
    public function specialization() {

        // Load user defined title and make sure it's never empty.
        if (empty($this->config->title)) {
            $this->title = get_string('pluginname', 'block_custom_welcome');
        } else {
            $this->title = $this->config->title;
        }
    }

    /**
     * Enables global configuration of the block in settings.php.
     *
     * @return bool True if the global configuration is enabled.
     */
    public function has_config() {
        return true;
    }

    /**
     * Sets the applicable formats for the block.
     *
     * @return string[] Array of pages and permissions.
     */
    public function applicable_formats() {
        return [
            "my" => true,
            "course-view" => true,
        ];
    }
    
    /**
     * Summary of _self_test
     * @return bool
     */
    function _self_test() {
        return true;
    }
   
    /**
     * Summary of hide_header
     * @return bool
     */
    public function hide_header() {
        return true;
    }

    /**
     * Summary of instance_allow_config
     * @return bool
     */
    public function instance_allow_config() {
        return true;
    }
}
