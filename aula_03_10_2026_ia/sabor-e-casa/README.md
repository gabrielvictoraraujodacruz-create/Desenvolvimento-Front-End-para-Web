# Sabor & Casa

Plataforma premium de receitas culinárias — comidas e sobremesas — com visual editorial de livro de receitas, busca e filtros dinâmicos, favoritos, avaliações, painel administrativo completo, upload de imagens otimizado e SEO estruturado.

> A marca "Sabor & Casa" é provisória e pode ser trocada sem tocar no código (veja [Personalizar a marca](#personalizar-a-marca)).

## Sumário

- [Funcionalidades](#funcionalidades)
- [Stack](#stack)
- [Requisitos](#requisitos)
- [Instalação local](#instalação-local)
- [Banco de dados MySQL](#banco-de-dados-mysql)
- [Executar](#executar)
- [Criar administrador](#criar-administrador)
- [Testes e qualidade](#testes-e-qualidade)
- [Build de produção e deploy](#build-de-produção-e-deploy)
- [Personalizar a marca](#personalizar-a-marca)
- [Arquitetura](#arquitetura)
- [Segurança](#segurança)

## Funcionalidades

**Site público**

- Home editorial: destaque de capa, busca, categorias, receitas em destaque, receita da semana, populares, sobremesas e newsletter.
- Listagem `/receitas` com busca (nome, ingredientes, categoria, tags), filtros (categoria, tipo, dificuldade, tempo), ordenação e paginação — tudo via Livewire, com o estado na URL.
- Filtros em sidebar no desktop e em *drawer* no mobile; navegação inferior no celular.
- Página da receita: breadcrumb, tempos (preparo, cozimento, total), rendimento com **ajuste de porções** (recalcula quantidades), dificuldade, ingredientes com checklist, etapas numeradas que podem ser marcadas, dicas, tags, avaliações e receitas relacionadas.
- Favoritar sem recarregar a página (otimista + confirmação do servidor) e página `/favoritos`.
- Avaliação de 1 a 5 estrelas, média e total; uma avaliação por usuário (reavaliar substitui).
- Compartilhar com **Web Share API** e *fallback* "copiar link"; **CSS de impressão** dedicado.
- Cadastro, login, logout, recuperação de senha, perfil com foto, troca de senha e exclusão da conta.
- Páginas Sobre e Contato (com anti-spam e notificação por e-mail).

**Painel `/admin`** (protegido no servidor por middleware + policies)

- Dashboard: total de receitas, publicadas, rascunhos, categorias, usuários, avaliação média, populares e mensagens de contato.
- CRUD de receitas: ingredientes dinâmicos (com grupos, reordenação), etapas organizadas, tags, upload com pré-visualização, publicar/despublicar, destacar, lixeira com restauração, campos de SEO.
- Gerenciamento de categorias (com imagem), usuários (perfil de acesso, exclusão) e configurações do site.

**SEO e performance**

- `title`, meta description, canonical, Open Graph, Twitter/X Cards, Schema.org `Recipe` e `BreadcrumbList` em JSON-LD.
- `sitemap.xml` (com imagens) e `robots.txt` dinâmicos; URLs amigáveis (`/receitas/bolo-de-cenoura-com-cobertura-de-chocolate`).
- Imagens convertidas para **WebP** em dois tamanhos (`srcset`), `lazy loading`, fontes servidas localmente, cache versionado do catálogo, contadores desnormalizados, *eager loading* e índices MySQL.

## Stack

| Camada | Tecnologia |
| --- | --- |
| Linguagem | PHP 8.3+ (desenvolvido e testado em 8.4) |
| Framework | Laravel 12 |
| Banco | **MySQL 8+** (exclusivamente) |
| Front-end | Blade, Livewire 4, Alpine.js (incluído no Livewire), Tailwind CSS 4 |
| Build | Vite 7 |
| Fontes | Playfair Display + Inter (via Fontsource, sem CDN) |
| Testes | PHPUnit 11 (80 testes, rodando contra MySQL) |

## Requisitos

- PHP **8.3 ou superior** com as extensões: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` (com suporte a WebP), `intl`, `curl`, `zip`, `exif` (recomendada).
- Composer 2.
- Node.js **20+** e npm (apenas para compilar os assets; não é usado como backend).
- MySQL **8.0+**.

## Instalação local

```bash
git clone <repositório> sabor-e-casa
cd sabor-e-casa

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Edite o `.env` (veja abaixo) e prossiga com o banco.

### Configuração do `.env`

```dotenv
APP_NAME="Sabor & Casa"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sabor_casa
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

# Administrador inicial criado pelo seeder
ADMIN_NAME="Seu Nome"
ADMIN_EMAIL=voce@exemplo.com
ADMIN_PASSWORD=          # vazio = senha aleatória exibida no terminal
```

Nunca versione o `.env`. Em produção configure também `MAIL_*` (recuperação de senha e contato).

## Banco de dados MySQL

Crie os bancos (aplicação e testes) e um usuário dedicado:

```sql
CREATE DATABASE sabor_casa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE sabor_casa_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'sabor'@'localhost' IDENTIFIED BY 'uma-senha-forte';
GRANT ALL ON sabor_casa.* TO 'sabor'@'localhost';
GRANT ALL ON sabor_casa_testing.* TO 'sabor'@'localhost';
```

Migrations, dados de demonstração e link do storage:

```bash
php artisan migrate --seed
php artisan storage:link
```

O seed cria: administrador (do `.env`), 10 categorias, **26 receitas originais** (12 com fotos locais em `database/seeders/images`, processadas para WebP) e — fora de produção — 12 leitores fictícios com favoritos e avaliações. Para recomeçar do zero: `php artisan migrate:fresh --seed`.

Tabelas: `users`, `profiles`, `recipes`, `categories`, `ingredients`, `favorites`, `ratings`, `tags`, `recipe_tag`, além de `settings`, `newsletter_subscribers`, `contact_messages` e as tabelas padrão do Laravel (sessões, cache, filas).

## Executar

```bash
php artisan serve        # http://localhost:8000
npm run dev              # em outro terminal, com recarregamento automático
```

Ou tudo junto: `composer run dev`.

## Criar administrador

Três formas:

1. **Seeder** — defina `ADMIN_EMAIL`/`ADMIN_PASSWORD` no `.env` e rode `php artisan db:seed`.
2. **Comando interativo** (cria ou promove um usuário existente):
   ```bash
   php artisan app:create-admin
   php artisan app:create-admin --email=fulano@exemplo.com   # promove conta existente
   ```
3. **Pelo painel** — um admin pode promover qualquer usuário em `/admin/usuarios`.

O campo `role` não é atribuível em massa: nenhum formulário público consegue criar administradores.

## Testes e qualidade

Os testes usam o banco MySQL `sabor_casa_testing` (configurado em `phpunit.xml`, com as credenciais do `.env`):

```bash
php artisan test              # 80 testes / 311+ asserções
vendor/bin/pint               # padronização de código (Laravel Pint)
npm run build                 # build de produção dos assets
php artisan route:list        # conferência das rotas
```

Cobertura: autenticação (cadastro, login, rate limiting, reset de senha, redirect seguro), permissões (todas as rotas `/admin` para visitante/usuário/admin e componentes Livewire), páginas públicas e SEO, busca e filtros, favoritos, avaliações (incluindo unique/CHECK no MySQL), CRUD admin com upload, validação de arquivos, perfil, contato e newsletter.

## Build de produção e deploy

Checklist resumido (script pronto em [`deploy/deploy.sh`](deploy/deploy.sh) e Nginx em [`deploy/nginx.conf.example`](deploy/nginx.conf.example)):

1. Servidor com PHP-FPM 8.3+, MySQL 8, Nginx (ou Apache apontando para `public/`).
2. `.env` de produção: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://seu-dominio`, credenciais MySQL, `MAIL_*`, `SESSION_SECURE_COOKIE=true`.
3. Instalação:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan key:generate        # apenas na primeira vez
   php artisan migrate --force
   php artisan db:seed --force     # opcional: categorias/receitas iniciais + admin
   php artisan storage:link
   php artisan optimize
   ```
4. Permissões de escrita para o usuário do PHP em `storage/` e `bootstrap/cache/`.
5. HTTPS obrigatório (em produção o app força `https` e envia HSTS).
6. Opcional: `php artisan queue:work` via Supervisor se configurar envio de e-mails em fila; agendar `php artisan schedule:run` a cada minuto.

Em produção o `robots.txt` libera indexação e aponta o sitemap; em outros ambientes bloqueia robôs.

## Personalizar a marca

- **Nome, slogan, textos da home, página Sobre, e-mail de contato, redes sociais e receita da semana**: em `/admin/configuracoes` (sem deploy). Os valores padrão ficam em `config/brand.php` / `.env` (`BRAND_*`).
- **Cores**: todas centralizadas como tokens em `resources/css/app.css` (`@theme`): `canvas #FAF8F4`, `ink #24221F`, `muted #716D66`, `brand #7A4E2D`, `accent #C89B63`, `line #E8E1D8`. Alterou, rode `npm run build`.
- **Tipografia**: `--font-serif` (Playfair Display) e `--font-sans` (Inter) no mesmo arquivo.
- **Favicon / imagem de compartilhamento**: `public/favicon.svg`, `public/apple-touch-icon.png`, `public/images/og-default.png`.

## Arquitetura

```
app/
├── Console/Commands/CreateAdmin.php     # php artisan app:create-admin
├── Enums/                               # Role, Difficulty, RecipeType, TimeRange
├── Http/
│   ├── Controllers/                     # público, Auth/, Admin/
│   ├── Middleware/                      # EnsureUserIsAdmin, SecurityHeaders
│   └── Requests/                        # validação (contato, perfil)
├── Livewire/                            # RecipeBrowser, FavoriteButton, RecipeRating, NewsletterForm
│   └── Admin/                           # RecipeTable, RecipeForm, CategoryManager, UserTable
├── Models/                              # User, Profile, Recipe, Category, Ingredient, Favorite, Rating, Tag…
├── Policies/                            # RecipePolicy, CategoryPolicy, UserPolicy
├── Services/                            # RecipeSearch, RecipeService, ImageService, FavoriteService, RatingService, Settings…
└── Support/                             # CatalogCache, Slug, ImageRules
resources/views/
├── components/                          # x-layout, x-header, x-footer, x-recipe-card, x-recipe-grid, x-category-card,
│                                        # x-search-bar, x-filter-panel, x-favorite-button, x-rating, x-recipe-ingredients,
│                                        # x-recipe-instructions, x-share-button, x-empty-state, x-loading-state, admin/…
├── livewire/  pages/  auth/  admin/  errors/  seo/
database/
├── migrations/  factories/
└── seeders/  (CategorySeeder, RecipeSeeder, DemoActivitySeeder, data/, images/)
```

Decisões principais:

- **IDs BIGINT auto-incremento** (padrão Laravel, ótimo para índices InnoDB); URLs públicas usam `slug` único.
- **Contadores desnormalizados** (`rating_avg`, `ratings_count`, `favorites_count`) atualizados por serviços — listagens e ordenação por popularidade sem subconsultas.
- **Integridade no banco**: FKs com `cascade`/`restrict`, `UNIQUE(user_id, recipe_id)` em favoritos e avaliações e `CHECK (rating BETWEEN 1 AND 5)`.
- **Soft delete** em receitas (lixeira restaurável).
- **Cache versionado** (`CatalogCache`) para home, categorias e sitemap, invalidado automaticamente ao salvar receitas/categorias/tags.
- `Model::shouldBeStrict()` em desenvolvimento: lazy loading (N+1) gera erro imediatamente.

## Segurança

- CSRF em todos os formulários; Livewire com propriedades sensíveis `#[Locked]`.
- Autorização no servidor: middleware `admin` em `/admin/*`, middleware persistente nas requisições Livewire e policies em cada ação.
- Proteção contra mass assignment (`$fillable` explícito; `role` e contadores fora).
- Validação de uploads por extensão, **MIME real**, tamanho e dimensões; imagens reprocessadas com GD (remove EXIF/conteúdo embutido).
- Rate limiting em login, cadastro, recuperação de senha, contato, newsletter, favoritos e avaliações.
- Sanitização de texto (sem HTML armazenado; saída sempre escapada pelo Blade).
- Cabeçalhos de segurança (nosniff, frame-options, referrer-policy, permissions-policy, HSTS em HTTPS); redirect pós-login aceita só URLs internas.
- Rascunhos e receitas excluídas retornam 404 ao público; credenciais apenas no `.env`.
