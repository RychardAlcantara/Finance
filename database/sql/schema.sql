-- =====================================================================
-- Finanças+ | Schema completo do banco de dados
-- Compatível com MySQL 5.7+ / MariaDB (InfinityFree e Laragon)
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Tabela: users
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                VARCHAR(120)        NOT NULL,
    email               VARCHAR(180)        NOT NULL,
    password            VARCHAR(255)        NOT NULL,
    avatar              VARCHAR(255)        NULL,
    theme               ENUM('light','dark') NOT NULL DEFAULT 'light',
    language            VARCHAR(10)         NOT NULL DEFAULT 'pt-BR',
    currency            VARCHAR(10)         NOT NULL DEFAULT 'BRL',
    date_format         VARCHAR(20)         NOT NULL DEFAULT 'd/m/Y',
    monthly_goal        DECIMAL(14,2)       NULL,
    failed_logins       TINYINT UNSIGNED    NOT NULL DEFAULT 0,
    locked_until        DATETIME            NULL,
    created_at          TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: password_resets
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS password_resets (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    token       VARCHAR(255) NOT NULL,
    expires_at  DATETIME     NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_password_resets_user (user_id),
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: accounts (contas bancárias)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS accounts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    name        VARCHAR(120) NOT NULL,
    bank        VARCHAR(120) NULL,
    type        ENUM('corrente','poupanca','carteira','investimento') NOT NULL DEFAULT 'corrente',
    balance     DECIMAL(14,2) NOT NULL DEFAULT 0,
    color       VARCHAR(20)  NOT NULL DEFAULT '#635BFF',
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_accounts_user (user_id),
    CONSTRAINT fk_accounts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: categories
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    name        VARCHAR(80)  NOT NULL,
    type        ENUM('receita','despesa') NOT NULL,
    icon        VARCHAR(50)  NOT NULL DEFAULT 'fa-tag',
    color       VARCHAR(20)  NOT NULL DEFAULT '#635BFF',
    is_default  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_categories_user (user_id),
    CONSTRAINT fk_categories_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: cards (cartões de crédito)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cards (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    name                VARCHAR(120) NOT NULL,
    bank                VARCHAR(120) NULL,
    brand               VARCHAR(40)  NOT NULL DEFAULT 'outro',
    color               VARCHAR(20)  NOT NULL DEFAULT '#111827',
    credit_limit        DECIMAL(14,2) NOT NULL DEFAULT 0,
    closing_day         TINYINT UNSIGNED NOT NULL DEFAULT 1,
    due_day             TINYINT UNSIGNED NOT NULL DEFAULT 10,
    status              ENUM('ativo','inativo') NOT NULL DEFAULT 'ativo',
    created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_cards_user (user_id),
    CONSTRAINT fk_cards_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: invoices (faturas do cartão)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS invoices (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    card_id       INT UNSIGNED NOT NULL,
    month         TINYINT UNSIGNED NOT NULL,
    year          SMALLINT UNSIGNED NOT NULL,
    closing_date  DATE NOT NULL,
    due_date      DATE NOT NULL,
    total_amount  DECIMAL(14,2) NOT NULL DEFAULT 0,
    paid_amount   DECIMAL(14,2) NOT NULL DEFAULT 0,
    status        ENUM('aberta','paga','atrasada') NOT NULL DEFAULT 'aberta',
    paid_at       DATETIME NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_invoice_card_month_year (card_id, month, year),
    KEY idx_invoices_user (user_id),
    CONSTRAINT fk_invoices_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_invoices_card FOREIGN KEY (card_id) REFERENCES cards(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: card_purchases (compra original no cartão)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS card_purchases (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    card_id             INT UNSIGNED NOT NULL,
    category_id         INT UNSIGNED NULL,
    description         VARCHAR(180) NOT NULL,
    amount              DECIMAL(14,2) NOT NULL,
    purchase_date       DATE NOT NULL,
    installments_total  SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    notes               TEXT NULL,
    created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_card_purchases_user (user_id),
    KEY idx_card_purchases_card (card_id),
    CONSTRAINT fk_card_purchases_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_card_purchases_card FOREIGN KEY (card_id) REFERENCES cards(id) ON DELETE CASCADE,
    CONSTRAINT fk_card_purchases_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: card_installments (parcelas geradas automaticamente)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS card_installments (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    card_purchase_id    INT UNSIGNED NOT NULL,
    invoice_id          INT UNSIGNED NOT NULL,
    installment_number  SMALLINT UNSIGNED NOT NULL,
    amount              DECIMAL(14,2) NOT NULL,
    created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_card_installments_purchase (card_purchase_id),
    KEY idx_card_installments_invoice (invoice_id),
    CONSTRAINT fk_card_installments_purchase FOREIGN KEY (card_purchase_id) REFERENCES card_purchases(id) ON DELETE CASCADE,
    CONSTRAINT fk_card_installments_invoice FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: recurring_transactions (despesas/receitas fixas mensais: aluguel,
-- condomínio, internet, financiamento etc). Diferente de parcelamento:
-- não tem número de repetições definido, se repete até ser pausada/excluída.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS recurring_transactions (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    account_id      INT UNSIGNED NULL,
    category_id     INT UNSIGNED NULL,
    type            ENUM('receita','despesa') NOT NULL,
    description     VARCHAR(180) NOT NULL,
    amount          DECIMAL(14,2) NOT NULL,
    day_of_month    TINYINT UNSIGNED NOT NULL,
    payment_method  VARCHAR(40) NULL,
    start_date      DATE NOT NULL,
    end_date        DATE NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    notes           TEXT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_recurring_user (user_id),
    CONSTRAINT fk_recurring_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_recurring_account FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE SET NULL,
    CONSTRAINT fk_recurring_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: transactions (receitas e despesas "normais", fora do cartão)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS transactions (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    account_id          INT UNSIGNED NULL,
    category_id         INT UNSIGNED NULL,
    recurring_id        INT UNSIGNED NULL,
    type                ENUM('receita','despesa') NOT NULL,
    description         VARCHAR(180) NOT NULL,
    amount              DECIMAL(14,2) NOT NULL,
    date                DATE NOT NULL,
    payment_method      VARCHAR(40) NULL,
    installment_group    CHAR(36) NULL,
    installment_number  SMALLINT UNSIGNED NULL,
    installments_total  SMALLINT UNSIGNED NULL,
    is_paid             TINYINT(1) NOT NULL DEFAULT 1,
    receipt_path        VARCHAR(255) NULL,
    notes               TEXT NULL,
    created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_transactions_user (user_id),
    KEY idx_transactions_date (date),
    KEY idx_transactions_type (type),
    KEY idx_transactions_category (category_id),
    KEY idx_transactions_account (account_id),
    KEY idx_transactions_group (installment_group),
    KEY idx_transactions_recurring (recurring_id),
    CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_transactions_account FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE SET NULL,
    CONSTRAINT fk_transactions_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    CONSTRAINT fk_transactions_recurring FOREIGN KEY (recurring_id) REFERENCES recurring_transactions(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: transfers (transferências entre contas)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS transfers (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    from_account_id INT UNSIGNED NOT NULL,
    to_account_id   INT UNSIGNED NOT NULL,
    amount          DECIMAL(14,2) NOT NULL,
    date            DATE NOT NULL,
    notes           VARCHAR(255) NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_transfers_user (user_id),
    CONSTRAINT fk_transfers_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_transfers_from FOREIGN KEY (from_account_id) REFERENCES accounts(id) ON DELETE CASCADE,
    CONSTRAINT fk_transfers_to FOREIGN KEY (to_account_id) REFERENCES accounts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: goals (metas financeiras)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS goals (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    name            VARCHAR(120) NOT NULL,
    icon            VARCHAR(50) NOT NULL DEFAULT 'fa-bullseye',
    color           VARCHAR(20) NOT NULL DEFAULT '#635BFF',
    target_amount   DECIMAL(14,2) NOT NULL,
    current_amount  DECIMAL(14,2) NOT NULL DEFAULT 0,
    target_date     DATE NULL,
    status          ENUM('em_andamento','concluida') NOT NULL DEFAULT 'em_andamento',
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_goals_user (user_id),
    CONSTRAINT fk_goals_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: goal_deposits (histórico de aportes em uma meta)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS goal_deposits (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    goal_id     INT UNSIGNED NOT NULL,
    amount      DECIMAL(14,2) NOT NULL,
    date        DATE NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_goal_deposits_goal (goal_id),
    CONSTRAINT fk_goal_deposits_goal FOREIGN KEY (goal_id) REFERENCES goals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabela: notifications
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notifications (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    type        VARCHAR(40) NOT NULL,
    title       VARCHAR(150) NOT NULL,
    message     VARCHAR(255) NOT NULL,
    link        VARCHAR(255) NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_notifications_user (user_id),
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
