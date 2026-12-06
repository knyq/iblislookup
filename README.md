<a id="fr"></a>
<img align="right" src="public/images/branding/icon.png" height="120" width="120" alt="IblisLookup">

# IblisLookup

**🇫🇷 Français** · [🇬🇧 English](#en)

La boîte à outils Discord : décodeur de snowflake, recherche d'utilisateurs, de serveurs et d'applications, résolveur d'invitations, expériences Discord et plus encore.

> Version modernisée et personnalisable de [DiscordLookup](https://github.com/discordlookup/discordlookup), sous licence **AGPL-3.0**.
> Si tu héberges une version modifiée publiquement, la licence t'oblige à publier son code source.

![Capture d'écran](screenshot.jpg)

## Ce qui a changé par rapport à DiscordLookup

- Passage à **Laravel 12**, **Livewire 3**, **Vite 6** et **Tailwind CSS 4** (Laravel Mix et Tailwind 3 supprimés).
- jQuery, moment.js, lodash et jszip remplacés par `fetch` et `Intl` natifs : le JS de l'app pèse environ 2 Ko.
- Nom, slogan, couleur, langue et liens sociaux réglables depuis le `.env` (marque blanche).
- Traduction française complète, recherche rapide sur l'accueil, navigation SPA.
- Appels à l'API Discord centralisés avec timeouts courts, retry sur 429/5xx et cache.

## Stack

| | |
|---|---|
| Back | PHP 8.2+ · **Laravel 12** · **Livewire 3** |
| Front | **Vite 6** · **Tailwind CSS 4** · Alpine.js (fourni par Livewire) |
| Données | SQLite en local · PostgreSQL + Redis/Dragonfly en production |
| Déploiement | Docker · docker-compose · Docker Swarm (`discordlookup-stack.yml`) · Helm (Kubernetes) · GitHub Actions → GHCR |

## Outils

- **Recherche rapide** sur l'accueil : colle un ID ou un lien d'invitation, l'outil adapté est proposé (historique local, raccourci <kbd>/</kbd>)
- Recherche d'utilisateur / serveur / application, résolveur d'invitation
- Décodeur de snowflake, styles d'horodatage, distance entre snowflakes
- Liste de tes serveurs (connexion Discord), expériences Discord
- Calculateurs de permissions, de shard, MurmurHash3 · suppression de webhook · vérification de domaine

## Prérequis

- En local : PHP 8.2+ (ex. Laragon), Composer, Node 20+
- En production : Docker + docker-compose (ou un cluster Kubernetes avec Helm)
- Une application Discord (client ID, client secret, token de bot) : https://discord.com/developers/applications

## Installation en local

```bash
git clone https://github.com/knyq/iblislookup.git
cd iblislookup
composer install
npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
composer run dev
```

Le site est alors sur http://127.0.0.1:8000 (serveur PHP + Vite en parallèle). Pour un build de production : `npm run build`.

## Déploiement avec Docker

```
                 ┌──────────────────────────── réseau Docker « discordlookup » ───────────────────────────┐
 Internet ──► reverse proxy ──► 127.0.0.1:8080 ──► website (Laravel)  ──► postgres:17   (volume postgres)  │
 (HTTPS)      (Nginx, Caddy,    │                        │                                                 │
              Traefik…)         │                        └──────────────► dragonfly     (cache + sessions) │
                                └──────────────────────────────────────────────────────────────────────────┘
```

1. Remplace toutes les valeurs `CHANGE_ME` de `docker-compose.yml` (mots de passe PostgreSQL et Dragonfly, client ID Discord) et renseigne `APP_KEY`, `APP_URL`, `DISCORD_CLIENT_SECRET` et `DISCORD_BOT_TOKEN`.
2. Lance :
   ```bash
   docker compose up -d --build
   ```
3. Le site écoute sur `127.0.0.1:8080` : place un reverse proxy HTTPS devant.

Le workflow GitHub Actions `ci-docker-publish.yml` construit l'image (amd64 + arm64) et la publie sur `ghcr.io/knyq/iblislookup` à chaque push sur `main`. Un chart Helm est fourni dans `.helm/` pour Kubernetes.

## Personnalisation

Tout se règle dans `.env` :

| Variable | Rôle |
|---|---|
| `APP_NAME` | Nom affiché partout (logo, titres, méta). Un nom finissant par « Lookup » est mis en valeur automatiquement. |
| `APP_TAGLINE` | Slogan de l'accueil et du pied de page |
| `APP_LOCALE` | Langue par défaut (`fr`, `en`, `de`, `it`) ; les visiteurs peuvent changer via le sélecteur |
| `APP_THEME_COLOR` | Couleur du navigateur mobile / embeds |
| `DISCORD_URL`, `GITHUB_URL`, `TWITTER_URL` | Liens sociaux (masqués s'ils sont vides) |
| `DISCORD_CLIENT_ID`, `DISCORD_CLIENT_SECRET`, `DISCORD_BOT_TOKEN` | Ton application Discord (connexion + lookups) |

- Couleurs et composants (`.card`, `.btn-primary`, `.input`…) : `resources/css/app.css` (bloc `@theme`)
- Logo : `public/images/branding/icon.svg`, puis `npm run icons` pour régénérer les PNG
- Traductions : `lang/*.json` ; `php scripts/missing-translations.php fr` liste les textes non traduits

## État

Testé en local (PHP 8.3, SQLite) : migrations OK, pages d'accueil, snowflake, serveur et aide en HTTP 200. Les recherches qui appellent l'API Discord demandent un token de bot. Le déploiement Docker n'a pas été retesté après le passage aux valeurs d'exemple.

## Licence

[AGPL-3.0](LICENSE). Code d'origine © les contributeurs de DiscordLookup ; modifications © 2026 knyq.

IblisLookup n'est ni affilié, ni associé, ni approuvé par Discord Inc.

---

<a id="en"></a>

## 🇬🇧 English

[🇫🇷 Français](#fr) · **🇬🇧 English**

The Discord toolbox: snowflake decoder, user / server / application lookup, invite resolver, Discord experiments and more.

> A modernised, customisable version of [DiscordLookup](https://github.com/discordlookup/discordlookup), licensed under **AGPL-3.0**.
> If you host a modified version publicly, the license requires you to publish its source code.

### What changed compared to DiscordLookup

- Upgraded to **Laravel 12**, **Livewire 3**, **Vite 6** and **Tailwind CSS 4** (Laravel Mix and Tailwind 3 removed).
- jQuery, moment.js, lodash and jszip replaced by native `fetch` and `Intl`: the app's JS is about 2 KB.
- Name, tagline, colour, language and social links configurable from `.env` (white-label).
- Full French translation, quick search on the home page, SPA navigation.
- Centralised Discord API calls with short timeouts, retry on 429/5xx and caching.

### Stack

PHP 8.2+ · Laravel 12 · Livewire 3 · Vite 6 · Tailwind CSS 4 · SQLite (local) · PostgreSQL + Redis/Dragonfly (production) · Docker · docker-compose · Docker Swarm · Helm · GitHub Actions → GHCR

### Requirements

- Local: PHP 8.2+ (e.g. Laragon), Composer, Node 20+
- Production: Docker + docker-compose (or a Kubernetes cluster with Helm)
- A Discord application (client ID, client secret, bot token): https://discord.com/developers/applications

### Local installation

```bash
git clone https://github.com/knyq/iblislookup.git
cd iblislookup
composer install
npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
composer run dev
```

The site runs on http://127.0.0.1:8000 (PHP server + Vite in parallel). Production build: `npm run build`.

### Docker deployment

See the diagram in the French section.

1. Replace every `CHANGE_ME` value in `docker-compose.yml` (PostgreSQL and Dragonfly passwords, Discord client ID) and set `APP_KEY`, `APP_URL`, `DISCORD_CLIENT_SECRET` and `DISCORD_BOT_TOKEN`.
2. Run:
   ```bash
   docker compose up -d --build
   ```
3. The site listens on `127.0.0.1:8080`: put an HTTPS reverse proxy in front of it.

The `ci-docker-publish.yml` GitHub Actions workflow builds the image (amd64 + arm64) and pushes it to `ghcr.io/knyq/iblislookup` on every push to `main`. A Helm chart is provided in `.helm/` for Kubernetes.

### Customisation

Everything is set in `.env`: `APP_NAME`, `APP_TAGLINE`, `APP_LOCALE` (`fr`, `en`, `de`, `it`), `APP_THEME_COLOR`, social links (`DISCORD_URL`, `GITHUB_URL`, `TWITTER_URL`) and your Discord application (`DISCORD_CLIENT_ID`, `DISCORD_CLIENT_SECRET`, `DISCORD_BOT_TOKEN`). Colours and components live in `resources/css/app.css`, translations in `lang/*.json`.

### Status

Tested locally (PHP 8.3, SQLite): migrations OK, home, snowflake, server and help pages return HTTP 200. Lookups that call the Discord API need a bot token. The Docker deployment was not re-tested after switching to example values.

### License

[AGPL-3.0](LICENSE). Original code © DiscordLookup contributors; modifications © 2026 knyq.

IblisLookup is not affiliated with, associated with or endorsed by Discord Inc.
