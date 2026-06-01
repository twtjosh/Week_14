<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testHomePage(): void
    {
        $result = $this->get('/');
        $result->assertStatus(200);
    }
}
