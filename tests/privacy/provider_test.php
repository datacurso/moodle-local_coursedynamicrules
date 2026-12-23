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

namespace local_coursedynamicrules\privacy;

use core_privacy\local\metadata\collection;

/**
 * Tests for the privacy provider.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \local_coursedynamicrules\privacy\provider
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider_test extends \advanced_testcase {
    /**
     * MDL-E2E-011: the privacy registry declares the external transfer of course data to the AI service.
     *
     * The plugin declares the external transfer of course data to the Datacurso AI service.
     */
    public function test_get_metadata_declares_external_ai_transfer(): void {
        $collection = new collection('local_coursedynamicrules');

        $result = provider::get_metadata($collection);

        $this->assertInstanceOf(collection::class, $result);

        $items = $result->get_collection();
        $this->assertNotEmpty($items);

        $names = array_map(fn($item) => $item->get_name(), $items);
        $this->assertContains('datacurso_ai', $names);

        // Every declared field and summary must resolve to a real language string.
        foreach ($items as $item) {
            $this->assertNotEmpty(get_string($item->get_summary(), 'local_coursedynamicrules'));
            foreach ($item->get_privacy_fields() as $field => $identifier) {
                $this->assertNotEmpty(get_string($identifier, 'local_coursedynamicrules'));
            }
        }
    }

    /**
     * CDR-PRIV-001-R2: the site URL and timezone are declared exactly when the installed provider sends them.
     *
     * @dataProvider omission_provider
     * @param bool $omits Whether the provider leaves them out of this plugin's requests.
     * @param string[] $expected The fields declared for the AI service.
     * @return void
     */
    public function test_the_declaration_follows_what_the_installed_provider_sends(bool $omits, array $expected): void {
        \local_coursedynamicrules\local\provider_dependency::set_identity_omission_for_testing($omits);

        $fields = [];
        foreach (provider::get_metadata(new collection('local_coursedynamicrules'))->get_collection() as $item) {
            if ($item->get_name() === 'datacurso_ai') {
                $fields = $item->get_privacy_fields();
            }
        }

        $this->assertEqualsCanonicalizing($expected, array_keys($fields));
        foreach (['en', 'es', 'de', 'fr', 'id', 'pt', 'ru'] as $lang) {
            $string = [];
            include(__DIR__ . '/../../lang/' . $lang . '/local_coursedynamicrules.php');
            foreach ($fields as $field => $key) {
                if (in_array($field, ['site_id', 'site_url', 'tenant_id', 'timezone'], true)) {
                    $this->assertArrayHasKey($key, $string, "$lang: $key");
                }
            }
        }
    }

    /**
     * The two kinds of provider.
     *
     * @return array[]
     */
    public static function omission_provider(): array {
        $always = ['client_request_id', 'instructions', 'lang', 'site_id', 'tenant_id', 'userid'];

        return [
            'current provider' => [true, $always],
            'older provider' => [false, array_merge($always, ['site_url', 'timezone'])],
        ];
    }

    /**
     * The installed provider is recognised by the list of fields it leaves out for this plugin.
     *
     * @return void
     */
    public function test_the_installed_provider_is_recognised(): void {
        $class = '\\aiprovider_datacurso\\httpclient\\datacurso_api_base';
        if (!class_exists($class) || !(new \ReflectionClass($class))->hasConstant('OMITTED_IDENTITY_FIELDS')) {
            $this->markTestSkipped('This aiprovider_datacurso release still sends site_url and timezone for every plugin.');
        }

        $this->assertTrue(\local_coursedynamicrules\local\provider_dependency::omits_identity_fields());
    }

    protected function tearDown(): void {
        \local_coursedynamicrules\local\provider_dependency::set_identity_omission_for_testing(null);
        parent::tearDown();
    }

    /**
     * CDR-PRIV-001-R2: the user identifier is declared as the pseudonym that leaves the site.
     *
     * The plugin writes the real id in its payload, but aiprovider_datacurso replaces it with a stable
     * pseudonym before sending, so the declaration must not say that the id is what is sent. The context of
     * the prompt (the AI context saved in Course Creator AI) must be named too.
     *
     * @return void
     */
    public function test_the_user_identifier_is_declared_as_a_pseudonym(): void {
        $userid = get_string('privacy:metadata:datacurso_ai:userid', 'local_coursedynamicrules');
        $this->assertStringContainsString('pseudonym', $userid);
        $this->assertStringContainsString('never leaves the site', $userid);
        $this->assertStringNotContainsString('The id of the user', $userid);
        // The plugin itself builds the pseudonym; it no longer writes the real id for the transport to replace.
        $this->assertStringNotContainsString('writes the real id', $userid);
        $this->assertStringContainsString('builds', $userid);

        $instructions = get_string('privacy:metadata:datacurso_ai:instructions', 'local_coursedynamicrules');
        $this->assertStringContainsString('Course Creator AI', $instructions);
        $this->assertStringNotContainsString('still carries the user id', $instructions);
    }

    /**
     * CDR-PRIV-001-R2: the key a generated activity carries in its ID number is declared.
     *
     * The key is an HMAC of the action and the student's id (aiactivity_key), so it is personal data
     * derived from the id, stored in a core column of the course module.
     *
     * @return void
     */
    public function test_get_metadata_declares_the_generated_activity_key(): void {
        $items = provider::get_metadata(new collection('local_coursedynamicrules'))->get_collection();

        $fields = [];
        foreach ($items as $item) {
            if ($item->get_name() === 'course_modules') {
                $fields = $item->get_privacy_fields();
            }
        }

        $this->assertArrayHasKey('idnumber', $fields);
        $this->assertNotEmpty(get_string($fields['idnumber'], 'local_coursedynamicrules'));
    }

    /**
     * CDR-PRIV-001-R2: the threads recorded per student, and what the course service keeps, are declared.
     *
     * @return void
     */
    public function test_get_metadata_declares_the_remote_requests_and_what_the_service_keeps(): void {
        $items = [];
        foreach (provider::get_metadata(new collection('local_coursedynamicrules'))->get_collection() as $item) {
            $items[$item->get_name()] = $item;
        }

        $this->assertArrayHasKey('local_coursedynamicrules_aireq', $items);
        $this->assertSame(
            ['actionid', 'clientrequestid', 'cmid', 'courseid', 'erasureattempts', 'erasurefailedat', 'erasurerequested',
                'threadid', 'timecreated', 'userid'],
            $this->sorted_keys($items['local_coursedynamicrules_aireq']->get_privacy_fields())
        );

        $this->assertArrayHasKey('datacurso_course_service', $items);
        $this->assertSame(
            ['generated_activity', 'instructions', 'request_config', 'userid'],
            $this->sorted_keys($items['datacurso_course_service']->get_privacy_fields())
        );
    }

    /**
     * The keys of an array, sorted.
     *
     * @param array $fields The array.
     * @return string[]
     */
    private function sorted_keys(array $fields): array {
        $keys = array_keys($fields);
        sort($keys);

        return $keys;
    }
}
