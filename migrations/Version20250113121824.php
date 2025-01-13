<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250113121824 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'delete image_id';
    }

    // src/Migrations/VersionXXXXX.php
    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_IMAGE_ID');
        $this->addSql('ALTER TABLE book DROP COLUMN image_id');
    }
}
