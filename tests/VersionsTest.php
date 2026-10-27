<?php

declare(strict_types=1);

namespace Reactor\Tests;

use PHPUnit\Framework\TestCase;
use Reactor_Post_Types_Taxonomies_Versions;

require_once dirname(__DIR__) . '/src/class-reactor-post-types-taxonomies-versions.php';

final class VersionsTest extends TestCase
{
    public function testInitializesLatestRegisteredVersion(): void
    {
        $initialized = array();
        $versions = Reactor_Post_Types_Taxonomies_Versions::instance();

        foreach (array('1.2.0', '1.10.0', '1.9.3') as $version) {
            $versions->register($version, function () use ($version, &$initialized) {
                $initialized[] = $version;
            });
        }

        Reactor_Post_Types_Taxonomies_Versions::initialize_latest_version();

        $this->assertSame(array('1.10.0'), $initialized);
    }
}
