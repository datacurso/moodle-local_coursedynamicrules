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

namespace local_coursedynamicrules\action\createaiactivity;

use local_coursedynamicrules\local\provider_dependency;

/**
 * The read of the generation progress stream is signed like every other request to the service.
 *
 * The action reads the stream with its own cURL client, so the provider's transport does not sign it.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \local_coursedynamicrules\action\createaiactivity\createaiactivity_action
 * @covers     \local_coursedynamicrules\local\provider_dependency
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class activity_stream_signature_test extends \advanced_testcase {
    /** @var string Stream URL; nothing is ever sent there. */
    private const URL = 'https://ai.example.test/api/v1/activity/stream/thread-1';

    protected function tearDown(): void {
        provider_dependency::set_signer_class_for_testing(null);
        parent::tearDown();
    }

    /**
     * The GET carries the signature of the site, for this plugin.
     *
     * @return void
     */
    public function test_the_stream_read_is_signed(): void {
        $signer = '\\aiprovider_datacurso\\local\\request_signer';
        if (!class_exists($signer) || !method_exists($signer, 'header_lines')) {
            $this->markTestSkipped('This aiprovider_datacurso release cannot sign requests.');
        }
        $this->resetAfterTest(true);
        (new \core_ai\manager($GLOBALS['DB']))->create_provider_instance(
            classname: \aiprovider_datacurso\provider::class,
            name: 'stream signature',
            enabled: true,
            config: ['licensekey' => 'test-licence-key'],
        );
        set_config(\aiprovider_datacurso\local\site_config_secret::SECRET, str_repeat('a', 64), 'aiprovider_datacurso');

        [$headers, $url] = $this->read_stream();

        $this->assertSame(self::URL, $url);
        $this->assertContains('Accept: text/event-stream', $headers);
        $this->assertCount(1, preg_grep('/^X-Datacurso-Token: \S+$/', $headers));
        $this->assertContains('X-Plugin-Name: local_coursedynamicrules', $headers);
    }

    /**
     * The signed headers are not replayed to another address: the read follows no redirect.
     *
     * @return void
     */
    public function test_the_stream_read_follows_no_redirect(): void {
        $this->resetAfterTest(true);

        [, , $options] = $this->read_stream();

        $this->assertArrayHasKey('CURLOPT_FOLLOWLOCATION', $options);
        $this->assertEmpty($options['CURLOPT_FOLLOWLOCATION']);
        $this->assertSame(0, $options['CURLOPT_MAXREDIRS'] ?? null);
    }

    /**
     * With a provider that has no signer the stream is still read, unsigned.
     *
     * @return void
     */
    public function test_the_stream_is_read_unsigned_without_a_signer(): void {
        $this->resetAfterTest(true);
        provider_dependency::set_signer_class_for_testing('\\local_coursedynamicrules\\missing_signer');

        [$headers, $url] = $this->read_stream();

        $this->assertSame(self::URL, $url);
        $this->assertSame(['Accept: text/event-stream'], $headers);
    }

    /**
     * Read the stream through an action whose cURL client only records the request.
     *
     * @return array [string[] request headers, string url, array cURL options]
     */
    private function read_stream(): array {
        $record = (object) ['id' => 1, 'ruleid' => 1, 'actiontype' => 'createaiactivity', 'params' => '{}'];
        $course = $this->getDataGenerator()->create_course();
        $action = new class ($record, $course->id) extends createaiactivity_action {
            /** @var array Headers, URL and options of the recorded request. */
            public array $sent = [[], '', []];

            /**
             * A cURL client that records the request instead of sending it.
             *
             * @return \curl
             */
            protected function get_stream_curl(): \curl {
                return new class ($this->sent) extends \curl {
                    /** @var array Where the request is recorded. */
                    private array $sent;

                    /**
                     * Constructor.
                     *
                     * @param array $sent Where the request is recorded.
                     */
                    public function __construct(array &$sent) {
                        parent::__construct();
                        $this->sent = &$sent;
                    }

                    /**
                     * Record the options.
                     *
                     * @param array $options The cURL options.
                     * @return void
                     */
                    public function setopt($options = []) {
                        if (isset($options['CURLOPT_HTTPHEADER'])) {
                            $this->sent[0] = $options['CURLOPT_HTTPHEADER'];
                        }
                        $this->sent[2] = array_merge($this->sent[2], $options);
                    }

                    /**
                     * Record the URL.
                     *
                     * @param string $url The URL.
                     * @param array $params The query parameters.
                     * @param array $options The cURL options.
                     * @return string
                     */
                    public function get($url, $params = [], $options = []) {
                        $this->sent[1] = $url;
                        return '';
                    }
                };
            }

            /**
             * Read a stream.
             *
             * @param string $url The URL.
             * @return void
             */
            public function read(string $url): void {
                $this->read_activity_stream($url);
            }
        };
        $action->read(self::URL);

        return $action->sent;
    }
}
