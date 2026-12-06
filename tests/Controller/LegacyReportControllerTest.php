<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LegacyReportControllerTest extends WebTestCase
{
    public function testReportPageIsAvailable(): void
    {
        $client = static::createClient();
        $client->request('GET', '/legacy/rapport');

        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('body', "Anatomie d'une chute");
    }
}