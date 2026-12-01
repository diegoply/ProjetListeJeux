<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201062030 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Empêcher un utilisateur d'ajouter deux fois le même jeu
     $this->addSql('CREATE UNIQUE INDEX unique_user_game ON wishlist_item (user_id, game_id)');
    }

public function down(Schema $schema): void
    {
        // Supprimer la contrainte d'unicité
        $this->addSql('DROP INDEX unique_user_game ON wishlist_item');
    }
}
