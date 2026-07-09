# Finanças+

Sistema completo de controle financeiro pessoal — PHP 8 + PDO + MySQL, arquitetura MVC própria (sem framework), frontend em Bootstrap 5 + Chart.js + AOS + Font Awesome + SweetAlert2. Feito para rodar em qualquer hospedagem compartilhada simples, incluindo o **InfinityFree**.

Cada usuário tem sua própria conta e só enxerga seus próprios dados (receitas, despesas, contas, cartões, faturas, metas, categorias etc).

---

## Sumário

- [Stack utilizada](#stack-utilizada)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Instalação no Laragon (ambiente local)](#instalação-no-laragon-ambiente-local)
- [Configuração](#configuração)
- [Banco de dados](#banco-de-dados)
- [Usuário de demonstração](#usuário-de-demonstração)
- [Deploy no InfinityFree](#deploy-no-infinityfree)
- [Como criar um usuário](#como-criar-um-usuário)
- [Como alterar a senha](#como-alterar-a-senha)
- [Como atualizar o sistema](#como-atualizar-o-sistema)
- [Backup](#backup)
- [Segurança implementada](#segurança-implementada)
- [Limitações conhecidas](#limitações-conhecidas)

---

## Stack utilizada

| Camada     | Tecnologia |
|------------|------------|
| Backend    | PHP 8+, PDO (MySQL), MVC próprio (sem framework) |
| Frontend   | HTML5, CSS3, JavaScript ES6+, Bootstrap 5 |
| Gráficos   | Chart.js |
| Animações  | AOS (Animate On Scroll) |
| Ícones     | Font Awesome 6 |
| Alertas    | SweetAlert2 |
| Banco      | MySQL 5.7+ / MariaDB |
| Deploy     | 100% compatível com InfinityFree (sem Node, sem Docker, sem Composer obrigatório) |

Todas as bibliotecas de frontend são carregadas via CDN — não é necessário Node.js, npm nem build step algum.

---

## Estrutura do projeto

```
/app
  /controllers      Controllers (um por recurso: AuthController, DashboardController, ...)
  /models           Models (uma classe por tabela/entidade)
  /views            Views PHP puras, organizadas por módulo + /layouts + /partials
  /middleware       AuthMiddleware (área logada) e GuestMiddleware (login/registro)
  /helpers          Funções globais (url(), asset(), formatMoney(), csrf_field()...)
  /core             Núcleo do framework: Router, Controller, Model, Database (PDO),
                    Session, Csrf, Auth, Validator
/config
  config.php        Configurações gerais da aplicação (ambiente, URL, uploads, sessão...)
  database.php      Credenciais de conexão com o MySQL
/public
  /assets/css       Design system (app.css)
  /assets/js        Comportamento (app.js) e helpers de gráficos (charts.js)
  /uploads          Uploads enviados pelos usuários (comprovantes, avatares)
/database
  /sql
    schema.sql      Script completo de criação das tabelas (FKs, índices)
    seeds.sql       Usuário de demonstração + categorias padrão + conta inicial
index.php           Front controller único da aplicação
.htaccess           Reescrita de URLs + bloqueio de acesso direto a /app, /config, /database
README.md
```

A aplicação usa **um único ponto de entrada** (`index.php`) e roteamento por convenção:
`/controller/acao/parametro` → `App\Controllers\{Controller}Controller::acao($parametro)`.
Exemplos: `/transactions/edit/12`, `/cards/purchase`, `/invoices/show/5`.

---

## Instalação no Laragon (ambiente local)

1. **Copie o projeto** para a pasta do Laragon, por exemplo:
   `C:\laragon\www\finance`

2. **Inicie o Laragon** (Apache + MySQL). Com "Auto Virtual Hosts" habilitado (padrão do Laragon), o projeto ficará acessível em:
   `http://finance.test`

   Se preferir, também funciona em `http://localhost/finance` (ajuste `APP_URL` em `config/config.php` nesse caso).

3. **Crie o banco de dados.** Abra o HeidiSQL/phpMyAdmin do Laragon (ou terminal) e rode:
   ```sql
   CREATE DATABASE financas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Importe o schema e os dados iniciais**, nesta ordem:
   ```
   database/sql/schema.sql
   database/sql/seeds.sql
   ```
   Isso cria todas as tabelas e um usuário de demonstração (veja abaixo).

5. **Crie o arquivo de credenciais.** Ele não é versionado no git (contém senha), então copie o exemplo:
   ```
   config/database.example.php  →  config/database.php
   ```
   Por padrão já aponta para `localhost`, banco `financas`, usuário `root`, senha em branco — o padrão do Laragon. Ajuste se o seu ambiente for diferente.

6. Acesse `http://finance.test` e faça login com o usuário de demonstração, ou crie sua própria conta pela tela de cadastro.

### Extensões PHP necessárias

O PHP do Laragon já vem com tudo habilitado por padrão. Caso use outro PHP (XAMPP, PHP standalone etc.), confirme que estas extensões estão ativas em `php.ini`:
- `pdo_mysql`
- `mbstring`
- `fileinfo` (opcional, mas recomendado para uploads)

---

## Configuração

Toda a configuração fica em dois arquivos:

**`config/config.php`**
- `APP_ENV`: detectado automaticamente pelo domínio da requisição (`finance.test`/`localhost`/CLI = `local`; qualquer outro domínio = `production`) — controla exibição de erros e a URL padrão. Não precisa ser alternado manualmente.
- `APP_URL`: URL base da aplicação (sem barra no final), definida por ambiente.
- `MAINTENANCE_MODE`: `true` para exibir a página de manutenção para todos os acessos.
- Limites de upload, tempo de bloqueio de login, moeda/formato padrão, etc.

**`config/database.php`** (não versionado — veja `config/database.example.php`)
- Credenciais do MySQL, separadas por ambiente (`local` vs `production`).

Não é necessário `.env` — os valores ficam diretamente nesses dois arquivos PHP (mais simples e 100% compatível com hospedagens que não suportam variáveis de ambiente, como o InfinityFree).

---

## Banco de dados

O modelo relacional cobre:

- `users`, `password_resets`
- `accounts` (contas bancárias) e `transfers` (transferências entre contas)
- `categories` (por usuário, tipo receita/despesa)
- `transactions` (receitas e despesas avulsas ou parceladas fora do cartão)
- `cards` (cartões de crédito), `card_purchases` (compras) e `card_installments` (parcelas geradas automaticamente)
- `invoices` (faturas mensais por cartão, geradas automaticamente conforme dia de fechamento/vencimento)
- `goals` e `goal_deposits` (metas financeiras e aportes)
- `notifications` (avisos automáticos: fatura vencendo, limite quase esgotado, meta concluída, etc.)

Todas as tabelas possuem `user_id` com `FOREIGN KEY ... ON DELETE CASCADE`, garantindo isolamento total entre usuários e limpeza automática ao excluir uma conta.

O arquivo `database/sql/schema.sql` pode ser executado quantas vezes for necessário graças ao `CREATE TABLE IF NOT EXISTS`.

---

## Usuário de demonstração

Após importar `seeds.sql`:

- **E-mail:** `demo@financas.test`
- **Senha:** `Demo@123`

> Se o login com o usuário demo falhar (hash de senha pode variar entre versões do OpenSSL/PHP), gere um novo hash e atualize a tabela `users`:
> ```bash
> php -r "echo password_hash('Demo@123', PASSWORD_DEFAULT);"
> ```
> ```sql
> UPDATE users SET password = 'HASH_GERADO_ACIMA' WHERE email = 'demo@financas.test';
> ```
> Ou simplesmente use a tela **"Esqueci minha senha"**.

---

## Deploy no InfinityFree

1. **Crie a conta/hosting** no InfinityFree e crie um banco de dados MySQL pelo painel (Client Area → MySQL Databases). Anote host, nome do banco, usuário e senha — o host **não** é `localhost`.

2. **Suba os arquivos** via FTP (FileZilla) ou pelo Gerenciador de Arquivos do painel para a pasta `htdocs/` (raiz do domínio):
   - Envie **todo o conteúdo do projeto** (incluindo `.htaccess`) para `htdocs/`.
   - As pastas `app/`, `config/` e `database/` já ficam bloqueadas para acesso direto via navegador pelo `.htaccess`.

3. **Ajuste a URL de produção** no bloco `else` de `config/config.php`:
   ```php
   define('APP_URL', 'https://seudominio.infinityfreeapp.com');
   ```
   O ambiente (`local` vs `production`) é detectado automaticamente pelo domínio da requisição — não é preciso alternar nada manualmente antes do deploy. O mesmo arquivo funciona no Laragon e na InfinityFree.

4. **Crie `config/database.php`** a partir de `config/database.example.php` (esse arquivo não é versionado no git, pois contém a senha) e preencha o bloco `else` com os dados reais fornecidos pela InfinityFree (Account Details → MySQL Databases).

5. **Importe o banco** pelo phpMyAdmin do InfinityFree: cole o conteúdo de `database/sql/schema.sql` e, se quiser dados de exemplo, também `database/sql/seeds.sql`.

6. **Permissões de upload:** garanta que `public/uploads/receipts` e `public/uploads/avatars` existem e têm permissão de escrita (0755/0775). Esses diretórios já são criados no projeto; a maioria dos planos do InfinityFree não exige `chmod` manual, mas se der erro de upload, ajuste pelo Gerenciador de Arquivos.

7. **E-mail de recuperação de senha:** o InfinityFree costuma **bloquear ou limitar `mail()`** em contas gratuitas. O sistema já lida bem com isso — se o e-mail não puder ser enviado, gere o hash/token manualmente ou oriente o usuário a redefinir a senha diretamente no banco (veja seção acima). Para produção séria, considere um serviço SMTP externo (não incluso aqui para manter a stack 100% dependency-free).

8. Acesse seu domínio e crie a primeira conta de usuário pela tela de cadastro.

---

## Como criar um usuário

- **Pela interface (recomendado):** acesse `/auth/register` e preencha nome, e-mail e senha. Categorias padrão são criadas automaticamente para o novo usuário.
- **Manualmente via SQL** (casos excepcionais):
  ```sql
  INSERT INTO users (name, email, password) VALUES
  ('Nome do Usuário', 'email@exemplo.com', 'HASH_GERADO_COM_PASSWORD_HASH');
  ```
  Gere o hash com `php -r "echo password_hash('senha-aqui', PASSWORD_DEFAULT);"`.

## Como alterar a senha

- **Logado:** menu **Perfil → Alterar senha** (exige a senha atual).
- **Esqueci a senha:** tela `/auth/forgot-password` → gera um link de redefinição válido por 1 hora.
- **Manualmente (sem acesso ao e-mail):** atualize o hash diretamente no banco, como mostrado acima.

## Como atualizar o sistema

Como não há um framework com migrations, atualizações de schema são feitas manualmente:

1. Faça backup do banco antes de qualquer atualização (veja seção seguinte).
2. Substitua os arquivos da aplicação (mantendo `config/config.php` e `config/database.php` do ambiente atual, ou mesclando as novas opções).
3. Se a atualização incluir mudanças de schema, aplique os `ALTER TABLE` necessários (serão documentados por versão, se houver).
4. Limpe o cache do navegador dos usuários caso haja mudanças relevantes de CSS/JS.

## Backup

- **Banco de dados:**
  ```bash
  mysqldump -u root -p financas > backup-financas-$(date +%Y%m%d).sql
  ```
  No InfinityFree, use a opção de exportação do phpMyAdmin (Export → SQL).
- **Arquivos enviados pelos usuários:** faça backup periódico de `public/uploads/` (comprovantes e avatares), pois eles não ficam no banco de dados.

---

## Segurança implementada

- Senhas com `password_hash()` / `password_verify()` (bcrypt).
- Proteção CSRF em todos os formulários (token por sessão, validado no backend).
- Proteção contra SQL Injection: 100% das queries usam PDO com **prepared statements** (nunca concatenação de SQL).
- Proteção contra XSS: toda saída dinâmica passa pela função `e()` (equivalente a `htmlspecialchars`).
- Sessões seguras: cookie `HttpOnly`, `SameSite=Lax`, nome de sessão customizado, regeneração periódica de ID.
- Rate limiting de tentativas de login (bloqueio temporário após várias falhas).
- Isolamento total de dados por usuário (toda consulta filtra por `user_id`; toda operação de escrita valida posse do recurso antes de alterar/excluir).
- Uploads validados por extensão e tamanho máximo, com nomes de arquivo aleatórios (evita path traversal e colisão).
- `.htaccess` bloqueia acesso direto às pastas internas (`/app`, `/config`, `/database`).

## Limitações conhecidas

- **Exportação em PDF:** para manter a stack livre de dependências pesadas (sem bibliotecas de geração de PDF em PHP), a exportação em PDF usa uma página HTML otimizada para impressão que abre o diálogo de impressão do navegador automaticamente — o usuário escolhe "Salvar como PDF". É uma abordagem 100% compatível com o InfinityFree e não depende de nenhuma extensão do servidor.
- **Envio de e-mail:** depende da configuração de `mail()` do servidor. Hospedagens gratuitas costumam limitar ou bloquear esse recurso — veja a seção de deploy para alternativas.
- **Sem migrations automatizadas:** mudanças futuras de schema devem ser aplicadas manualmente (é uma escolha deliberada para manter a stack simples, sem exigir Composer).
