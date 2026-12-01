<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201143145 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE absence_types (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(50) NOT NULL, description VARCHAR(255) NOT NULL, deducts_balance TINYINT NOT NULL, is_active TINYINT NOT NULL, UNIQUE INDEX UNIQ_39F7162BEA750E8 (label), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE absences (id INT AUTO_INCREMENT NOT NULL, start_date DATE NOT NULL, end_date DATE NOT NULL, working_days INT NOT NULL, comment VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, user_id INT NOT NULL, absence_type_id INT NOT NULL, INDEX IDX_F9C0EFFFA76ED395 (user_id), INDEX IDX_F9C0EFFFCCAA91B (absence_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE balances (id INT AUTO_INCREMENT NOT NULL, year INT NOT NULL, allocated_days INT NOT NULL, user_id INT NOT NULL, absence_type_id INT NOT NULL, UNIQUE INDEX UNIQ_BALANCE_USER_TYPE_YEAR (user_id, absence_type_id, year), INDEX IDX_41A7E40FA76ED395 (user_id), INDEX IDX_41A7E40FCCAA91B (absence_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, firstname VARCHAR(50) NOT NULL, lastname VARCHAR(50) NOT NULL, is_active TINYINT NOT NULL, manager_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_USERS_EMAIL (email), INDEX IDX_1483A5E9783E3463 (manager_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE validations (id INT AUTO_INCREMENT NOT NULL, decision TINYINT NOT NULL, comment VARCHAR(255) DEFAULT NULL, validated_at DATETIME NOT NULL, absence_id INT NOT NULL, validator_id INT NOT NULL, UNIQUE INDEX UNIQ_B1122F0F2DFF238F (absence_id), INDEX IDX_B1122F0FB0644AEC (validator_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE absences ADD CONSTRAINT FK_F9C0EFFFA76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE absences ADD CONSTRAINT FK_F9C0EFFFCCAA91B FOREIGN KEY (absence_type_id) REFERENCES absence_types (id)');
        $this->addSql('ALTER TABLE balances ADD CONSTRAINT FK_41A7E40FA76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE balances ADD CONSTRAINT FK_41A7E40FCCAA91B FOREIGN KEY (absence_type_id) REFERENCES absence_types (id)');
        $this->addSql('ALTER TABLE users ADD CONSTRAINT FK_1483A5E9783E3463 FOREIGN KEY (manager_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE validations ADD CONSTRAINT FK_B1122F0F2DFF238F FOREIGN KEY (absence_id) REFERENCES absences (id)');
        $this->addSql('ALTER TABLE validations ADD CONSTRAINT FK_B1122F0FB0644AEC FOREIGN KEY (validator_id) REFERENCES users (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE absences DROP FOREIGN KEY FK_F9C0EFFFA76ED395');
        $this->addSql('ALTER TABLE absences DROP FOREIGN KEY FK_F9C0EFFFCCAA91B');
        $this->addSql('ALTER TABLE balances DROP FOREIGN KEY FK_41A7E40FA76ED395');
        $this->addSql('ALTER TABLE balances DROP FOREIGN KEY FK_41A7E40FCCAA91B');
        $this->addSql('ALTER TABLE users DROP FOREIGN KEY FK_1483A5E9783E3463');
        $this->addSql('ALTER TABLE validations DROP FOREIGN KEY FK_B1122F0F2DFF238F');
        $this->addSql('ALTER TABLE validations DROP FOREIGN KEY FK_B1122F0FB0644AEC');
        $this->addSql('DROP TABLE absence_types');
        $this->addSql('DROP TABLE absences');
        $this->addSql('DROP TABLE balances');
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE validations');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
