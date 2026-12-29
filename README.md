# InfoCancer

InfoCancer is a French-language publishing application for cancer information. Editors maintain a hierarchy of articles, glossary entries, FAQs and downloadable documents. Readers can browse by topic, search across content and follow links to related material.

## Publishing workflow

- **Organize content.** Editors manage pages, ordered paragraphs, media and search metadata through EasyAdmin. Page relationships drive navigation and breadcrumbs.
- **Maintain existing links.** Redirect records preserve routes as content moves. Sitemap generation and IndexNow submissions help search engines discover changes.
- **Reuse editorial content.** The application renders HTML with Twig and generates PDFs with Dompdf. Separate services prepare article text for summaries and FAQs.
- **Track edits.** An EasyAdmin event subscriber records create, update and delete actions with the acting user and content category.

## Architecture and project structure

Symfony 7.4 serves both the public site and the administration interface. Controller attributes define most routes. The slug route in `config/routes.yaml` delegates scientific pages to `PagesController::getScientificPage`.

| Location | Responsibility |
| --- | --- |
| `src/Controller/Frontend`, `src/Controller/Backend` | Public requests and EasyAdmin CRUD workflows |
| `src/Services`, `src/Helpers` | Navigation, search, file handling, email and document generation |
| `src/Entity`, `src/Repository` | Doctrine ORM 3 mappings, query builders and native SQL |
| `src/Controller/OpenAI`, `src/Services/OpenAi` | JSON endpoints, content preparation and OpenAI requests |
| `src/EventSubscribe`, `src/EventListener` | Editorial history, redirects, authentication and sitemap events |
| `src/Command` | Symfony Console maintenance commands |
| `templates`, `assets` | Twig views, Stimulus and Webpack Encore sources |
| `public` | Web root, compiled assets, existing frontend and admin scripts, and local uploads |

### Database design

`Page` is the central content record. Parent IDs and ordering fields describe the navigation tree. `PageRepository` uses recursive common table expressions to retrieve descendants and trace ancestors for breadcrumbs. Use a database that supports these queries, such as MySQL 8.

`ParagraphesPage`, `MetasPage` and `MediaPage` separate article sections, metadata and media. Glossary and CMS records have associated content entities. Other tables store redirects, settings, user accounts, password reset requests, action history and AI prompt configuration.

### Integrations and AI features

- **OpenAI.** The summary service converts article content to Markdown and requests an HTML summary. Page FAQ generation combines article text, metadata, breadcrumbs and editorial instructions, then parses a JSON response. A separate workflow uploads source files, waits for a vector store to become ready and extracts FAQs for storage.
- **Search indexing.** Presta Sitemap exposes sitemap generation through Symfony Console. The IndexNow controller collects URLs and submits them through an HTTP service.
- **Forms and email.** The application integrates reCAPTCHA v3 and Symfony Mailer. Messenger routes email synchronously and configures retries and a failed queue for asynchronous messages.

AI requests can transmit content and files outside the application. Use approved material and review generated medical content before publication. File indexing and model calls can hold an HTTP request open while the provider responds.

### Security and reliability

Symfony Security loads users by email, hashes passwords and applies a role hierarchy to administrative access. Email two-factor authentication is configured, but `User::isEmailAuthEnabled()` currently returns `false`. Review authorization on AI management endpoints before exposing the application to a network.

Monolog uses rotating files in development and buffered error logging in production. Some controllers expose exception details. Keep development instances private and use synthetic data.

## Installation and configuration

**A full local site requires a separate, sanitized database baseline and matching media.** The repository excludes migrations, uploads and local environment settings. It contains no complete schema migration or fixture set. An empty schema alone cannot reproduce the site. For example, `HomeService` loads home record ID 1 and the settings repository expects at most one settings row.

Use PHP 8.4, Composer 2, MySQL 8 with PDO MySQL, and Node.js with npm for asset builds. The root Composer constraint starts at PHP 8.2, but locked dependencies including Scheb 2FA require a newer runtime.

### Environment variables

Create an untracked `.env` in the project root before running Symfony commands. The following example assumes a local HTTP server on port 8000. Replace the secret and database credentials. Keep external services disconnected during initial inspection.

```dotenv
APP_ENV=dev
APP_SECRET=replace-with-a-random-local-secret
DATABASE_URL="mysql://local_user:local_password@127.0.0.1:3306/infocancer_local?charset=utf8mb4"
MESSENGER_TRANSPORT_DSN=doctrine://default
MAILER_DSN=null://null
MAILER_FROM=editor@example.invalid
MAIL_RECEIPT_BLOCK=local@example.invalid
ROUTER_REQUEST_CONTEXT_HOST=127.0.0.1
SITE_URL=http://127.0.0.1:8000
PREFIX_IMAGE=http://127.0.0.1:8000/uploads/
PATH_IMAGE_ELFINDER=/uploads/images
PATH_LOGO=/path/to/local/logo.png
PATTERN_REDIRECT=infocancer
PAGES_EXISTANT="Pages existants"
MODEL_PDF=pdf/_template.html.twig
MODEL_PDF_Gloss_all=pdf/my_template_glossaire_all.html.twig
VERSIONING=1
RECAPTCHA3_KEY=
RECAPTCHA3_SECRET=
OPENAI_API_KEY=
OPENAI_ASSISTANT_ID=
OPENAI_GENERATE_BASE_URL=http://127.0.0.1:8000/openai-generate-faq
```

Empty keys do not disable integration routes. Configure test credentials before exercising those features. Set `OPENAI_CAINFO` if a custom CA bundle is required. The Compose file provides MailCatcher only. To inspect email, configure the mailer DSN with its published SMTP port.

### Dependencies and assets

Run from the repository root in an isolated checkout. Composer's automatic scripts include `importmap:install`, but AssetMapper is absent from the lock file. Run the relevant setup commands explicitly.

```sh
composer install --no-scripts
composer check-platform-reqs
php bin/console ckeditor:install --tag=4.21.0
php bin/console assets:install public
php bin/console elfinder:install
npm install
npm run dev
```

The editor and file manager installers require network access. Encore writes to `public/build`. Use `npm run watch` during development or `npm run build` for production assets.

### Running the application

1. Restore an authorized, sanitized snapshot into the local database named in `DATABASE_URL`. Supply matching files under `public/uploads`. Ensure PHP can write to `var/` and the required upload directories.
2. Run `php bin/console doctrine:schema:validate` and review any mapping or schema differences before proceeding. Provision a separate local editor account. Avoid the fixed credentials in `app:insert-user`.
3. With Symfony CLI installed, run `symfony server:start --no-tls --port=8000` and open <http://127.0.0.1:8000/>. For Apache or WampServer, set the document root to `public/` and route unresolved requests to `public/index.php`.

## Testing and maintenance

PHPUnit configuration and a bootstrap are present. The checkout contains no application test cases. Doctrine appends `_test` and an optional test token to the database name in the test environment.

```sh
php bin/console lint:yaml config
php bin/console lint:twig templates
php bin/console debug:router
php vendor/bin/phpunit
```

For a smoke test, open the home page, follow a nested article, verify its breadcrumb and search for a known glossary term. Check that anonymous visitors cannot reach the admin dashboard. With a local account, edit a disposable page and inspect the resulting history entry.

Run `php bin/console app:pdf:normalize-names` to preview PDF filename changes. The command streams paragraph records, checks for unreadable files and compares hashes on collisions. The `--apply` option updates database references and removes old files. Back up both the database and PDF directory before applying changes.
