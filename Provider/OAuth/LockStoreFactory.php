<?php

declare(strict_types=1);

namespace Oro\Bundle\ZendeskBundle\Provider\OAuth;

use Oro\Bundle\RedisConfigBundle\Factory\RedisConnectionFactory;
use Symfony\Component\Lock\PersistingStoreInterface;
use Symfony\Component\Lock\Store\StoreFactory;

/**
 * Creates the lock store for the OAuth token refresh.
 *
 * The lock store DSN falls back to ORO_REDIS_CACHE_DSN, which can have a non-boolean "cluster" parameter,
 * for example "cluster=predis" from the cluster DSN example in .env-app. Symfony 7.4.24 and newer reject
 * such a DSN, so this factory removes the parameter the same way as {@see RedisConnectionFactory} does.
 */
final class LockStoreFactory
{
    public static function createStore(#[\SensitiveParameter] string $dsn): PersistingStoreInterface
    {
        return StoreFactory::createStore(RedisConnectionFactory::removeNonBooleanClusterParameter($dsn));
    }
}
