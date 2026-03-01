<?php
declare(strict_types=1);

session_start();

const SUPPORTED_LANGS = ['ru', 'en'];

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function currentPath(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        return '/';
    }
    return $path;
}

function siteData(string $lang): array
{
    $common = [
        'services' => [
            [
                'slug' => 'debugging',
                'price_type' => 'from',
                'image' => '/assets/service-debugging.png',
            ],
            [
                'slug' => 'code-review',
                'price_type' => 'from',
                'image' => '/assets/service-debugging.png',
            ],
            [
                'slug' => 'interview',
                'price_type' => 'fixed',
                'image' => '/assets/blog-interview-prep.png',
            ],
            [
                'slug' => 'learning',
                'price_type' => 'fixed',
                'image' => '/assets/blog-interview-prep.png',
            ],
            [
                'slug' => 'web-help',
                'price_type' => 'negotiable',
                'image' => '/assets/case-gallery-architecture.png',
            ],
        ],
        'cases' => [
            [
                'slug' => 'bugfix-payment',
                'language' => 'PHP',
                'type' => 'debug',
                'level' => 'advanced',
                'images' => ['/assets/case-payment-fix.png', '/assets/case-gallery-architecture.png'],
            ],
            [
                'slug' => 'legacy-refactor',
                'language' => 'PHP',
                'type' => 'feature',
                'level' => 'advanced',
                'images' => ['/assets/case-gallery-architecture.png', '/assets/service-debugging.png'],
            ],
            [
                'slug' => 'api-performance',
                'language' => 'Python',
                'type' => 'review',
                'level' => 'mid',
                'images' => ['/assets/hero-codeaid.png', '/assets/case-gallery-architecture.png'],
            ],
            [
                'slug' => 'frontend-rescue',
                'language' => 'JS',
                'type' => 'ui',
                'level' => 'mid',
                'images' => ['/assets/hero-codeaid.png', '/assets/service-debugging.png'],
            ],
            [
                'slug' => 'sql-cleanup',
                'language' => 'SQL',
                'type' => 'db',
                'level' => 'basic',
                'images' => ['/assets/case-gallery-architecture.png', '/assets/service-debugging.png'],
            ],
            [
                'slug' => 'interview-boost',
                'language' => 'C#',
                'type' => 'learning',
                'level' => 'basic',
                'images' => ['/assets/blog-interview-prep.png', '/assets/hero-codeaid.png'],
            ],
        ],
        'blog' => [
            ['slug' => 'how-to-debug-php', 'category' => 'php'],
            ['slug' => 'code-review-checklist', 'category' => 'practical'],
            ['slug' => 'interview-algorithms-week', 'category' => 'interview'],
            ['slug' => 'sql-optimization-basics', 'category' => 'db'],
            ['slug' => 'learning-plan-junior', 'category' => 'learning'],
        ],
    ];

    if ($lang === 'ru') {
        return [
            'meta_name' => 'CodeAid Studio',
            'meta_desc' => 'Помощь по программированию: дебаг, ревью, интервью и сопровождение проектов.',
            'logo' => 'CodeAid Studio',
            'cta' => 'Оставить заявку',
            'menu' => [
                'home' => 'Главная',
                'services' => 'Услуги',
                'pricing' => 'Цены',
                'cases' => 'Кейсы',
                'blog' => 'Блог',
                'about' => 'О нас',
                'contact' => 'Контакты',
                'privacy' => 'Политика',
                'terms' => 'Соглашение',
            ],
            'home' => [
                'title' => 'Помогаем с задачами по программированию',
                'subtitle' => 'Разбираем баги, улучшаем код, готовим к интервью и берём сложные задачи в сопровождение.',
                'steps' => ['Запрос и диагностика', 'Оценка и план работ', 'Выполнение и отчёт', 'Поддержка после сдачи'],
                'faq' => [
                    'Можно ли срочный заказ?' => 'Да, есть ускоренный режим и работа в выходные.',
                    'Есть ли договорная цена?' => 'Да, для сложных и больших задач.',
                    'Вы работаете с новичками?' => 'Да, помогаем от базового уровня до middle.',
                    'Даете ли отчёт?' => 'Да, фиксируем проделанную работу и рекомендации.',
                    'Можно ли только консультацию?' => 'Да, доступны сессии 30 и 60 минут.',
                    'Какие языки поддерживаете?' => 'PHP, Python, JS/TS, SQL, C# и др.',
                    'Как быстро отвечаете?' => 'Обычно в течение 15-60 минут в рабочее время.',
                    'Можно ли с NDA?' => 'Да, при необходимости подписываем NDA.',
                    'Есть поддержка после сдачи?' => 'Да, есть варианты пост-поддержки.',
                    'Можно ли оплатить по этапам?' => 'Да, для долгих задач доступна поэтапная оплата.',
                ],
            ],
            'services_text' => [
                'debugging' => ['name' => 'Дебаг и поиск причины бага', 'desc' => 'Находим источник проблемы и стабилизируем поведение системы.'],
                'code-review' => ['name' => 'Код-ревью', 'desc' => 'Проверяем качество кода, архитектуру и потенциальные риски.'],
                'interview' => ['name' => 'Подготовка к собеседованию', 'desc' => 'План подготовки, тренировка вопросов и разбор ответов.'],
                'learning' => ['name' => 'Обучение и разбор задач', 'desc' => 'Помощь с учебными проектами и структурированный прогресс.'],
                'web-help' => ['name' => 'Сопровождение веб-проектов', 'desc' => 'Комплексная помощь для живых проектов и команд.'],
            ],
            'pricing' => [
                ['name' => 'Консультация 30 минут', 'value' => '2500 RUB', 'type' => 'фикс'],
                ['name' => 'Дебаг задачи', 'value' => 'от 4000 RUB', 'type' => 'от'],
                ['name' => 'Код-ревью (до 500 строк)', 'value' => 'от 6000 RUB', 'type' => 'от'],
                ['name' => 'Подготовка к собеседованию (пакет)', 'value' => '9000 RUB', 'type' => 'фикс'],
                ['name' => 'Архитектура и рефакторинг большого проекта', 'value' => 'Договорная', 'type' => 'договорная'],
            ],
            'pricing_factors' => ['Сложность задачи', 'Срочность', 'Объем и качество исходного кода', 'Наличие документации'],
            'about' => [
                'title' => 'О команде',
                'text' => 'CodeAid Studio помогает студентам, разработчикам и небольшим командам быстрее решать технические задачи без потери качества.',
            ],
            'contact' => [
                'title' => 'Связаться с нами',
                'text' => 'Оставьте заявку через форму, почту или мессенджер. Ответим в ближайшее время.',
                'email' => 'lerk@joulerk.ru',
                'messenger' => '@codeaid_support',
            ],
            'legal' => [
                'privacy_title' => 'Политика конфиденциальности',
                'terms_title' => 'Пользовательское соглашение',
            ],
            'case_text' => [
                'bugfix-payment' => ['title' => 'Исправление бага оплаты', 'short' => 'Критичный баг в checkout', 'before' => 'Падение платежа на 18% транзакций', 'after' => 'Стабильная оплата 99.3%'],
                'legacy-refactor' => ['title' => 'Рефакторинг legacy-модуля', 'short' => 'Упрощение старого монолита', 'before' => 'Сложно вносить изменения', 'after' => 'Сократили время на фичи на 40%'],
                'api-performance' => ['title' => 'Ускорение API', 'short' => 'Оптимизация запросов и кэша', 'before' => 'Средний ответ 900ms', 'after' => 'Средний ответ 240ms'],
                'frontend-rescue' => ['title' => 'Спасение фронтенда перед релизом', 'short' => 'Исправление UI-регрессий', 'before' => 'Критичные баги на мобильных', 'after' => 'Стабильная версия к дедлайну'],
                'sql-cleanup' => ['title' => 'Чистка SQL и индексов', 'short' => 'Нормализация тяжелых запросов', 'before' => 'Блокировки и таймауты', 'after' => 'Запросы в 3 раза быстрее'],
                'interview-boost' => ['title' => 'Подготовка к тех-интервью', 'short' => 'План и тренировка', 'before' => 'Неструктурированные знания', 'after' => 'Оффер через 5 недель'],
            ],
            'blog_text' => [
                'how-to-debug-php' => ['title' => 'Как эффективно дебажить PHP', 'excerpt' => 'Практический подход к поиску корневой причины.', 'content' => 'Пошагово: воспроизведение, гипотеза, логирование, минимальный фикс.', 'resources' => 'Чеклист, пример логирования и шаблон отчета.'],
                'code-review-checklist' => ['title' => 'Чеклист качественного code review', 'excerpt' => 'Что проверять, чтобы не пропускать риски.', 'content' => 'Сфокусируйтесь на корректности, читаемости и безопасности.', 'resources' => 'PDF-чеклист и пример комментариев в PR.'],
                'interview-algorithms-week' => ['title' => 'Алгоритмы за 7 дней до интервью', 'excerpt' => 'Интенсивный план повторения.', 'content' => 'Повторите массивы, строки, хэши, графы и DP.', 'resources' => 'План по дням и набор задач.'],
                'sql-optimization-basics' => ['title' => 'Основы оптимизации SQL', 'excerpt' => 'Как ускорить запросы без магии.', 'content' => 'Понимайте планы выполнения и строите полезные индексы.', 'resources' => 'Набор примеров EXPLAIN и типовые ошибки.'],
                'learning-plan-junior' => ['title' => 'Учебный план для junior-разработчика', 'excerpt' => 'Как учиться стабильно и без выгорания.', 'content' => 'Четкие цели, практика и маленькие итерации.', 'resources' => 'Трекер прогресса и шаблон weekly review.'],
            ],
            'forms' => [
                'name' => 'Имя',
                'contact' => 'Контакт (email/телефон/telegram)',
                'topic' => 'Тема',
                'description' => 'Описание задачи',
                'attachment' => 'Файл (pdf, png, jpg, txt, zip, до 5MB)',
                'send' => 'Отправить',
                'question' => 'Задать вопрос',
                'calc' => 'Рассчитать стоимость',
                'negotiable' => 'Договорная цена',
                'view' => 'Посмотреть пример',
            ],
            'messages' => [
                'ok' => 'Заявка отправлена. Мы скоро свяжемся с вами.',
                'error' => 'Не удалось отправить заявку. Проверьте поля и повторите.',
                'csrf' => 'Ошибка безопасности. Обновите страницу.',
                'rate' => 'Слишком частые отправки. Подождите 20 секунд.',
            ],
            'buttons' => [
                'more' => 'Подробнее',
                'process' => 'Как проходит работа',
                'gallery' => 'Открыть галерею',
                'request' => 'Запросить оценку',
                'resources' => 'Материалы и примеры',
            ],
            'search_label' => 'Поиск по сайту',
        ] + $common;
    }

    return [
        'meta_name' => 'CodeAid Studio',
        'meta_desc' => 'Programming assistance: debugging, code review, interview prep and project support.',
        'logo' => 'CodeAid Studio',
        'cta' => 'Request help',
        'menu' => [
            'home' => 'Home',
            'services' => 'Services',
            'pricing' => 'Pricing',
            'cases' => 'Cases',
            'blog' => 'Blog',
            'about' => 'About',
            'contact' => 'Contact',
            'privacy' => 'Privacy',
            'terms' => 'Terms',
        ],
        'home' => [
            'title' => 'Programming support for real tasks',
            'subtitle' => 'We debug issues, improve code quality, prepare for interviews and support active projects.',
            'steps' => ['Request and diagnostics', 'Estimate and action plan', 'Delivery and report', 'Post-delivery support'],
            'faq' => [
                'Do you handle urgent tasks?' => 'Yes, urgent mode and weekend support are available.',
                'Do you offer negotiable pricing?' => 'Yes, for complex and large-scope projects.',
                'Can beginners contact you?' => 'Yes, from basic topics to middle-level mentoring.',
                'Do you provide reports?' => 'Yes, we document changes and recommendations.',
                'Can I book only consultation?' => 'Yes, 30 and 60-minute sessions are available.',
                'What languages do you support?' => 'PHP, Python, JS/TS, SQL, C# and more.',
                'How fast do you reply?' => 'Usually within 15-60 minutes during work hours.',
                'Can we work under NDA?' => 'Yes, NDA is available when needed.',
                'Do you offer post-support?' => 'Yes, we have support options after delivery.',
                'Can I pay by milestones?' => 'Yes, milestone payment is possible for long tasks.',
            ],
        ],
        'services_text' => [
            'debugging' => ['name' => 'Debugging and root-cause analysis', 'desc' => 'We isolate failures and stabilize your system behavior.'],
            'code-review' => ['name' => 'Code review', 'desc' => 'We assess quality, architecture and hidden technical risks.'],
            'interview' => ['name' => 'Interview preparation', 'desc' => 'Structured prep plan with mock sessions and feedback.'],
            'learning' => ['name' => 'Learning and task walkthroughs', 'desc' => 'Hands-on guidance for study and growth.'],
            'web-help' => ['name' => 'Web project support', 'desc' => 'Long-term technical assistance for active products.'],
        ],
        'pricing' => [
            ['name' => 'Consultation 30 min', 'value' => '$35', 'type' => 'fixed'],
            ['name' => 'Debugging task', 'value' => 'from $60', 'type' => 'from'],
            ['name' => 'Code review (up to 500 lines)', 'value' => 'from $80', 'type' => 'from'],
            ['name' => 'Interview prep package', 'value' => '$120', 'type' => 'fixed'],
            ['name' => 'Architecture and deep refactor', 'value' => 'Negotiable', 'type' => 'negotiable'],
        ],
        'pricing_factors' => ['Task complexity', 'Urgency', 'Codebase quality', 'Documentation availability'],
        'about' => [
            'title' => 'About team',
            'text' => 'CodeAid Studio helps students, developers and small teams solve technical problems faster without compromising quality.',
        ],
        'contact' => [
            'title' => 'Contact us',
            'text' => 'Leave a request via form, email or messenger. We will respond shortly.',
            'email' => 'lerk@joulerk.ru',
            'messenger' => '@codeaid_support',
        ],
        'legal' => [
            'privacy_title' => 'Privacy Policy',
            'terms_title' => 'Terms of Service',
        ],
        'case_text' => [
            'bugfix-payment' => ['title' => 'Payment bug fix', 'short' => 'Critical checkout issue', 'before' => 'Payment failed for 18% of transactions', 'after' => 'Stable payments at 99.3%'],
            'legacy-refactor' => ['title' => 'Legacy module refactor', 'short' => 'Monolith simplification', 'before' => 'Hard to ship changes', 'after' => 'Feature delivery time reduced by 40%'],
            'api-performance' => ['title' => 'API performance boost', 'short' => 'Query and cache optimization', 'before' => 'Average response 900ms', 'after' => 'Average response 240ms'],
            'frontend-rescue' => ['title' => 'Frontend rescue before release', 'short' => 'UI regressions fixed', 'before' => 'Critical mobile defects', 'after' => 'Stable release in deadline'],
            'sql-cleanup' => ['title' => 'SQL cleanup and indexing', 'short' => 'Heavy query normalization', 'before' => 'Locks and timeouts', 'after' => '3x faster queries'],
            'interview-boost' => ['title' => 'Interview preparation sprint', 'short' => 'Plan and practice sessions', 'before' => 'Unstructured knowledge', 'after' => 'Offer in 5 weeks'],
        ],
        'blog_text' => [
            'how-to-debug-php' => ['title' => 'How to debug PHP effectively', 'excerpt' => 'A practical approach to finding root cause.', 'content' => 'Step-by-step: reproduce, hypothesize, log, patch minimally.', 'resources' => 'Checklist, logging sample and report template.'],
            'code-review-checklist' => ['title' => 'Code review checklist', 'excerpt' => 'What to inspect to catch costly issues.', 'content' => 'Focus on correctness, readability and security first.', 'resources' => 'PDF checklist and sample PR comments.'],
            'interview-algorithms-week' => ['title' => 'Algorithms in 7 days', 'excerpt' => 'Intensive interview prep roadmap.', 'content' => 'Review arrays, strings, hashes, graphs and DP.', 'resources' => 'Daily plan and curated problem list.'],
            'sql-optimization-basics' => ['title' => 'SQL optimization basics', 'excerpt' => 'Speed up queries with clear principles.', 'content' => 'Read execution plans and build meaningful indexes.', 'resources' => 'EXPLAIN examples and common pitfalls.'],
            'learning-plan-junior' => ['title' => 'Learning plan for junior developers', 'excerpt' => 'Steady progress without burnout.', 'content' => 'Set clear goals, practice deliberately, iterate weekly.', 'resources' => 'Progress tracker and weekly review template.'],
        ],
        'forms' => [
            'name' => 'Name',
            'contact' => 'Contact (email/phone/telegram)',
            'topic' => 'Topic',
            'description' => 'Task description',
            'attachment' => 'File (pdf, png, jpg, txt, zip, up to 5MB)',
            'send' => 'Send',
            'question' => 'Ask a question',
            'calc' => 'Estimate cost',
            'negotiable' => 'Negotiable price',
            'view' => 'View example',
        ],
        'messages' => [
            'ok' => 'Request sent successfully. We will contact you soon.',
            'error' => 'Request failed. Please validate fields and try again.',
            'csrf' => 'Security check failed. Refresh the page.',
            'rate' => 'Too many requests. Please wait 20 seconds.',
        ],
        'buttons' => [
            'more' => 'Read more',
            'process' => 'How work goes',
            'gallery' => 'Open gallery',
            'request' => 'Request estimate',
            'resources' => 'Resources and examples',
        ],
        'search_label' => 'Site search',
    ] + $common;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $storageDir = __DIR__ . '/storage';
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $storageDir . '/sitevpn.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            contact TEXT NOT NULL,
            lang TEXT NOT NULL,
            topic TEXT NOT NULL,
            description TEXT NOT NULL,
            attachment_path TEXT,
            status TEXT NOT NULL DEFAULT "new",
            created_at TEXT NOT NULL
        )'
    );
    return $pdo;
}

function saveSubmission(array $payload): void
{
    $stmt = db()->prepare(
        'INSERT INTO submissions (name, contact, lang, topic, description, attachment_path, status, created_at)
         VALUES (:name, :contact, :lang, :topic, :description, :attachment_path, :status, :created_at)'
    );
    $stmt->execute($payload);
}

function allSubmissions(): array
{
    $stmt = db()->query('SELECT * FROM submissions ORDER BY id DESC LIMIT 200');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return is_array($rows) ? $rows : [];
}

function findBySlug(array $items, string $slug): ?array
{
    foreach ($items as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }
    return null;
}

function priceTypeLabel(string $lang, string $type): string
{
    $map = [
        'ru' => ['from' => 'от', 'fixed' => 'фикс', 'negotiable' => 'договорная'],
        'en' => ['from' => 'from', 'fixed' => 'fixed', 'negotiable' => 'negotiable'],
    ];
    return $map[$lang][$type] ?? $type;
}

function baseLangPath(string $lang, string $suffix = ''): string
{
    $suffix = trim($suffix, '/');
    return $suffix === '' ? '/' . $lang : '/' . $lang . '/' . $suffix;
}

function switchLangPath(string $targetLang, array $segments): string
{
    $route = array_slice($segments, 1);
    $path = '/' . $targetLang;
    if (!empty($route)) {
        $path .= '/' . implode('/', $route);
    }
    $query = (string) ($_SERVER['QUERY_STRING'] ?? '');
    return $query !== '' ? $path . '?' . $query : $path;
}

function breadcrumbs(string $lang, array $crumbs): string
{
    if (count($crumbs) < 2) {
        return '';
    }
    $parts = [];
    foreach ($crumbs as $crumb) {
        if (isset($crumb['url'])) {
            $parts[] = '<a href="' . h($crumb['url']) . '">' . h($crumb['label']) . '</a>';
        } else {
            $parts[] = '<span>' . h($crumb['label']) . '</span>';
        }
    }
    return '<nav class="breadcrumbs" aria-label="Breadcrumbs">' . implode(' / ', $parts) . '</nav>';
}

function uploadAttachment(string $field): ?string
{
    if (!isset($_FILES[$field])) {
        return null;
    }
    $file = $_FILES[$field];
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return null;
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return null;
    }

    $name = (string) ($file['name'] ?? '');
    $tmp = (string) ($file['tmp_name'] ?? '');
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowedExt = ['pdf', 'png', 'jpg', 'jpeg', 'txt', 'zip'];
    if (!in_array($ext, $allowedExt, true)) {
        return null;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $tmp) : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    $allowedMime = [
        'application/pdf',
        'image/png',
        'image/jpeg',
        'text/plain',
        'application/zip',
        'application/x-zip-compressed',
    ];
    if (!in_array((string) $mime, $allowedMime, true)) {
        return null;
    }

    $dir = __DIR__ . '/storage/uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $safe = bin2hex(random_bytes(16)) . '.' . $ext;
    $target = $dir . '/' . $safe;
    if (!move_uploaded_file($tmp, $target)) {
        return null;
    }

    return 'storage/uploads/' . $safe;
}

$path = currentPath();
if ($path === '/') {
    redirect('/ru');
}

$segments = array_values(array_filter(explode('/', trim($path, '/')), static fn($segment) => $segment !== ''));
$lang = $segments[0] ?? '';
if (!in_array($lang, SUPPORTED_LANGS, true)) {
    http_response_code(404);
    echo '404';
    exit;
}
setcookie('site_lang', $lang, ['expires' => time() + 86400 * 180, 'path' => '/', 'samesite' => 'Lax']);

$data = siteData($lang);
$route = array_slice($segments, 1);
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($route[0] ?? '') === 'submit') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $_SESSION['flash'] = ['type' => 'error', 'text' => $data['messages']['csrf']];
        redirect(baseLangPath($lang, 'contact'));
    }
    if (!empty($_POST['website'] ?? '')) {
        $_SESSION['flash'] = ['type' => 'error', 'text' => $data['messages']['error']];
        redirect(baseLangPath($lang, 'contact'));
    }
    $lastSubmit = (int) ($_SESSION['last_submit'] ?? 0);
    if ($lastSubmit > 0 && (time() - $lastSubmit) < 20) {
        $_SESSION['flash'] = ['type' => 'error', 'text' => $data['messages']['rate']];
        redirect(baseLangPath($lang, 'contact'));
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $contact = trim((string) ($_POST['contact'] ?? ''));
    $topic = trim((string) ($_POST['topic'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    if ($name === '' || $contact === '' || $topic === '' || $description === '') {
        $_SESSION['flash'] = ['type' => 'error', 'text' => $data['messages']['error']];
        redirect(baseLangPath($lang, 'contact'));
    }

    $attachment = uploadAttachment('attachment');
    saveSubmission([
        ':name' => mb_substr($name, 0, 120),
        ':contact' => mb_substr($contact, 0, 180),
        ':lang' => $lang,
        ':topic' => mb_substr($topic, 0, 200),
        ':description' => mb_substr($description, 0, 3000),
        ':attachment_path' => $attachment,
        ':status' => 'new',
        ':created_at' => date('c'),
    ]);

    $adminEmail = getenv('ADMIN_EMAIL');
    if (!is_string($adminEmail) || $adminEmail === '') {
        $adminEmail = 'lerk@joulerk.ru';
    }
    if (is_string($adminEmail) && $adminEmail !== '') {
        $subject = ($lang === 'ru' ? 'Новая заявка с сайта' : 'New website request');
        $body = "Name: {$name}\nContact: {$contact}\nTopic: {$topic}\nDescription: {$description}\nAttachment: {$attachment}";
        @mail($adminEmail, $subject, $body);
    }

    $_SESSION['last_submit'] = time();
    $_SESSION['flash'] = ['type' => 'ok', 'text' => $data['messages']['ok']];
    redirect(baseLangPath($lang, 'thank-you'));
}

$page = 'home';
$entity = null;
$crumbs = [
    ['label' => $data['menu']['home'], 'url' => baseLangPath($lang)],
];

if (count($route) > 0) {
    $first = $route[0];
    switch ($first) {
        case 'services':
            if (!isset($route[1])) {
                $page = 'services';
                $crumbs[] = ['label' => $data['menu']['services']];
            } else {
                $entity = findBySlug($data['services'], $route[1]);
                if ($entity === null) {
                    $page = 'not-found';
                    break;
                }
                if (!isset($route[2])) {
                    $page = 'service-item';
                    $crumbs[] = ['label' => $data['menu']['services'], 'url' => baseLangPath($lang, 'services')];
                    $crumbs[] = ['label' => $data['services_text'][$entity['slug']]['name']];
                } elseif ($route[2] === 'process') {
                    $page = 'service-process';
                    $crumbs[] = ['label' => $data['menu']['services'], 'url' => baseLangPath($lang, 'services')];
                    $crumbs[] = ['label' => $data['services_text'][$entity['slug']]['name'], 'url' => baseLangPath($lang, 'services/' . $entity['slug'])];
                    $crumbs[] = ['label' => $data['buttons']['process']];
                } else {
                    $page = 'not-found';
                }
            }
            break;
        case 'pricing':
            $page = 'pricing';
            $crumbs[] = ['label' => $data['menu']['pricing']];
            break;
        case 'cases':
            if (!isset($route[1])) {
                $page = 'cases';
                $crumbs[] = ['label' => $data['menu']['cases']];
            } else {
                $entity = findBySlug($data['cases'], $route[1]);
                if ($entity === null) {
                    $page = 'not-found';
                    break;
                }
                if (!isset($route[2])) {
                    $page = 'case-item';
                    $crumbs[] = ['label' => $data['menu']['cases'], 'url' => baseLangPath($lang, 'cases')];
                    $crumbs[] = ['label' => $data['case_text'][$entity['slug']]['title']];
                } elseif ($route[2] === 'details') {
                    if (!isset($route[3])) {
                        $page = 'case-details';
                        $crumbs[] = ['label' => $data['menu']['cases'], 'url' => baseLangPath($lang, 'cases')];
                        $crumbs[] = ['label' => $data['case_text'][$entity['slug']]['title'], 'url' => baseLangPath($lang, 'cases/' . $entity['slug'])];
                        $crumbs[] = ['label' => 'Details'];
                    } elseif ($route[3] === 'gallery') {
                        $page = 'case-gallery';
                        $crumbs[] = ['label' => $data['menu']['cases'], 'url' => baseLangPath($lang, 'cases')];
                        $crumbs[] = ['label' => $data['case_text'][$entity['slug']]['title'], 'url' => baseLangPath($lang, 'cases/' . $entity['slug'])];
                        $crumbs[] = ['label' => 'Details', 'url' => baseLangPath($lang, 'cases/' . $entity['slug'] . '/details')];
                        $crumbs[] = ['label' => $data['buttons']['gallery']];
                    } else {
                        $page = 'not-found';
                    }
                } else {
                    $page = 'not-found';
                }
            }
            break;
        case 'blog':
            if (!isset($route[1])) {
                $page = 'blog';
                $crumbs[] = ['label' => $data['menu']['blog']];
            } else {
                $entity = findBySlug($data['blog'], $route[1]);
                if ($entity === null) {
                    $page = 'not-found';
                    break;
                }
                if (!isset($route[2])) {
                    $page = 'blog-item';
                    $crumbs[] = ['label' => $data['menu']['blog'], 'url' => baseLangPath($lang, 'blog')];
                    $crumbs[] = ['label' => $data['blog_text'][$entity['slug']]['title']];
                } elseif ($route[2] === 'resources') {
                    $page = 'blog-resources';
                    $crumbs[] = ['label' => $data['menu']['blog'], 'url' => baseLangPath($lang, 'blog')];
                    $crumbs[] = ['label' => $data['blog_text'][$entity['slug']]['title'], 'url' => baseLangPath($lang, 'blog/' . $entity['slug'])];
                    $crumbs[] = ['label' => $data['buttons']['resources']];
                } else {
                    $page = 'not-found';
                }
            }
            break;
        case 'about':
            $page = 'about';
            $crumbs[] = ['label' => $data['menu']['about']];
            break;
        case 'contact':
            $page = 'contact';
            $crumbs[] = ['label' => $data['menu']['contact']];
            break;
        case 'privacy':
            $page = 'privacy';
            $crumbs[] = ['label' => $data['menu']['privacy']];
            break;
        case 'terms':
            $page = 'terms';
            $crumbs[] = ['label' => $data['menu']['terms']];
            break;
        case 'thank-you':
            $page = 'thank-you';
            $crumbs[] = ['label' => 'Thank you'];
            break;
        case 'search':
            $page = 'search';
            $crumbs[] = ['label' => $data['search_label']];
            break;
        case 'admin':
            $page = 'admin';
            $crumbs[] = ['label' => 'Admin'];
            break;
        default:
            $page = 'not-found';
            break;
    }
}

$title = $data['meta_name'];
$description = $data['meta_desc'];
$langSwitchRu = switchLangPath('ru', $segments);
$langSwitchEn = switchLangPath('en', $segments);
?>
<!doctype html>
<html lang="<?= h($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (function () {
            try {
                var savedTheme = localStorage.getItem('site-theme');
                var systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = savedTheme === 'dark' || savedTheme === 'light' ? savedTheme : (systemDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <title><?= h($title) ?></title>
    <meta name="description" content="<?= h($description) ?>">
    <meta property="og:title" content="<?= h($title) ?>">
    <meta property="og:description" content="<?= h($description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="/assets/hero-codeaid.png">
    <link rel="stylesheet" href="/public/assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container row">
        <a class="logo" href="<?= h(baseLangPath($lang)) ?>"><?= h($data['logo']) ?></a>
        <nav class="main-nav">
            <a href="<?= h(baseLangPath($lang)) ?>"><?= h($data['menu']['home']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'services')) ?>"><?= h($data['menu']['services']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'pricing')) ?>"><?= h($data['menu']['pricing']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'cases')) ?>"><?= h($data['menu']['cases']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'blog')) ?>"><?= h($data['menu']['blog']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'about')) ?>"><?= h($data['menu']['about']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'contact')) ?>"><?= h($data['menu']['contact']) ?></a>
        </nav>
        <div class="header-actions">
            <a class="lang-switch<?= $lang === 'ru' ? ' active' : '' ?>" href="<?= h($langSwitchRu) ?>">RU</a>
            <a class="lang-switch<?= $lang === 'en' ? ' active' : '' ?>" href="<?= h($langSwitchEn) ?>">EN</a>
            <button class="theme-toggle" id="theme-toggle" type="button" aria-label="<?= h($lang === 'ru' ? 'Переключить тему' : 'Toggle theme') ?>">
                <span id="theme-toggle-label"><?= h($lang === 'ru' ? 'Тема' : 'Theme') ?></span>
            </button>
            <button class="btn" data-modal="modal-request"><?= h($data['cta']) ?></button>
        </div>
    </div>
</header>

<main class="container">
    <?= breadcrumbs($lang, $crumbs) ?>

    <?php if (is_array($flash)): ?>
        <div class="flash <?= h((string) $flash['type']) ?>"><?= h((string) $flash['text']) ?></div>
    <?php endif; ?>

    <?php if ($page === 'home'): ?>
        <section class="hero">
            <div>
                <h1><?= h($data['home']['title']) ?></h1>
                <p><?= h($data['home']['subtitle']) ?></p>
                <div class="row gap">
                    <a class="btn" href="<?= h(baseLangPath($lang, 'services')) ?>"><?= h($data['menu']['services']) ?></a>
                    <button class="btn secondary" data-modal="modal-calc"><?= h($data['forms']['calc']) ?></button>
                </div>
            </div>
            <img src="/assets/hero-codeaid.png" alt="CodeAid Hero">
        </section>

        <section>
            <h2><?= h($data['menu']['services']) ?></h2>
            <div class="grid cards">
                <?php foreach ($data['services'] as $service): ?>
                    <?php $sText = $data['services_text'][$service['slug']]; ?>
                    <article class="card">
                        <img src="<?= h($service['image']) ?>" alt="<?= h($sText['name']) ?>">
                        <h3><?= h($sText['name']) ?></h3>
                        <p><?= h($sText['desc']) ?></p>
                        <a href="<?= h(baseLangPath($lang, 'services/' . $service['slug'])) ?>"><?= h($data['buttons']['more']) ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2><?= h($lang === 'ru' ? 'Как мы работаем' : 'How we work') ?></h2>
            <ol class="steps">
                <?php foreach ($data['home']['steps'] as $step): ?>
                    <li><?= h($step) ?></li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section>
            <h2><?= h($data['menu']['pricing']) ?></h2>
            <table class="pricing-table">
                <thead><tr><th><?= h($lang === 'ru' ? 'Услуга' : 'Service') ?></th><th><?= h($lang === 'ru' ? 'Цена' : 'Price') ?></th><th><?= h($lang === 'ru' ? 'Тип' : 'Type') ?></th></tr></thead>
                <tbody>
                <?php foreach ($data['pricing'] as $row): ?>
                    <tr>
                        <td><?= h($row['name']) ?></td>
                        <td><?= h($row['value']) ?></td>
                        <td><?= h($row['type']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2><?= h($data['menu']['cases']) ?></h2>
            <div class="grid cards">
                <?php foreach (array_slice($data['cases'], 0, 3) as $case): ?>
                    <?php $cText = $data['case_text'][$case['slug']]; ?>
                    <article class="card">
                        <img src="<?= h($case['images'][0]) ?>" alt="<?= h($cText['title']) ?>">
                        <h3><?= h($cText['title']) ?></h3>
                        <p><?= h($cText['short']) ?></p>
                        <div class="card-actions">
                            <a href="<?= h(baseLangPath($lang, 'cases/' . $case['slug'])) ?>"><?= h($data['buttons']['more']) ?></a>
                            <button class="btn secondary" type="button" data-modal="modal-view" data-image="<?= h($case['images'][0]) ?>"><?= h($data['forms']['view']) ?></button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2>FAQ</h2>
            <div class="faq">
                <?php foreach ($data['home']['faq'] as $q => $a): ?>
                    <details>
                        <summary><?= h((string) $q) ?></summary>
                        <p><?= h((string) $a) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
    <?php elseif ($page === 'services'): ?>
        <h1><?= h($data['menu']['services']) ?></h1>
        <div class="grid cards">
            <?php foreach ($data['services'] as $service): ?>
                <?php $sText = $data['services_text'][$service['slug']]; ?>
                <article class="card">
                    <img src="<?= h($service['image']) ?>" alt="<?= h($sText['name']) ?>">
                    <h2><?= h($sText['name']) ?></h2>
                    <p><?= h($sText['desc']) ?></p>
                    <p><strong><?= h(priceTypeLabel($lang, $service['price_type'])) ?></strong></p>
                    <a href="<?= h(baseLangPath($lang, 'services/' . $service['slug'])) ?>"><?= h($data['buttons']['more']) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php elseif ($page === 'service-item' && is_array($entity)): ?>
        <?php $serviceText = $data['services_text'][$entity['slug']]; ?>
        <h1><?= h($serviceText['name']) ?></h1>
        <img class="feature-img" src="<?= h($entity['image']) ?>" alt="<?= h($serviceText['name']) ?>">
        <p><?= h($serviceText['desc']) ?></p>
        <p><?= h($lang === 'ru' ? 'Тип цены:' : 'Price type:') ?> <strong><?= h(priceTypeLabel($lang, $entity['price_type'])) ?></strong></p>
        <div class="row gap">
            <a class="btn" href="<?= h(baseLangPath($lang, 'services/' . $entity['slug'] . '/process')) ?>"><?= h($data['buttons']['process']) ?></a>
            <?php if ($entity['price_type'] === 'negotiable'): ?>
                <button class="btn secondary" data-modal="modal-negotiable"><?= h($data['forms']['negotiable']) ?></button>
            <?php else: ?>
                <button class="btn secondary" data-modal="modal-request"><?= h($data['buttons']['request']) ?></button>
            <?php endif; ?>
        </div>
    <?php elseif ($page === 'service-process' && is_array($entity)): ?>
        <?php $serviceText = $data['services_text'][$entity['slug']]; ?>
        <h1><?= h($serviceText['name']) ?>: <?= h($data['buttons']['process']) ?></h1>
        <ol class="steps">
            <li><?= h($lang === 'ru' ? 'Уточняем задачу и критерии готовности.' : 'Clarify goals and acceptance criteria.') ?></li>
            <li><?= h($lang === 'ru' ? 'Оцениваем сроки и бюджет.' : 'Estimate timeline and budget.') ?></li>
            <li><?= h($lang === 'ru' ? 'Выполняем работу с промежуточной коммуникацией.' : 'Deliver with transparent progress updates.') ?></li>
            <li><?= h($lang === 'ru' ? 'Проводим финальную проверку и передаем отчет.' : 'Run final checks and provide report.') ?></li>
        </ol>
        <button class="btn" data-modal="modal-request"><?= h($data['cta']) ?></button>
    <?php elseif ($page === 'pricing'): ?>
        <h1><?= h($data['menu']['pricing']) ?></h1>
        <table class="pricing-table">
            <thead><tr><th><?= h($lang === 'ru' ? 'Услуга' : 'Service') ?></th><th><?= h($lang === 'ru' ? 'Цена' : 'Price') ?></th><th><?= h($lang === 'ru' ? 'Тип' : 'Type') ?></th></tr></thead>
            <tbody>
            <?php foreach ($data['pricing'] as $row): ?>
                <tr>
                    <td><?= h($row['name']) ?></td>
                    <td><?= h($row['value']) ?></td>
                    <td><?= h($row['type']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <h2><?= h($lang === 'ru' ? 'Что влияет на цену' : 'What affects pricing') ?></h2>
        <ul>
            <?php foreach ($data['pricing_factors'] as $factor): ?>
                <li><?= h($factor) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($page === 'cases'): ?>
        <h1><?= h($data['menu']['cases']) ?></h1>
        <form class="filters" method="get" action="<?= h(baseLangPath($lang, 'cases')) ?>">
            <label><?= h($lang === 'ru' ? 'Язык' : 'Language') ?> <input type="text" name="language" value="<?= h((string) ($_GET['language'] ?? '')) ?>"></label>
            <label><?= h($lang === 'ru' ? 'Тип' : 'Type') ?> <input type="text" name="type" value="<?= h((string) ($_GET['type'] ?? '')) ?>"></label>
            <label><?= h($lang === 'ru' ? 'Сложность' : 'Level') ?> <input type="text" name="level" value="<?= h((string) ($_GET['level'] ?? '')) ?>"></label>
            <button class="btn secondary" type="submit"><?= h($lang === 'ru' ? 'Фильтровать' : 'Filter') ?></button>
        </form>
        <div class="grid cards">
            <?php
            $languageFilter = strtolower(trim((string) ($_GET['language'] ?? '')));
            $typeFilter = strtolower(trim((string) ($_GET['type'] ?? '')));
            $levelFilter = strtolower(trim((string) ($_GET['level'] ?? '')));
            foreach ($data['cases'] as $case):
                if ($languageFilter !== '' && strtolower($case['language']) !== $languageFilter) {
                    continue;
                }
                if ($typeFilter !== '' && strtolower($case['type']) !== $typeFilter) {
                    continue;
                }
                if ($levelFilter !== '' && strtolower($case['level']) !== $levelFilter) {
                    continue;
                }
                $cText = $data['case_text'][$case['slug']];
            ?>
                <article class="card">
                    <img src="<?= h($case['images'][0]) ?>" alt="<?= h($cText['title']) ?>">
                    <h2><?= h($cText['title']) ?></h2>
                    <p><?= h($cText['short']) ?></p>
                    <p><?= h($case['language']) ?> / <?= h($case['type']) ?> / <?= h($case['level']) ?></p>
                    <div class="card-actions">
                        <a href="<?= h(baseLangPath($lang, 'cases/' . $case['slug'])) ?>"><?= h($data['buttons']['more']) ?></a>
                        <button class="btn secondary" type="button" data-modal="modal-view" data-image="<?= h($case['images'][0]) ?>"><?= h($data['forms']['view']) ?></button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php elseif ($page === 'case-item' && is_array($entity)): ?>
        <?php $caseText = $data['case_text'][$entity['slug']]; ?>
        <h1><?= h($caseText['title']) ?></h1>
        <p><?= h($caseText['short']) ?></p>
        <p><strong><?= h($lang === 'ru' ? 'Было:' : 'Before:') ?></strong> <?= h($caseText['before']) ?></p>
        <p><strong><?= h($lang === 'ru' ? 'Стало:' : 'After:') ?></strong> <?= h($caseText['after']) ?></p>
        <div class="grid two">
            <?php foreach ($entity['images'] as $img): ?>
                <button class="image-btn" type="button" data-modal="modal-view" data-image="<?= h($img) ?>"><img src="<?= h($img) ?>" alt="<?= h($caseText['title']) ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="row gap">
            <a class="btn" href="<?= h(baseLangPath($lang, 'cases/' . $entity['slug'] . '/details')) ?>">Details</a>
            <button class="btn secondary" data-modal="modal-request"><?= h($data['buttons']['request']) ?></button>
        </div>
    <?php elseif ($page === 'case-details' && is_array($entity)): ?>
        <?php $caseText = $data['case_text'][$entity['slug']]; ?>
        <h1><?= h($caseText['title']) ?>: Details</h1>
        <p><?= h($lang === 'ru' ? 'Разбор причин, шагов исправления и контроля качества.' : 'Root-cause breakdown, implementation steps and quality control.') ?></p>
        <a class="btn" href="<?= h(baseLangPath($lang, 'cases/' . $entity['slug'] . '/details/gallery')) ?>"><?= h($data['buttons']['gallery']) ?></a>
    <?php elseif ($page === 'case-gallery' && is_array($entity)): ?>
        <?php $caseText = $data['case_text'][$entity['slug']]; ?>
        <h1><?= h($caseText['title']) ?>: <?= h($data['buttons']['gallery']) ?></h1>
        <div class="grid two">
            <?php foreach ($entity['images'] as $img): ?>
                <button class="image-btn" type="button" data-modal="modal-view" data-image="<?= h($img) ?>"><img src="<?= h($img) ?>" alt="<?= h($caseText['title']) ?>"></button>
            <?php endforeach; ?>
        </div>
        <button class="btn" data-modal="modal-request"><?= h($data['buttons']['request']) ?></button>
    <?php elseif ($page === 'blog'): ?>
        <h1><?= h($data['menu']['blog']) ?></h1>
        <div class="grid cards">
            <?php foreach ($data['blog'] as $post): ?>
                <?php $postText = $data['blog_text'][$post['slug']]; ?>
                <article class="card">
                    <img src="/assets/blog-interview-prep.png" alt="<?= h($postText['title']) ?>">
                    <h2><?= h($postText['title']) ?></h2>
                    <p><?= h($postText['excerpt']) ?></p>
                    <a href="<?= h(baseLangPath($lang, 'blog/' . $post['slug'])) ?>"><?= h($data['buttons']['more']) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php elseif ($page === 'blog-item' && is_array($entity)): ?>
        <?php $postText = $data['blog_text'][$entity['slug']]; ?>
        <h1><?= h($postText['title']) ?></h1>
        <p><?= h($postText['content']) ?></p>
        <div class="row gap">
            <a class="btn" href="<?= h(baseLangPath($lang, 'blog/' . $entity['slug'] . '/resources')) ?>"><?= h($data['buttons']['resources']) ?></a>
            <button class="btn secondary" data-modal="modal-request"><?= h($data['forms']['question']) ?></button>
        </div>
    <?php elseif ($page === 'blog-resources' && is_array($entity)): ?>
        <?php $postText = $data['blog_text'][$entity['slug']]; ?>
        <h1><?= h($postText['title']) ?>: <?= h($data['buttons']['resources']) ?></h1>
        <p><?= h($postText['resources']) ?></p>
        <img class="feature-img" src="/assets/blog-interview-prep.png" alt="<?= h($postText['title']) ?>">
        <button class="btn" data-modal="modal-request"><?= h($data['forms']['question']) ?></button>
    <?php elseif ($page === 'about'): ?>
        <h1><?= h($data['about']['title']) ?></h1>
        <p><?= h($data['about']['text']) ?></p>
    <?php elseif ($page === 'contact'): ?>
        <h1><?= h($data['contact']['title']) ?></h1>
        <p><?= h($data['contact']['text']) ?></p>
        <p>Email: <a href="mailto:<?= h($data['contact']['email']) ?>"><?= h($data['contact']['email']) ?></a></p>
        <p>Telegram: <?= h($data['contact']['messenger']) ?></p>
        <form class="contact-form" method="post" enctype="multipart/form-data" action="<?= h(baseLangPath($lang, 'submit')) ?>">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
            <input class="honeypot" type="text" name="website" autocomplete="off">
            <label><?= h($data['forms']['name']) ?><input type="text" name="name" required></label>
            <label><?= h($data['forms']['contact']) ?><input type="text" name="contact" required></label>
            <label><?= h($data['forms']['topic']) ?><input type="text" name="topic" required></label>
            <label><?= h($data['forms']['description']) ?><textarea name="description" rows="6" required></textarea></label>
            <label><?= h($data['forms']['attachment']) ?><input type="file" name="attachment" accept=".pdf,.png,.jpg,.jpeg,.txt,.zip"></label>
            <button class="btn" type="submit"><?= h($data['forms']['send']) ?></button>
        </form>
    <?php elseif ($page === 'privacy'): ?>
        <h1><?= h($data['legal']['privacy_title']) ?></h1>
        <p><?= h($lang === 'ru' ? 'Мы сохраняем только данные, необходимые для обработки заявки.' : 'We store only data required to process your request.') ?></p>
    <?php elseif ($page === 'terms'): ?>
        <h1><?= h($data['legal']['terms_title']) ?></h1>
        <p><?= h($lang === 'ru' ? 'Используя сайт, вы соглашаетесь с условиями оказания услуг.' : 'By using this website, you agree with service terms.') ?></p>
    <?php elseif ($page === 'thank-you'): ?>
        <h1><?= h($lang === 'ru' ? 'Спасибо!' : 'Thank you!') ?></h1>
        <p><?= h($data['messages']['ok']) ?></p>
        <a class="btn" href="<?= h(baseLangPath($lang)) ?>"><?= h($data['menu']['home']) ?></a>
    <?php elseif ($page === 'search'): ?>
        <?php $q = trim((string) ($_GET['q'] ?? '')); ?>
        <h1><?= h($data['search_label']) ?></h1>
        <form method="get" action="<?= h(baseLangPath($lang, 'search')) ?>">
            <input type="text" name="q" value="<?= h($q) ?>" placeholder="<?= h($lang === 'ru' ? 'Введите запрос' : 'Type query') ?>">
            <button class="btn secondary" type="submit"><?= h($lang === 'ru' ? 'Найти' : 'Search') ?></button>
        </form>
        <?php if ($q !== ''): ?>
            <ul class="search-results">
                <?php foreach ($data['services'] as $service): ?>
                    <?php $s = $data['services_text'][$service['slug']]; ?>
                    <?php if (stripos($s['name'], $q) !== false || stripos($s['desc'], $q) !== false): ?>
                        <li><a href="<?= h(baseLangPath($lang, 'services/' . $service['slug'])) ?>"><?= h($s['name']) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php foreach ($data['cases'] as $case): ?>
                    <?php $c = $data['case_text'][$case['slug']]; ?>
                    <?php if (stripos($c['title'], $q) !== false || stripos($c['short'], $q) !== false): ?>
                        <li><a href="<?= h(baseLangPath($lang, 'cases/' . $case['slug'])) ?>"><?= h($c['title']) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php foreach ($data['blog'] as $post): ?>
                    <?php $b = $data['blog_text'][$post['slug']]; ?>
                    <?php if (stripos($b['title'], $q) !== false || stripos($b['excerpt'], $q) !== false): ?>
                        <li><a href="<?= h(baseLangPath($lang, 'blog/' . $post['slug'])) ?>"><?= h($b['title']) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php elseif ($page === 'admin'): ?>
        <?php
        $adminAuthed = (bool) ($_SESSION['admin_ok'] ?? false);
        $adminPassword = getenv('ADMIN_PASSWORD');
        if (!is_string($adminPassword) || $adminPassword === '') {
            $adminPassword = 'PASS';
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && (string) ($_POST['admin_action'] ?? '') === 'login') {
            if (hash_equals($adminPassword, (string) ($_POST['password'] ?? ''))) {
                $_SESSION['admin_ok'] = true;
                $adminAuthed = true;
            }
        }
        ?>
        <h1>Admin</h1>
        <?php if (!$adminAuthed): ?>
            <form method="post" class="admin-login">
                <input type="hidden" name="admin_action" value="login">
                <label>Password <input type="password" name="password" required></label>
                <button class="btn" type="submit">Login</button>
            </form>
            <p><?= h($lang === 'ru' ? 'Пароль по умолчанию: PASS (можно переопределить через ADMIN_PASSWORD).' : 'Default password: PASS (can be overridden via ADMIN_PASSWORD).') ?></p>
        <?php else: ?>
            <p><?= h($lang === 'ru' ? 'Последние заявки:' : 'Latest submissions:') ?></p>
            <table class="pricing-table">
                <thead><tr><th>ID</th><th><?= h($data['forms']['name']) ?></th><th><?= h($data['forms']['contact']) ?></th><th><?= h($data['forms']['topic']) ?></th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach (allSubmissions() as $row): ?>
                    <tr>
                        <td><?= h((string) $row['id']) ?></td>
                        <td><?= h((string) $row['name']) ?></td>
                        <td><?= h((string) $row['contact']) ?></td>
                        <td><?= h((string) $row['topic']) ?></td>
                        <td><?= h((string) $row['status']) ?></td>
                        <td><?= h((string) $row['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php else: ?>
        <?php http_response_code(404); ?>
        <h1>404</h1>
        <p><?= h($lang === 'ru' ? 'Страница не найдена.' : 'Page not found.') ?></p>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <div class="container row">
        <span>© <?= date('Y') ?> CodeAid Studio</span>
        <div class="links">
            <a href="<?= h(baseLangPath($lang, 'privacy')) ?>"><?= h($data['menu']['privacy']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'terms')) ?>"><?= h($data['menu']['terms']) ?></a>
            <a href="<?= h(baseLangPath($lang, 'search')) ?>"><?= h($data['search_label']) ?></a>
        </div>
    </div>
</footer>

<div class="modal" id="modal-request" aria-hidden="true">
    <div class="modal-card">
        <button class="modal-close" data-close-modal>&times;</button>
        <h3><?= h($data['cta']) ?></h3>
        <form class="contact-form" method="post" enctype="multipart/form-data" action="<?= h(baseLangPath($lang, 'submit')) ?>">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
            <input class="honeypot" type="text" name="website" autocomplete="off">
            <label><?= h($data['forms']['name']) ?><input type="text" name="name" required></label>
            <label><?= h($data['forms']['contact']) ?><input type="text" name="contact" required></label>
            <label><?= h($data['forms']['topic']) ?><input type="text" name="topic" required></label>
            <label><?= h($data['forms']['description']) ?><textarea name="description" rows="5" required></textarea></label>
            <label><?= h($data['forms']['attachment']) ?><input type="file" name="attachment" accept=".pdf,.png,.jpg,.jpeg,.txt,.zip"></label>
            <button class="btn" type="submit"><?= h($data['forms']['send']) ?></button>
        </form>
    </div>
</div>

<div class="modal" id="modal-calc" aria-hidden="true">
    <div class="modal-card">
        <button class="modal-close" data-close-modal>&times;</button>
        <h3><?= h($data['forms']['calc']) ?></h3>
        <div class="quiz">
            <label><?= h($lang === 'ru' ? 'Тип задачи' : 'Task type') ?>
                <select><option>Debug</option><option>Review</option><option>Interview</option><option>Learning</option></select>
            </label>
            <label><?= h($lang === 'ru' ? 'Срочность' : 'Urgency') ?>
                <select><option><?= h($lang === 'ru' ? 'Обычная' : 'Normal') ?></option><option><?= h($lang === 'ru' ? 'Срочная' : 'Urgent') ?></option></select>
            </label>
            <label><?= h($lang === 'ru' ? 'Язык программирования' : 'Programming language') ?>
                <input type="text" placeholder="PHP / Python / JS">
            </label>
            <label><?= h($lang === 'ru' ? 'Объем' : 'Scope') ?>
                <input type="text" placeholder="<?= h($lang === 'ru' ? 'Например: 3 модуля' : 'e.g. 3 modules') ?>">
            </label>
            <button class="btn" data-modal="modal-request"><?= h($data['buttons']['request']) ?></button>
        </div>
    </div>
</div>

<div class="modal" id="modal-negotiable" aria-hidden="true">
    <div class="modal-card">
        <button class="modal-close" data-close-modal>&times;</button>
        <h3><?= h($data['forms']['negotiable']) ?></h3>
        <p><?= h($lang === 'ru' ? 'Стоимость формируется после уточнения сложности и объема.' : 'Price is calculated after clarifying complexity and scope.') ?></p>
        <button class="btn" data-modal="modal-request"><?= h($data['buttons']['request']) ?></button>
    </div>
</div>

<div class="modal" id="modal-view" aria-hidden="true">
    <div class="modal-card modal-wide">
        <button class="modal-close" data-close-modal>&times;</button>
        <h3><?= h($data['forms']['view']) ?></h3>
        <img id="modal-view-image" src="/assets/case-payment-fix.png" alt="Case preview">
    </div>
</div>

<script src="/public/assets/app.js"></script>
</body>
</html>
