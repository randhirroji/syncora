<?php

namespace Database\Seeders;

use App\Models\Page_placeholder;
use Illuminate\Database\Seeder;
use ReflectionMethod;

class PagePlaceholderSeeder extends Seeder
{
    /**
     * Scan GET routes and their Blade views to seed missing page-wise placeholders idempotently.
     */
    public function run(): void
    {
        Page_placeholder::ensureTableExists();

        foreach ($this->collectPlaceholderRows() as $row) {
            Page_placeholder::firstOrCreate(
                [
                    'page_url' => $row['page_url'],
                    'field_key' => $row['field_key'],
                ],
                [
                    'page_name' => $row['page_name'],
                    'field_label' => $row['field_label'],
                    'placeholder_text' => $row['placeholder_text'],
                    'status' => 1,
                ]
            );
        }
    }

    /**
     * Build normalized placeholder records grouped per route URL across the application.
     */
    public function collectPlaceholderRows(): array
    {
        $base = base_path();
        $routeToView = $this->mapRoutesToViews();
        $records = [];

        foreach ($routeToView as $uri => $views) {
            $normUrl = Page_placeholder::normalizePageUrl($uri);
            if ($normUrl === 'page-placeholder' || str_starts_with($normUrl, 'page-placeholder/')) {
                continue;
            }

            $files = [];
            $visited = [];
            foreach (array_unique($views) as $viewKey) {
                $files += $this->collectViewWithIncludes($viewKey, $base, $visited);
            }
            if (empty($files)) {
                continue;
            }

            $pageName = $this->resolvePageName($files, $normUrl);
            $labels = $this->extractLabels($files);
            $seenFields = [];

            foreach ($files as $content) {
                $this->extractPaginationSearchPlaceholders($content, $normUrl, $pageName, $seenFields, $records);
                $this->extractInputAndTextareaPlaceholders($content, $normUrl, $pageName, $labels, $seenFields, $records);
                $this->extractSelectPlaceholders($content, $normUrl, $pageName, $labels, $seenFields, $records);
            }
        }

        return $records;
    }

    private function mapRoutesToViews(): array
    {
        $routes = app('router')->getRoutes()->getRoutesByMethod()['GET'] ?? [];
        $routeToView = [];

        foreach ($routes as $uri => $route) {
            $action = $route->getActionName();
            if (!str_contains($action, '@')) {
                continue;
            }
            [$class, $method] = explode('@', $action);
            if (!class_exists($class) || !method_exists($class, $method)) {
                continue;
            }

            $ref = new ReflectionMethod($class, $method);
            $lines = @file($ref->getFileName());
            if (!$lines) {
                continue;
            }

            $body = implode('', array_slice($lines, $ref->getStartLine() - 1, $ref->getEndLine() - $ref->getStartLine() + 1));
            if (preg_match_all('/view\(\s*[\'"]([a-zA-Z0-9_.-]+)[\'"]/', $body, $matches)) {
                foreach ($matches[1] as $viewName) {
                    $routeToView[$uri][] = $viewName;
                }
            }
        }

        $explicit = [
            'user' => ['login.user'],
            'login' => ['login.user'],
            'super_admin' => ['login.super_admin'],
            'company' => ['login.company'],
            'dashboard/user' => ['dashboard.user'],
            'profile' => ['profile.company', 'profile.user'],
            'edit-setting' => ['setting.edit_setting'],
            'issue/add' => ['issue.add'],
            'issue/edit' => ['issue.edit'],
            'user_task/add' => ['user_task.add'],
            'user_task/edit' => ['user_task.edit'],
            'birthday' => ['birthday.list'],
        ];

        foreach ($explicit as $uri => $views) {
            foreach ($views as $viewName) {
                $routeToView[$uri][] = $viewName;
            }
        }

        return $routeToView;
    }

    private function collectViewWithIncludes(string $viewKey, string $base, array &$visited): array
    {
        if (isset($visited[$viewKey])) {
            return [];
        }
        $visited[$viewKey] = true;

        $path = $base . '/resources/views/' . str_replace('.', '/', $viewKey) . '.blade.php';
        if (!file_exists($path)) {
            return [];
        }

        $content = file_get_contents($path);
        $files = [$path => $content];

        if (preg_match_all('/@include\(\s*[\'"]([a-zA-Z0-9_.-]+)[\'"]/', $content, $matches)) {
            foreach ($matches[1] as $inc) {
                if (
                    str_starts_with($inc, 'partials.pagination_') ||
                    str_starts_with($inc, 'partials.status_filter') ||
                    str_starts_with($inc, 'partials.page_placeholders')
                ) {
                    continue;
                }
                $files += $this->collectViewWithIncludes($inc, $base, $visited);
            }
        }

        return $files;
    }

    private function resolvePageName(array $files, string $normUrl): string
    {
        foreach ($files as $content) {
            if (preg_match('/class=["\'][^"\']*page-header[^"\']*["\'][^>]*>.*?<h[12][^>]*>(.*?)<\/h[12]>/si', $content, $hm)) {
                $clean = trim(preg_replace('/\s+/', ' ', strip_tags($hm[1])));
                if ($clean !== '' && !str_contains($clean, '{{') && strlen($clean) <= 60) {
                    return $clean;
                }
            }
        }

        return $normUrl === '/'
            ? 'Home'
            : ucwords(str_replace(['/', '_', '-', '{', '}'], ' ', $normUrl));
    }

    private function extractLabels(array $files): array
    {
        $labels = [];
        foreach ($files as $content) {
            if (preg_match_all('/<label[^>]*\bfor\s*=\s*[\'"]([a-zA-Z0-9_.-]+)[\'"][^>]*>(.*?)<\/label>/si', $content, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $m) {
                    $label = trim(preg_replace('/\s+/', ' ', str_replace('*', '', strip_tags($m[2]))));
                    if ($label !== '' && !str_contains($label, '{{') && strlen($label) <= 80) {
                        $labels[$m[1]] = $label;
                    }
                }
            }
        }
        return $labels;
    }

    private function extractPaginationSearchPlaceholders(string $content, string $normUrl, string $pageName, array &$seenFields, array &$records): void
    {
        if (!preg_match_all('/@include\(\s*[\'"]partials\.pagination_toolbar[\'"](?:\s*,\s*\[([^\]]+)\])?/', $content, $matches, PREG_SET_ORDER)) {
            return;
        }

        foreach ($matches as $match) {
            if (isset($seenFields['search'])) {
                continue;
            }
            $placeholder = 'Search...';
            if (!empty($match[1]) && preg_match('/[\'"]placeholder[\'"]\s*=>\s*[\'"]([^\'"]+)[\'"]/', $match[1], $pm)) {
                $placeholder = trim($pm[1]);
            }
            $seenFields['search'] = true;
            $records[] = [
                'page_name' => $pageName,
                'page_url' => $normUrl,
                'field_key' => 'search',
                'field_label' => 'Table Search',
                'placeholder_text' => $placeholder,
            ];
        }
    }

    private function extractInputAndTextareaPlaceholders(string $content, string $normUrl, string $pageName, array $labels, array &$seenFields, array &$records): void
    {
        if (!preg_match_all('/<(input|textarea)\b([^>]*?)>/si', $content, $tags, PREG_SET_ORDER)) {
            return;
        }

        foreach ($tags as $tag) {
            $attrs = $tag[2];
            if (!preg_match('/\bplaceholder\s*=\s*([\'"])(.*?)\1/si', $attrs, $phMatch)) {
                continue;
            }

            $placeholder = trim($phMatch[2]);
            if ($placeholder === '' || str_contains($placeholder, '{{') || str_contains($placeholder, '${') || str_contains($placeholder, '<?')) {
                continue;
            }
            if (preg_match('/\btype\s*=\s*[\'"](hidden|submit|button|reset|checkbox|radio)[\'"]/i', $attrs)) {
                continue;
            }

            [$fieldKey, $idKey] = $this->resolveFieldKeys($attrs);
            if (!$fieldKey || isset($seenFields[$fieldKey])) {
                continue;
            }

            $seenFields[$fieldKey] = true;
            $records[] = [
                'page_name' => $pageName,
                'page_url' => $normUrl,
                'field_key' => $fieldKey,
                'field_label' => $this->resolveFieldLabel($fieldKey, $idKey, $labels),
                'placeholder_text' => $placeholder,
            ];
        }
    }

    private function extractSelectPlaceholders(string $content, string $normUrl, string $pageName, array $labels, array &$seenFields, array &$records): void
    {
        if (!preg_match_all('/<select\b([^>]*)>(.*?)<\/select>/si', $content, $selects, PREG_SET_ORDER)) {
            return;
        }

        foreach ($selects as $select) {
            $attrs = $select[1];
            if (preg_match('/datatable-selector|hidden-select/i', $attrs)) {
                continue;
            }

            [$fieldKey, $idKey] = $this->resolveFieldKeys($attrs);
            if (!$fieldKey || isset($seenFields[$fieldKey])) {
                continue;
            }

            $placeholder = null;
            if (preg_match('/\bdata-placeholder\s*=\s*([\'"])(.*?)\1/si', $attrs, $dp)) {
                $placeholder = trim($dp[2]);
            } elseif (preg_match('/<option\b[^>]*value\s*=\s*([\'"])\1[^>]*>(.*?)<\/option>/si', $select[2], $om)) {
                $optionText = trim(preg_replace('/\s+/', ' ', strip_tags($om[2])));
                if ($optionText !== '' && !str_contains($optionText, '{{') && preg_match('/^(select|choose)\b/i', $optionText)) {
                    $placeholder = $optionText;
                }
            }

            if (!$placeholder) {
                continue;
            }

            $seenFields[$fieldKey] = true;
            $records[] = [
                'page_name' => $pageName,
                'page_url' => $normUrl,
                'field_key' => $fieldKey,
                'field_label' => $this->resolveFieldLabel($fieldKey, $idKey, $labels),
                'placeholder_text' => $placeholder,
            ];
        }
    }

    private function resolveFieldKeys(string $attrs): array
    {
        $nameKey = null;
        $idKey = null;
        if (preg_match('/\bname\s*=\s*[\'"]([a-zA-Z0-9_.\-\[\]]+)[\'"]/i', $attrs, $nm)) {
            $nameKey = preg_replace('/\[.*$/', '', $nm[1]);
        }
        if (preg_match('/\bid\s*=\s*[\'"]([a-zA-Z0-9_.\-]+)[\'"]/i', $attrs, $im)) {
            $idKey = $im[1];
        }

        $fieldKey = $nameKey ?: $idKey;
        if (!$fieldKey || str_contains($fieldKey, '{{') || str_contains($fieldKey, '$')) {
            return [null, null];
        }

        return [$fieldKey, $idKey];
    }

    private function resolveFieldLabel(string $fieldKey, ?string $idKey, array $labels): string
    {
        if ($idKey !== null && isset($labels[$idKey])) {
            return $labels[$idKey];
        }
        if (isset($labels[$fieldKey])) {
            return $labels[$fieldKey];
        }
        return ucwords(str_replace(['_', '-'], ' ', $fieldKey));
    }
}
