<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261005200857 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add room_number to reservation';
    }

    public function up(Schema $schema): void
    {
        // Add as nullable first: existing rows have no room yet.
        $this->addSql('ALTER TABLE reservation ADD room_number INT DEFAULT NULL');
        // Existing reservations get 0, meaning "room unknown": new bookings require a room number > 0,
        // so these never block a real room.
        $this->addSql('UPDATE reservation SET room_number = 0');
        $this->addSql('ALTER TABLE reservation ALTER room_number SET NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE reservation DROP room_number');
    }
}
