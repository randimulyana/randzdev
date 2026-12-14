<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\MarkdownConverter;

class Markdown
{
    /**
     * Render the given Markdown string to safe HTML.
     */
    public static function render(?string $markdown): HtmlString
    {
        if ($markdown === null || trim($markdown) === '') {
            return new HtmlString('');
        }

        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 100,
        ]);

        return new HtmlString($html);
    }

    /**
     * Render Markdown with stable heading anchors and extract its table of contents.
     *
     * @return array{html: string, toc: list<array{level: int, id: string, text: string}>}
     */
    public static function renderWithToc(?string $markdown): array
    {
        if ($markdown === null || trim($markdown) === '') {
            return ['html' => '', 'toc' => []];
        }

        $environment = new Environment([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 100,
            'heading_permalink' => [
                'insert' => 'none',
                'apply_id_to_heading' => true,
                'id_prefix' => '',
                'fragment_prefix' => '',
            ],
            'slug_normalizer' => [
                'max_length' => 80,
            ],
        ]);

        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);
        $environment->addExtension(new HeadingPermalinkExtension);

        $html = (string) (new MarkdownConverter($environment))->convert($markdown);

        return [
            'html' => $html,
            'toc' => self::extractTableOfContents($html),
        ];
    }

    /**
     * Estimate the reading time of the given Markdown content in minutes.
     */
    public static function readingMinutes(?string $markdown, int $wordsPerMinute = 200): int
    {
        $plainText = trim(strip_tags((string) $markdown));

        if ($plainText === '') {
            return 0;
        }

        $wordCount = preg_match_all('/[\p{L}\p{N}]+/u', $plainText, $matches);

        return max(1, (int) ceil(($wordCount ?: 1) / $wordsPerMinute));
    }

    /**
     * Extract h2/h3 headings that carry an anchor id from rendered HTML.
     *
     * @return list<array{level: int, id: string, text: string}>
     */
    private static function extractTableOfContents(string $html): array
    {
        if (! preg_match_all('/<h([2-3])([^>]*)>(.*?)<\/h\1>/s', $html, $matches, PREG_SET_ORDER)) {
            return [];
        }

        $tableOfContents = [];

        foreach ($matches as $match) {
            if (! preg_match('/id="([^"]+)"/', $match[2], $idMatch)) {
                continue;
            }

            $text = trim(html_entity_decode(strip_tags($match[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

            if ($text === '') {
                continue;
            }

            $tableOfContents[] = [
                'level' => (int) $match[1],
                'id' => $idMatch[1],
                'text' => $text,
            ];
        }

        return $tableOfContents;
    }
}
