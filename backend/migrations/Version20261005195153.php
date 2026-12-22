<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261005195153 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Replace reservation_date with a check-in/check-out stay period';
    }

    public function up(Schema $schema): void
    {
        // Add as nullable first: existing rows have no value yet.
        $this->addSql('ALTER TABLE reservation ADD check_in DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation ADD check_out DATE DEFAULT NULL');
        // Existing reservations become a one-night stay starting on their old date.
        $this->addSql('UPDATE reservation SET check_in = reservation_date::date, check_out = reservation_date::date + 1');
        $this->addSql('ALTER TABLE reservation ALTER check_in SET NOT NULL');
        $this->addSql('ALTER TABLE reservation ALTER check_out SET NOT NULL');
        $this->addSql('ALTER TABLE reservation DROP reservation_date');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE reservation ADD reservation_date TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('UPDATE reservation SET reservation_date = check_in');
        $this->addSql('ALTER TABLE reservation ALTER reservation_date SET NOT NULL');
        $this->addSql('ALTER TABLE reservation DROP check_in');
        $this->addSql('ALTER TABLE reservation DROP check_out');
    }
}
