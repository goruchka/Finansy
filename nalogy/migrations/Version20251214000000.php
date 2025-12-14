<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251214000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create payroll module tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE payroll_employee (
            id INT AUTO_INCREMENT NOT NULL,
            full_name VARCHAR(255) NOT NULL,
            iin VARCHAR(20) NOT NULL,
            bank_account VARCHAR(64) DEFAULT NULL,
            employment_type VARCHAR(32) NOT NULL,
            hired_at DATETIME NOT NULL,
            fired_at DATETIME DEFAULT NULL,
            base_salary NUMERIC(14,2) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            UNIQUE (iin),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE payroll_period (
            id INT AUTO_INCREMENT NOT NULL,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            status VARCHAR(32) NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE payroll_accrual (
            id INT AUTO_INCREMENT NOT NULL,
            employee_id INT NOT NULL,
            period_id INT NOT NULL,
            type VARCHAR(64) NOT NULL,
            amount NUMERIC(14,2) NOT NULL,
            quantity NUMERIC(10,2) DEFAULT NULL,
            is_prorated TINYINT(1) NOT NULL,
            note LONGTEXT DEFAULT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE payroll_deduction (
            id INT AUTO_INCREMENT NOT NULL,
            employee_id INT NOT NULL,
            period_id INT NOT NULL,
            type VARCHAR(64) NOT NULL,
            amount NUMERIC(14,2) NOT NULL,
            note LONGTEXT DEFAULT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE payroll_salary_calculation (
            id INT AUTO_INCREMENT NOT NULL,
            employee_id INT NOT NULL,
            period_id INT NOT NULL,
            gross NUMERIC(14,2) NOT NULL,
            total_deductions NUMERIC(14,2) NOT NULL,
            net NUMERIC(14,2) NOT NULL,
            tax_breakdown JSON DEFAULT NULL,
            status VARCHAR(32) NOT NULL,
            calculated_at DATETIME NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE payroll_tax_rule (
            id INT AUTO_INCREMENT NOT NULL,
            name VARCHAR(128) NOT NULL,
            effective_from DATE NOT NULL,
            effective_to DATE DEFAULT NULL,
            type VARCHAR(32) NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE payroll_tax_bracket (
            id INT AUTO_INCREMENT NOT NULL,
            tax_rule_id INT NOT NULL,
            lower_bound NUMERIC(14,2) NOT NULL,
            upper_bound NUMERIC(14,2) DEFAULT NULL,
            rate NUMERIC(5,2) NOT NULL,
            fixed_amount NUMERIC(14,2) DEFAULT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('ALTER TABLE payroll_accrual ADD CONSTRAINT FK_PAYROLL_ACCRUAL_EMPLOYEE FOREIGN KEY (employee_id) REFERENCES payroll_employee (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payroll_accrual ADD CONSTRAINT FK_PAYROLL_ACCRUAL_PERIOD FOREIGN KEY (period_id) REFERENCES payroll_period (id) ON DELETE CASCADE');

        $this->addSql('ALTER TABLE payroll_deduction ADD CONSTRAINT FK_PAYROLL_DEDUCTION_EMPLOYEE FOREIGN KEY (employee_id) REFERENCES payroll_employee (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payroll_deduction ADD CONSTRAINT FK_PAYROLL_DEDUCTION_PERIOD FOREIGN KEY (period_id) REFERENCES payroll_period (id) ON DELETE CASCADE');

        $this->addSql('ALTER TABLE payroll_salary_calculation ADD CONSTRAINT FK_PAYROLL_SALARY_EMPLOYEE FOREIGN KEY (employee_id) REFERENCES payroll_employee (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payroll_salary_calculation ADD CONSTRAINT FK_PAYROLL_SALARY_PERIOD FOREIGN KEY (period_id) REFERENCES payroll_period (id) ON DELETE CASCADE');

        $this->addSql('ALTER TABLE payroll_tax_bracket ADD CONSTRAINT FK_PAYROLL_TAX_BRACKET_RULE FOREIGN KEY (tax_rule_id) REFERENCES payroll_tax_rule (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE payroll_tax_bracket DROP FOREIGN KEY FK_PAYROLL_TAX_BRACKET_RULE');
        $this->addSql('ALTER TABLE payroll_salary_calculation DROP FOREIGN KEY FK_PAYROLL_SALARY_EMPLOYEE');
        $this->addSql('ALTER TABLE payroll_salary_calculation DROP FOREIGN KEY FK_PAYROLL_SALARY_PERIOD');
        $this->addSql('ALTER TABLE payroll_deduction DROP FOREIGN KEY FK_PAYROLL_DEDUCTION_EMPLOYEE');
        $this->addSql('ALTER TABLE payroll_deduction DROP FOREIGN KEY FK_PAYROLL_DEDUCTION_PERIOD');
        $this->addSql('ALTER TABLE payroll_accrual DROP FOREIGN KEY FK_PAYROLL_ACCRUAL_EMPLOYEE');
        $this->addSql('ALTER TABLE payroll_accrual DROP FOREIGN KEY FK_PAYROLL_ACCRUAL_PERIOD');

        $this->addSql('DROP TABLE payroll_tax_bracket');
        $this->addSql('DROP TABLE payroll_tax_rule');
        $this->addSql('DROP TABLE payroll_salary_calculation');
        $this->addSql('DROP TABLE payroll_deduction');
        $this->addSql('DROP TABLE payroll_accrual');
        $this->addSql('DROP TABLE payroll_period');
        $this->addSql('DROP TABLE payroll_employee');
    }
}
