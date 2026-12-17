# syntax=docker/dockerfile:1.7

# Stage 1: Build frontend assets
FROM node:26-alpine AS frontend-builder
WORKDIR /app

# Restore npm cache early so source changes don't bust dependency install.
COPY package.json package-lock.json ./
RUN npm ci

# Copy only the files Vite needs for the build, so PHP-only changes don't
# invalidate the frontend build layer.
COPY vite.config.* ./
COPY postcss.config.* ./
COPY tailwind.config.* ./
COPY tsconfig.json ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# Stage 2: PHP application
FROM dunglas/frankenphp:1-php8.4

WORKDIR /app

# CVE-2026-109618 / CVE-2026-109619 (RCE via PHP's longjmp-based OOM and
# fatal-error handling, CVSS 9.2, exploited in the wild). Fixed in PHP 8.4.27.
# PHP is compiled into the FrankenPHP base image, not installed from apt, so
# the `apt-get upgrade` below cannot patch it — only a rebuilt base image can.
# Fail the build rather than ship a vulnerable runtime; the guard clears itself
# as soon as the build pulls a base image with a patched PHP.
# Raised to the latest 8.4 patch release so a stale cached base image can't
# silently ship an older PHP.
ARG MIN_PHP_VERSION=8.4.29

RUN set -eu; \
    actual="$(php -r 'echo PHP_VERSION;')"; \
    if [ "$(php -r 'echo version_compare(PHP_VERSION, "'"${MIN_PHP_VERSION}"'", ">=") ? "ok" : "old";')" != "ok" ]; then \
        echo "FATAL: base image ships PHP ${actual}, need >= ${MIN_PHP_VERSION}." >&2; \
        echo "Wait for dunglas/frankenphp to republish 1-php8.4, then rebuild with --pull." >&2; \
        exit 1; \
    fi

RUN install-php-extensions \
    pdo_mysql \
    redis \
    intl \
    gd \
    opcache \
    pcntl \
    zip

# Busted daily by the CI workflow (and on every local build that passes a new
# value) so `apt-get upgrade` actually re-runs. Without this the layer is served
# from the BuildKit cache indefinitely and the image silently keeps shipping
# Debian packages with published CVEs, even though the upgrade step is right
# here — which is exactly what the Trivy gate caught.
ARG APT_REFRESH=0

RUN echo "apt refresh: ${APT_REFRESH}" \
    && apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        curl \
        # Browsershot (spatie/laravel-pdf) renders report PDFs via a headless
        # browser at runtime — it needs Node.js and a Chromium binary. Chromium
        # lands at /usr/bin/chromium, matching config/laravel-pdf.php's default
        # chrome_path. Fonts avoid tofu boxes in rendered PDFs.
        chromium \
        fonts-liberation \
        fonts-noto-color-emoji \
        nodejs \
        npm \
    # linux-libc-dev (kernel headers) is pulled in as a build-time dependency
    # but is not needed at runtime. Purge it so the image isn't flagged for
    # kernel CVEs that don't apply to a PHP container (Trivy scan gate).
    && (apt-get purge -y linux-libc-dev || true) \
    && apt-get autoremove -y \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Browsershot resolves Puppeteer via `npm root -g`, so install it globally.
# Skip Puppeteer's own Chromium download — we use the system chromium above
# (config chrome_path=/usr/bin/chromium, no_sandbox=true).
ENV PUPPETEER_SKIP_DOWNLOAD=true

# Pin to the exact version the app resolves to, instead of whatever `latest`
# happens to be at build time. Two reasons: the global install must not drift to
# a different major than the `puppeteer` dependency Browsershot is tested
# against, and an unpinned install breaks the build whenever npm serves a
# release whose `puppeteer-core` pin is not published yet — that race turned CI
# red once already (ETARGET: no matching version for puppeteer-core@25.12.0).
# Reading the lockfile keeps this in sync automatically on every npm bump.
COPY package.json package-lock.json ./
RUN PUPPETEER_VERSION="$(node -p "require('./package-lock.json').packages['node_modules/puppeteer'].version")" \
    && npm install -g "puppeteer@${PUPPETEER_VERSION}" \
    && npm cache clean --force

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

COPY . .
COPY --from=frontend-builder /app/public/build /app/public/build
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh \
    && composer dump-autoload --optimize --classmap-authoritative --no-dev \
    && chown -R www-data:www-data /app

USER www-data

EXPOSE 8000

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -fsS http://127.0.0.1:8000/up || exit 1

ENTRYPOINT ["/entrypoint.sh"]
CMD ["php", "artisan", "octane:start", "--server=frankenphp", "--host=0.0.0.0", "--port=8000"]
