<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use App\Controller\HomeAction;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

#[CoversClass(HomeAction::class)]
final class HomeActionTest extends WebTestCase
{
    public function testTheReadmeIsShownWithoutItsBadges(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main h1', 'WebSymfony');
        self::assertSelectorExists('main h1 + h2#about-', 'The first section follows the title, with no empty paragraph.');
        self::assertSelectorNotExists('main img');
        self::assertSelectorExists('main a[href="https://symfony.com/8"]', 'The links of the text stay.');
    }
}
