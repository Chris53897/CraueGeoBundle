<?php

namespace Craue\GeoBundle\Tests\Doctrine\Query\Mysql;

use Craue\GeoBundle\Tests\IntegrationTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * @author Christian Raue <christian.raue@gmail.com>
 * @copyright 2011-2022 Christian Raue
 * @license http://opensource.org/licenses/mit-license.php MIT License
 */
#[Group('integration')]
class GeoDistanceByPostalCodeTest extends IntegrationTestCase {

	#[DataProvider('getPlatformConfigs')]
	public function testNoResults($platform, $config, $requiredExtension): void
    {
		$this->initClient($requiredExtension, ['environment' => $platform, 'config' => $config]);

		$result = $this->getPoisPerGeoDistanceByPostalCode('DE', '10551');

		$this->assertCount(0, $result);
	}

	#[DataProvider('getPlatformConfigs')]
	public function testDistance($platform, $config, $requiredExtension): void
    {
		$this->initClient($requiredExtension, ['environment' => $platform, 'config' => $config]);

		$this->persistGeoPostalCode('DE', '14473', 52.392759, 13.065135);
		$this->persistGeoPostalCode('DE', '10551', 52.525011, 13.369438);

		$result = $this->getPoisPerGeoDistanceByPostalCode('DE', '10551');

		$this->assertCount(2, $result);
		$this->assertEqualsWithDelta(0, $result[0]['distance'], 1e-9);
		$this->assertEqualsWithDelta(25.3249809334535, $result[1]['distance'], 1e-9);
	}

	#[DataProvider('getPlatformConfigs')]
	public function testUnknownPostalCode_withRadius($platform, $config, $requiredExtension): void
    {
		$this->initClient($requiredExtension, ['environment' => $platform, 'config' => $config]);

		$this->persistGeoPostalCode('DE', '14473', 52.392759, 13.065135);
		$this->persistGeoPostalCode('DE', '10551', 52.525011, 13.369438);

		$result = $this->getPoisPerGeoDistanceByPostalCode('DE', '20099', 1000.1);

		$this->assertCount(0, $result);
	}

	#[DataProvider('getPlatformConfigs')]
	public function testUnknownPostalCode_withoutRadius($platform, $config, $requiredExtension): void
    {
		$this->initClient($requiredExtension, ['environment' => $platform, 'config' => $config]);

		$this->persistGeoPostalCode('DE', '14473', 52.392759, 13.065135);
		$this->persistGeoPostalCode('DE', '10551', 52.525011, 13.369438);

		$result = $this->getPoisPerGeoDistanceByPostalCode('DE', '20099');

		$this->assertCount(2, $result);
		$this->assertNull($result[0]['distance']);
		$this->assertNull($result[1]['distance']);
	}

}
