<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings de idioma (inglês) para o plugin report_boletim.
 *
 * @package    report_boletim
 * @copyright  2026 Ginux <gisele@ginux.online>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['atividade'] = 'Activity';
$string['ausencias'] = 'Absence';
$string['boletim:configure'] = 'Configure status classification and grade display mode for the report card';
$string['boletim:view'] = 'View own consolidated report card';
$string['boletimde'] = 'Report card for {$a}';
$string['categoria'] = 'Category';
$string['changessaved'] = 'Classifications saved.';
$string['classification_absence'] = 'Absence';
$string['classification_neutral'] = 'Do not count';
$string['classification_presence'] = 'Presence';
$string['courselistmode'] = 'Which courses should appear in the report?';
$string['courselistmode_all'] = 'All enrolled courses';
$string['courselistmode_help'] = 'Choose whether the report should show all courses the student is enrolled in, or only courses that are still in progress (end date later than today, or no end date set).';
$string['courselistmode_inprogress'] = 'Only courses in progress';
$string['coursesheader'] = 'Displayed courses configuration';
$string['frequenciaporatividade'] = 'Attendance by activity';
$string['grademode'] = 'Which grades should appear in the report?';
$string['grademode_all_items']           = 'Categories, subcategories and grade items (manual and activities)';
$string['grademode_categories_all']      = 'All categories and subcategories';
$string['grademode_categories_idnumber'] = 'Only categories with idnumber';
$string['gradesheader'] = 'Grade display configuration';
$string['nota'] = 'Grade';
$string['notasporcategoria'] = 'Grades by category';
$string['pluginname'] = 'Consolidated Report Card';
$string['presencas'] = 'Presence';
$string['privacy:metadata'] = 'The Consolidated Report Card plugin only reads and aggregates data already stored by the gradebook and mod_attendance; its own database table (global attendance status classification) is an administrative configuration and holds no personal user data.';
$string['riskthreshold'] = 'Absence percentage for risk status';
$string['riskthreshold_range'] = 'Enter a value between 0 and 100.';
$string['semdados'] = 'No courses found.';
$string['sessoes'] = 'Sessions';
$string['showattendance'] = 'Show attendance information in the report card';
$string['showattendance_help'] = 'When enabled, the report card displays attendance activities, presences, absences, percentages, and attendance status indicators. When disabled, no attendance information is displayed.';
$string['situacao'] = 'Status';
$string['situacao_insuficiente'] = 'Insufficient attendance (absence at or above {$a}%)';
$string['situacao_semdados'] = 'No attendance data recorded';
$string['situacao_suficiente'] = 'Sufficient attendance (absence below {$a}%)';
$string['statusconfig'] = 'Boletim Consolidado Settings';
$string['statusheader'] = 'Global statuses';
$string['synctask'] = 'Sync Consolidated Report Card attendance statuses';
