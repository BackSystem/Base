<?php

namespace BackSystem\Base\Orm\Schema;

use Doctrine\DBAL\Schema\MySQLSchemaManager;
use Doctrine\DBAL\Schema\Name\Identifier;
use Doctrine\DBAL\Schema\Name\OptionallyQualifiedName;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Schema\SchemaConfig;

final class DefaultNamespaceMySQLSchemaManager extends MySQLSchemaManager
{
    public function createSchemaConfig(): SchemaConfig
    {
        $config = parent::createSchemaConfig();
        $config->setName($this->connection->getDatabase());

        return $config;
    }

    public function introspectSchema(): Schema
    {
        $schema = parent::introspectSchema();
        $database = $this->connection->getDatabase();

        if (null === $database || '' === $database) {
            return $schema;
        }

        $tables = [];

        foreach ($schema->getTables() as $table) {
            $name = $table->getObjectName();

            if (null === $name->getQualifier()) {
                $table = $table->edit()
                    ->setName(new OptionallyQualifiedName(
                        $name->getUnqualifiedName(),
                        Identifier::unquoted($database),
                    ))
                    ->create();
            }

            $tables[] = $table;
        }

        return new Schema(
            $tables,
            $schema->getSequences(),
            $this->createSchemaConfig(),
        );
    }
}
