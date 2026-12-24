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

namespace local_coursedynamicrules\local;

/**
 * The one place that talks to the Datacurso AI provider's plugin state.
 *
 * The provider class `\aiprovider_datacurso\local\plugin_settings` exists only from provider 1.7.0
 * (version 2026110400). A site that updated this plugin while keeping an older provider must keep
 * working: without the class the plugin counts as not enabled, so the navigation entry, the
 * observers and the tasks skip, and the pages refuse with a notice telling an administrator to
 * update the provider. No other plugin code names the provider class.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider_dependency {
    /** @var string This plugin's component, the key of its state in the provider. */
    private const COMPONENT = 'local_coursedynamicrules';

    /** @var string Provider class introduced in aiprovider_datacurso 1.7.0. */
    private const SETTINGS_CLASS = '\\aiprovider_datacurso\\local\\plugin_settings';

    /** @var bool|null Forced answer of omits_identity_fields() for unit tests; null asks the provider. */
    private static ?bool $omissionoverride = null;

    /** @var string|null Forced signer class for unit tests; null uses the provider's. */
    private static ?string $signeroverride = null;

    /** @var bool|null Forced availability for unit tests; null detects the real provider. */
    private static ?bool $availableoverride = null;

    /**
     * Whether the installed provider has the plugin state API (provider 1.7.0 or later).
     *
     * @return bool
     */
    public static function is_available(): bool {
        if (self::$availableoverride !== null) {
            return self::$availableoverride;
        }
        return class_exists(self::SETTINGS_CLASS)
            && method_exists(self::SETTINGS_CLASS, 'is_enabled')
            && method_exists(self::SETTINGS_CLASS, 'require_enabled');
    }

    /**
     * Whether the plugin is enabled in the provider; false when the provider is too old to say.
     *
     * On Workplace the provider keeps the state per tenant; local\tenant_context decides which tenant asks.
     *
     * @param int|null $tenantid Tenant to check; null checks the tenant of the current user.
     * @return bool
     */
    public static function is_enabled(?int $tenantid = null): bool {
        if (!self::is_available()) {
            return false;
        }
        $settings = self::SETTINGS_CLASS;
        return $settings::is_enabled(self::COMPONENT, $tenantid);
    }

    /**
     * Why a task must not run, as the line it prints, or null when it may run.
     *
     * @return string|null The skip line for an older provider or a disabled plugin; null when enabled.
     */
    public static function task_skip_reason(): ?string {
        if (!self::is_available()) {
            return get_string('task_skipped_providerupdaterequired', self::COMPONENT);
        }
        if (!self::is_enabled()) {
            return get_string('task_skipped_plugindisabled', self::COMPONENT);
        }
        return null;
    }

    /**
     * Stop the request unless the plugin is enabled in an up-to-date provider.
     *
     * With an older provider a site administrator is told to update it, with a link to the plugins
     * overview; anyone else gets a generic notice. Otherwise the provider decides, as before.
     *
     * @return void
     * @throws \moodle_exception providerupdaterequired_admin or providerupdaterequired with an older
     *     provider; plugindisabled_admin or plugindisabled (aiprovider_datacurso) when disabled.
     */
    public static function require_enabled(): void {
        if (self::is_available()) {
            $settings = self::SETTINGS_CLASS;
            $settings::require_enabled(self::COMPONENT);
            return;
        }
        if (has_capability('moodle/site:config', \context_system::instance())) {
            $url = new \moodle_url('/admin/plugins.php');
            throw new \moodle_exception('providerupdaterequired_admin', 'local_coursedynamicrules', $url);
        }
        throw new \moodle_exception('providerupdaterequired', 'local_coursedynamicrules');
    }

    /**
     * The site-scoped pseudonym the Datacurso services know a user by.
     *
     * It is the value the provider puts in every request of the suite, so the Moodle id of the user is not in
     * the body this plugin builds. The class is named as a string so a provider without it does not break this file.
     *
     * @param int $userid Moodle user id.
     * @return string 32-character hexadecimal token.
     */
    public static function pseudonymise_userid(int $userid): string {
        $privacy = '\\aiprovider_datacurso\\' . 'local\\outbound_privacy';
        return $privacy::pseudonymise_userid($userid);
    }

    /**
     * Whether the installed provider leaves the site URL and the timezone out of this plugin's requests.
     *
     * A provider without that list sends both, so the privacy declaration asks this. The class is named as a
     * string so a site without the provider does not break this file.
     *
     * @return bool
     */
    public static function omits_identity_fields(): bool {
        if (self::$omissionoverride !== null) {
            return self::$omissionoverride;
        }
        $transport = '\\aiprovider_datacurso\\' . 'httpclient\\datacurso_api_base';
        if (!class_exists($transport)) {
            return false;
        }
        $omitted = (new \ReflectionClass($transport))->getConstant('OMITTED_IDENTITY_FIELDS');
        $fields = is_array($omitted) ? ($omitted[self::COMPONENT] ?? []) : [];

        return array_diff(['site_url', 'timezone'], $fields) === [];
    }

    /**
     * Force the answer of omits_identity_fields() in unit tests, to simulate an older provider.
     *
     * @param bool|null $omits Forced answer, or null to ask the provider again.
     * @return void
     * @throws \coding_exception Outside unit tests.
     */
    public static function set_identity_omission_for_testing(?bool $omits): void {
        if (!defined('PHPUNIT_TEST') || !PHPUNIT_TEST) {
            throw new \coding_exception('provider_dependency::set_identity_omission_for_testing() is only for unit tests');
        }
        self::$omissionoverride = $omits;
    }

    /**
     * The signature header lines of a request this plugin sends with its own HTTP client.
     *
     * The same signature as the one of the provider client, made for this component. A provider without the
     * signer (request_signer::header_lines()) gives none, and the request travels unsigned as before. The class
     * is named as a string so such a provider does not break this file.
     *
     * @param string $method HTTP method.
     * @param string $url Full URL that is called.
     * @return string[] Header lines (`Name: value`) to add to the request, possibly none.
     */
    public static function signature_header_lines(string $method, string $url): array {
        $signer = self::$signeroverride ?? '\\aiprovider_datacurso\\' . 'local\\request_signer';
        if (!class_exists($signer) || !method_exists($signer, 'header_lines')) {
            return [];
        }
        // On Workplace every tenant can have its own licence, so the provider is asked for the one of the current user,
        // as its client does.
        $licence = '\\aiprovider_datacurso\\' . 'local\\site_licence';
        $licensekey = class_exists($licence) ? (string) $licence::get() : '';

        // No body, no user in it and no credit limit headers.
        return $signer::header_lines($licensekey, self::COMPONENT, $method, $url, '', '', []);
    }

    /**
     * Force the signer class in unit tests, to simulate a provider that cannot sign.
     *
     * @param string|null $class Forced class name, or null to use the provider's again.
     * @return void
     * @throws \coding_exception Outside unit tests.
     */
    public static function set_signer_class_for_testing(?string $class): void {
        if (!defined('PHPUNIT_TEST') || !PHPUNIT_TEST) {
            throw new \coding_exception('provider_dependency::set_signer_class_for_testing() is only for unit tests');
        }
        self::$signeroverride = $class;
    }

    /**
     * Force the provider availability in unit tests, to simulate a provider older than 1.7.0.
     *
     * @param bool|null $available Forced value, or null to detect the real provider again.
     * @return void
     * @throws \coding_exception Outside unit tests.
     */
    public static function set_available_for_testing(?bool $available): void {
        if (!defined('PHPUNIT_TEST') || !PHPUNIT_TEST) {
            throw new \coding_exception('provider_dependency::set_available_for_testing() is only for unit tests');
        }
        self::$availableoverride = $available;
    }
}
