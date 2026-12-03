<?php

declare(strict_types=1);

namespace Oro\Bundle\ZendeskBundle\Tests\Unit\Provider\OAuth;

use Oro\Bundle\ZendeskBundle\Provider\OAuth\LockStoreFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Lock\Store\FlockStore;
use Symfony\Component\Lock\Store\RedisStore;

final class LockStoreFactoryTest extends TestCase
{
    public function testCreateStoreForRedisDsnWithNonBooleanClusterParameter(): void
    {
        self::assertInstanceOf(
            RedisStore::class,
            LockStoreFactory::createStore('redis://127.0.0.1:6379?dbindex=1&cluster=predis')
        );
    }

    public function testCreateStoreForFlockDsn(): void
    {
        self::assertInstanceOf(FlockStore::class, LockStoreFactory::createStore('flock'));
    }
}
