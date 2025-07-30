<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250729232418 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE file (id INT AUTO_INCREMENT NOT NULL, updated_at DATETIME NOT NULL, created_at DATETIME NOT NULL, name VARCHAR(255) NOT NULL, path VARCHAR(255) NOT NULL, storage_type ENUM(\'fs\', \'s3\'), data_type ENUM(\'csv\', \'json\'), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product (id INT AUTO_INCREMENT NOT NULL, updated_at DATETIME NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product_identifier (id INT AUTO_INCREMENT NOT NULL, product_id INT DEFAULT NULL, type ENUM(\'ean\', \'gtin\'), value VARCHAR(255) NOT NULL, INDEX IDX_E449DC414584665A (product_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product_info (id INT AUTO_INCREMENT NOT NULL, product_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, language ENUM(\'en\', \'it\', \'fr\', \'de\'), INDEX IDX_466113F64584665A (product_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product_inventory (id INT AUTO_INCREMENT NOT NULL, product_id INT NOT NULL, price DOUBLE PRECISION NOT NULL, quantity INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE product_resource (id INT AUTO_INCREMENT NOT NULL, product_id INT DEFAULT NULL, type ENUM(\'image\'), location_type ENUM(\'url\'), location VARCHAR(255) NOT NULL, INDEX IDX_77219E814584665A (product_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE task (id INT AUTO_INCREMENT NOT NULL, updated_at DATETIME NOT NULL, created_at DATETIME NOT NULL, status ENUM(\'in_progress\', \'incomplete\', \'completed\'), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE task_message (id INT AUTO_INCREMENT NOT NULL, task_id INT DEFAULT NULL, updated_at DATETIME NOT NULL, created_at DATETIME NOT NULL, message VARCHAR(255) NOT NULL, type ENUM(\'error\', \'info\', \'warning\'), INDEX IDX_A95C1A958DB60186 (task_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE product_identifier ADD CONSTRAINT FK_E449DC414584665A FOREIGN KEY (product_id) REFERENCES product (id)');
        $this->addSql('ALTER TABLE product_info ADD CONSTRAINT FK_466113F64584665A FOREIGN KEY (product_id) REFERENCES product (id)');
        $this->addSql('ALTER TABLE product_resource ADD CONSTRAINT FK_77219E814584665A FOREIGN KEY (product_id) REFERENCES product (id)');
        $this->addSql('ALTER TABLE task_message ADD CONSTRAINT FK_A95C1A958DB60186 FOREIGN KEY (task_id) REFERENCES task (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE product_identifier DROP FOREIGN KEY FK_E449DC414584665A');
        $this->addSql('ALTER TABLE product_info DROP FOREIGN KEY FK_466113F64584665A');
        $this->addSql('ALTER TABLE product_resource DROP FOREIGN KEY FK_77219E814584665A');
        $this->addSql('ALTER TABLE task_message DROP FOREIGN KEY FK_A95C1A958DB60186');
        $this->addSql('DROP TABLE file');
        $this->addSql('DROP TABLE product');
        $this->addSql('DROP TABLE product_identifier');
        $this->addSql('DROP TABLE product_info');
        $this->addSql('DROP TABLE product_inventory');
        $this->addSql('DROP TABLE product_resource');
        $this->addSql('DROP TABLE task');
        $this->addSql('DROP TABLE task_message');
    }
}
