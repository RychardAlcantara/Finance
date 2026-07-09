-- =====================================================================
-- Finanças+ | Seeds iniciais
-- Cria um usuário de demonstração e categorias padrão.
-- Execute DEPOIS do schema.sql.
-- Senha do usuário demo: Demo@123
-- =====================================================================

INSERT INTO users (name, email, password) VALUES
('Usuário Demo', 'demo@financas.test', '$2y$12$GNjmwm7puUqPKufx63oQu.RgkoKJ/scuIizHj3GBNg6N9FrrpsrXe');
-- Hash acima corresponde a "Demo@123" (gerado com password_hash em PHP 8).
-- Se o login falhar no seu ambiente (hash pode variar por versão do OpenSSL),
-- gere um novo com: php -r "echo password_hash('Demo@123', PASSWORD_DEFAULT);"
-- e substitua no INSERT, ou redefina a senha pela tela "Esqueci minha senha".

SET @demo_user_id = LAST_INSERT_ID();

-- Categorias padrão de despesa
INSERT INTO categories (user_id, name, type, icon, color, is_default) VALUES
(@demo_user_id, 'Alimentação', 'despesa', 'fa-utensils', '#F59E0B', 1),
(@demo_user_id, 'Mercado', 'despesa', 'fa-cart-shopping', '#10B981', 1),
(@demo_user_id, 'Lazer', 'despesa', 'fa-champagne-glasses', '#8B5CF6', 1),
(@demo_user_id, 'Educação', 'despesa', 'fa-graduation-cap', '#3B82F6', 1),
(@demo_user_id, 'Moradia', 'despesa', 'fa-house', '#EF4444', 1),
(@demo_user_id, 'Internet', 'despesa', 'fa-wifi', '#06B6D4', 1),
(@demo_user_id, 'Telefone', 'despesa', 'fa-mobile-screen', '#6366F1', 1),
(@demo_user_id, 'Saúde', 'despesa', 'fa-heart-pulse', '#EC4899', 1),
(@demo_user_id, 'Farmácia', 'despesa', 'fa-prescription-bottle-medical', '#F43F5E', 1),
(@demo_user_id, 'Carro', 'despesa', 'fa-car', '#64748B', 1),
(@demo_user_id, 'Combustível', 'despesa', 'fa-gas-pump', '#EA580C', 1),
(@demo_user_id, 'Seguro', 'despesa', 'fa-shield-halved', '#0EA5E9', 1),
(@demo_user_id, 'Investimentos', 'despesa', 'fa-chart-line', '#22C55E', 1),
(@demo_user_id, 'Outros', 'despesa', 'fa-ellipsis', '#94A3B8', 1);

-- Categorias padrão de receita
INSERT INTO categories (user_id, name, type, icon, color, is_default) VALUES
(@demo_user_id, 'Salário', 'receita', 'fa-money-check-dollar', '#10B981', 1),
(@demo_user_id, 'Freelance', 'receita', 'fa-laptop-code', '#3B82F6', 1),
(@demo_user_id, 'Investimentos', 'receita', 'fa-chart-line', '#22C55E', 1),
(@demo_user_id, 'Presente', 'receita', 'fa-gift', '#EC4899', 1),
(@demo_user_id, 'Outros', 'receita', 'fa-ellipsis', '#94A3B8', 1);

-- Conta padrão
INSERT INTO accounts (user_id, name, bank, type, balance, color) VALUES
(@demo_user_id, 'Conta Corrente', 'Banco Demo', 'corrente', 2500.00, '#635BFF');
