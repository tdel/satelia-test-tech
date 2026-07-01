<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260701162641 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__animal_score AS SELECT id, username, animalname, score FROM animal_score');
        $this->addSql('DROP TABLE animal_score');
        $this->addSql('CREATE TABLE animal_score (id CHAR(36) NOT NULL, username VARCHAR(255) NOT NULL, animalname VARCHAR(255) NOT NULL, score INTEGER NOT NULL, selected BOOLEAN NOT NULL, PRIMARY KEY (id))');
        $this->addSql('INSERT INTO animal_score (id, username, animalname, score) SELECT id, username, animalname, score FROM __temp__animal_score');
        $this->addSql('DROP TABLE __temp__animal_score');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__animal_score AS SELECT id, username, animalname, score FROM animal_score');
        $this->addSql('DROP TABLE animal_score');
        $this->addSql('CREATE TABLE animal_score (id CHAR(36) NOT NULL, username VARCHAR(255) NOT NULL, animalname VARCHAR(255) NOT NULL, score INTEGER NOT NULL, PRIMARY KEY (id))');
        $this->addSql('INSERT INTO animal_score (id, username, animalname, score) SELECT id, username, animalname, score FROM __temp__animal_score');
        $this->addSql('DROP TABLE __temp__animal_score');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_136AEEA5F85E0677 ON animal_score (username)');
    }
}
