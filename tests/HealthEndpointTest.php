<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class HealthEndpointTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testHealthEndpointReturnsMinimalStatus(): void
    {
        $result   = $this->get('/health');
        $response = $result->response();

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(
            [
                'status' => 'ok',
                'app'    => 'CMS LT',
            ],
            json_decode($response->getJSON(), true, 512, JSON_THROW_ON_ERROR)
        );
    }
}
