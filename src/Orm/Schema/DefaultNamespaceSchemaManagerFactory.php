<?php

namespace BackSystem\Base\Orm\Schema;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Schema\AbstractSchemaManager;
use Doctrine\DBAL\Schema\SchemaManagerFactory;

final class DefaultNamespaceSchemaManagerFactory implements SchemaManagerFactory
{
    public function __construct(
        private readonly SchemaManagerFactory $inner,
    ) {
    }

    /**
     * @return AbstractSchemaManager<AbstractPlatform>
     */
    public function createSchemaManager(Connection $connection): AbstractSchemaManager
    {
        $platform = $connection->getDatabasePlatform();

        if ($platform instanceof AbstractMySQLPlatform) {
            return new DefaultNamespaceMySQLSchemaManager($connection, $platform);
        }

        return $this->inner->createSchemaManager($connection);
    }
}
