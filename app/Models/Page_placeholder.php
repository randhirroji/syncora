<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Page_placeholder extends Model
{
    use HasFactory;

    protected $table = 'page_placeholders';

    protected $fillable = [
        'page_name',
        'page_url',
        'field_key',
        'field_label',
        'placeholder_text',
        'status',
    ];

    /**
     * Normalize a page URL or route path into a canonical lookup key (or '*' for global).
     */
    public static function normalizePageUrl(?string $url): string
    {
        $raw = trim((string) $url);
        if ($raw === '*') {
            return '*';
        }

        if (preg_match('#^https?://#i', $raw)) {
            $parsedPath = parse_url($raw, PHP_URL_PATH);
            $raw = $parsedPath !== null ? (string) $parsedPath : '';
        } else {
            $raw = strtok($raw, '?#');
            $raw = $raw === false ? '' : $raw;
        }

        $path = trim($raw, '/');

        // Strip subfolder mount prefix (e.g. "pmz_laravel_new") when pasted from a full URL.
        $baseCandidates = [];
        $appUrlPath = trim((string) parse_url((string) config('app.url', ''), PHP_URL_PATH), '/');
        if ($appUrlPath !== '') {
            $baseCandidates[] = $appUrlPath;
        }
        if (app()->bound('request')) {
            $reqBase = trim((string) request()->getBaseUrl(), '/');
            if ($reqBase !== '') {
                $baseCandidates[] = $reqBase;
            }
        }
        $baseCandidates[] = 'pmz_laravel_new';

        foreach (array_unique($baseCandidates) as $base) {
            if ($path === $base) {
                $path = '';
                break;
            }
            if (str_starts_with($path, $base . '/')) {
                $path = substr($path, strlen($base) + 1);
                break;
            }
        }

        $path = trim($path, '/');

        return $path === '' ? '/' : strtolower($path);
    }

    /**
     * Create the page_placeholders table on demand for environments that manage MySQL directly.
     */
    public static function ensureTableExists(): void
    {
        if (Schema::hasTable('page_placeholders')) {
            return;
        }

        Schema::create('page_placeholders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('page_name')->nullable();
            $table->string('page_url');
            $table->string('field_key');
            $table->string('field_label')->nullable();
            $table->string('placeholder_text', 500);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->index(['page_url', 'status']);
        });
    }
}
