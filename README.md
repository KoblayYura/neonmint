# NEONMINT — NFT-маркетплейс на WordPress

Навчальний проєкт: український NFT-магазин на **WordPress + WooCommerce** з власною темою на **Tailwind CSS v4** і власним плагіном **CRM**.

## Що всередині

| Шлях | Що це |
|---|---|
| `www/wp-content/themes/crm/` | Тема **NEONMINT**: темний неоновий дизайн, анімації, плаваючі елементи, лендинг, каталог, кабінет і профіль, стилізовані сторінки входу/реєстрації |
| `www/wp-content/themes/crm/assets/css/input.css` | Вхідний файл Tailwind (кольори, анімації, компоненти, стилі WooCommerce) |
| `www/wp-content/themes/crm/assets/css/tailwind.css` | Зібраний CSS (готовий до роботи без збірки) |
| `www/wp-content/plugins/crm-core/` | Плагін **CRM Core**: клієнти та угоди, огляд, ролі, синхронізація із замовленнями WooCommerce через хуки, WP-CLI-команди |
| `www/wp-content/mu-plugins/local-mail-catcher.php` | Лише для локальної розробки: перехоплює листи і показує їх в адмінці («Інструменти → Пошта (локально)») |
| `tailwind-build.bat`, `tailwind-watch.bat` | Збірка CSS (Tailwind standalone CLI, без Node.js) |
| `start.bat`, `stop.bat`, `console.bat` | Запуск/зупинка локального стеку Apache + MySQL і консоль з `php`, `wp`, `mysql` |

Ядро WordPress, WooCommerce, база даних, `wp-config.php` і завантаження в репозиторій **не входять**.

## Можливості

- **Лендинг:** hero з плаваючими NFT-картками і паралаксом, бігучий рядок, трендові дропи з WooCommerce, live-аукціон з таймером, «Як це працює», 3 рівні доступу (Explorer / Collector / Creator), CTA.
- **Хедер:** меню, кошик з AJAX-лічильником, аватар з випадним меню «Кабінет / Профіль» при наведенні.
- **Кабінет:** рівень доступу, статистика покупок, «Моя колекція» з куплених NFT.
- **CRM:** кожне замовлення WooCommerce створює клієнта й угоду; етап угоди змінюється разом зі статусом замовлення. Власні хуки: `crm_client_created`, `crm_deal_created`, `crm_deal_stage_changed`, фільтр `crm_deal_stages`.
- **Оплата:** WooCommerce + LiqPay (плагін *morkva Payment Gateway for LiqPay*) і оплата при отриманні.

## Як розгорнути локально

Потрібно: PHP 8.3+ (розширення mysqli, curl, gd, intl, mbstring, openssl, zip, OPcache), MySQL 8 / MariaDB, Apache з `mod_rewrite` (або інший веб-сервер з «гарними» посиланнями).

1. Встановіть WordPress 7.x і WooCommerce (українська локаль — за бажанням).
2. Скопіюйте з репозиторію:
   - `www/wp-content/themes/crm` → `wp-content/themes/crm`
   - `www/wp-content/plugins/crm-core` → `wp-content/plugins/crm-core`
   - (необов'язково) `www/wp-content/mu-plugins/local-mail-catcher.php`
3. Активуйте тему і плагін:
   ```bash
   wp theme activate crm
   wp plugin activate woocommerce crm-core
   ```
4. Створіть сторінки зі slug `about`, `cabinet`, `profile` і сторінку «Головна» як статичну головну; призначте меню в «Вигляд → Меню» (розташування «Меню в хедері» і «Меню у футері»).
5. Перенести наявні замовлення в CRM: `wp crm sync-orders`, статистика: `wp crm stats`.

## Збірка CSS

Шаблони використовують утиліти Tailwind, тому після зміни класів CSS треба перезібрати.

1. Завантажте [Tailwind standalone CLI](https://github.com/tailwindlabs/tailwindcss/releases/latest) (`tailwindcss-windows-x64.exe`) у `tools/tailwindcss.exe`.
2. Під час розробки: `tailwind-watch.bat`; разова мінімізована збірка: `tailwind-build.bat`.

Важливо: стилі WooCommerce в `input.css` навмисно **поза** `@layer` (обгорнуті в `:root { … }`), бо CSS у шарі завжди слабший за звичайний CSS WooCommerce.

## Ліцензія

Навчальний проєкт, використовуйте вільно.
