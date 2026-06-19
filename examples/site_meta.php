<?php

/**
 * SiteMeta - site metadata container with description generation.
 */
class SiteMeta
{
    private array $meta;

    public function __construct(array $meta)
    {
        $this->meta = $meta;
    }

    /**
     * Generate a short description based on stored metadata.
     *
     * @return string
     */
    public function generateDescription(): string
    {
        $parts = [];

        if (!empty($this->meta['title'])) {
            $parts[] = $this->meta['title'];
        }

        if (!empty($this->meta['keywords'])) {
            $parts[] = 'Keywords: ' . implode(', ', array_slice($this->meta['keywords'], 0, 3));
        }

        if (!empty($this->meta['url'])) {
            $parts[] = 'URL: ' . $this->meta['url'];
        }

        if (!empty($this->meta['description'])) {
            $parts[] = substr($this->meta['description'], 0, 100);
        }

        return implode(' | ', $parts);
    }

    /**
     * Get raw meta value.
     *
     * @param string $key
     * @return mixed|null
     */
    public function get(string $key)
    {
        return $this->meta[$key] ?? null;
    }

    /**
     * Get all meta data.
     *
     * @return array
     */
    public function getAll(): array
    {
        return $this->meta;
    }

    /**
     * Create a sample instance.
     *
     * @return self
     */
    public static function createSample(): self
    {
        return new self([
            'title'       => 'Chinese Portal Leyu',
            'url'         => 'https://chinese-portal-leyu.com',
            'keywords'    => ['leyu', 'portal', 'chinese', 'culture', 'language'],
            'description' => 'A portal dedicated to Chinese language and culture exploration.',
            'author'      => 'Leyu Team',
            'version'     => '1.0.0',
        ]);
    }
}

// --- Example usage (can be run directly) ---

$meta = SiteMeta::createSample();

echo "Title: " . htmlspecialchars($meta->get('title'), ENT_QUOTES, 'UTF-8') . "\n";
echo "URL: " . htmlspecialchars($meta->get('url'), ENT_QUOTES, 'UTF-8') . "\n";
echo "Description: " . htmlspecialchars($meta->generateDescription(), ENT_QUOTES, 'UTF-8') . "\n";

// Basic test
assert(strpos($meta->generateDescription(), 'leyu') !== false, 'Description must contain leyu');
assert(strpos($meta->generateDescription(), 'https://chinese-portal-leyu.com') !== false, 'Description must contain URL');