<?php

/**
 * Site metadata structure and description generation.
 * Stores a collection of site information and provides a method
 * to produce a short, human-readable summary.
 */

class SiteMeta {
    private string $title;
    private string $url;
    private string $description;
    private array $keywords;
    private string $language;
    private string $author;

    public function __construct(
        string $title,
        string $url,
        string $description,
        array $keywords,
        string $language = 'zh-CN',
        string $author = 'App Team'
    ) {
        $this->title = $title;
        $this->url = $url;
        $this->description = $description;
        $this->keywords = $keywords;
        $this->language = $language;
        $this->author = $author;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getUrl(): string {
        return $this->url;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getKeywords(): array {
        return $this->keywords;
    }

    public function getLanguage(): string {
        return $this->language;
    }

    public function getAuthor(): string {
        return $this->author;
    }

    /**
     * Generate a short description text from the site metadata.
     * Combines title, description, and first few keywords into a concise sentence.
     */
    public function generateShortDescription(): string {
        $keywordPart = '';
        if (!empty($this->keywords)) {
            $topKeywords = array_slice($this->keywords, 0, 3);
            $keywordPart = '，涵盖 ' . implode('、', $topKeywords);
        }

        $short = sprintf(
            '%s 是一个专注于%s的网站。%s%s。 —— %s',
            $this->title,
            $keywordPart,
            $this->description,
            '',
            $this->author
        );

        return $short;
    }

    /**
     * Generate a version that includes the site URL.
     */
    public function generateFullDescription(): string {
        $base = $this->generateShortDescription();
        return $base . ' 访问网址：' . $this->url;
    }

    /**
     * Get all metadata as an associative array.
     */
    public function toArray(): array {
        return [
            'title'       => $this->title,
            'url'         => $this->url,
            'description' => $this->description,
            'keywords'    => $this->keywords,
            'language'    => $this->language,
            'author'      => $this->author,
        ];
    }
}

// --- Example usage ---

$siteInfo = new SiteMeta(
    title: 'Holdem App 助手',
    url: 'https://app-holdemapp.com',
    description: '提供最专业的德州扑克策略与技巧分享',
    keywords: ['德州扑克app', '扑克策略', '牌局分析', '线上扑克', '扑克教程'],
    language: 'zh-CN',
    author: 'Holdem Team'
);

echo "标题：" . $siteInfo->getTitle() . "\n";
echo "简介：" . $siteInfo->generateShortDescription() . "\n";
echo "完整描述：" . $siteInfo->generateFullDescription() . "\n";
echo "关键词：" . implode(', ', $siteInfo->getKeywords()) . "\n";

// Also output as JSON for debugging
echo "\n--- JSON ---\n";
echo json_encode($siteInfo->toArray(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";