<?php

namespace app\services;

use core\Application;

class SEOService
{
    public string $title = '';
    public string $description = '';
    public string $keywords = 'rent, apartments, roommates, verified listings, nestly, housing, shared living';
    public string $siteName = 'Nestly';
    public array $schema = [];
    public array $ogData = [];

    public function __construct()
    {
        // Default fallbacks
        $this->title = 'Rent Safely. Live Better.';
        $this->description = 'Nestly is the most trusted platform for finding verified apartments and compatible roommates. Rent safely, live better with our secure ecosystem.';

        // Default Schema.org for the whole site
        $this->schema[] = [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => $this->siteName,
            "url" => "https://nestly.example",
            "logo" => "https://nestly.example/assets/logo.png",
            "sameAs" => [
                "https://twitter.com/nestlyapp",
                "https://instagram.com/nestlyapp"
            ]
        ];

        // Global Navigation Schema
        $this->schema[] = [
            "@context" => "https://schema.org",
            "@type" => "SiteNavigationElement",
            "name" => [
                "Find Room",
                "Find Roommate",
                "List Property",
                "How it Works",
                "Pricing"
            ],
            "url" => [
                "https://nestly.example/find-room",
                "https://nestly.example/find-roommate",
                "https://nestly.example/list-property",
                "https://nestly.example/how-it-works",
                "https://nestly.example/pricing"
            ]
        ];

        // Default OpenGraph
        $this->ogData = [
            'title' => $this->title . ' - ' . $this->siteName,
            'description' => $this->description,
            'image' => 'https://nestly.example/assets/og-image.png',
            'url' => 'https://nestly.example',
            'type' => 'website',
            'site_name' => $this->siteName
        ];
    }

    /**
     * Set the page title
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        $this->ogData['title'] = $title . ' - ' . $this->siteName;
        return $this;
    }

    /**
     * Set the meta description
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        $this->ogData['description'] = $description;
        return $this;
    }

    /**
     * Set keywords
     */
    public function setKeywords(string $keywords): self
    {
        $this->keywords = $keywords;
        return $this;
    }

    /**
     * Add OpenGraph tags
     */
    public function setOGData(array $data): self
    {
        $this->ogData = array_merge($this->ogData, $data);
        return $this;
    }

    /**
     * Add a schema.org JSON-LD block
     */
    public function addSchema(array $schema): self
    {
        $this->schema[] = $schema;
        return $this;
    }

    /**
     * Helper to add breadcrumb schema
     */
    public function addBreadcrumbs(array $crumbs): self
    {
        // Don't add breadcrumbs for the home page to avoid redundancy
        if ($_SERVER['REQUEST_URI'] === '/') {
            return $this;
        }

        $itemListElement = [];
        
        // Add Home as the first item
        $itemListElement[] = [
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => "https://nestly.example"
        ];

        foreach ($crumbs as $index => $crumb) {
            $itemListElement[] = [
                "@type" => "ListItem",
                "position" => $index + 2,
                "name" => $crumb['name'],
                "item" => $crumb['item']
            ];
        }

        $this->schema[] = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => $itemListElement
        ];

        return $this;
    }

    /**
     * Render all SEO tags
     */
    public function render(): string
    {
        $pageTitle = !empty($this->title) ? "{$this->title} - {$this->siteName}" : $this->siteName;
        $pageDescription = !empty($this->description) ? $this->description : 'Find verified apartments and roommates safely with Nestly.';

        $html = "<!-- SEO Optimization by Nestly AI Engine -->\n";
        $html .= "    <title>{$pageTitle}</title>\n";
        $html .= "    <meta name=\"description\" content=\"{$pageDescription}\">\n";
        $html .= "    <meta name=\"keywords\" content=\"{$this->keywords}\">\n";
        $html .= "    <link rel=\"canonical\" href=\"https://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}\" />\n\n";

        // Open Graph
        foreach ($this->ogData as $property => $content) {
            $prefix = (strpos($property, 'twitter:') === 0) ? 'name' : 'property';
            $key = (strpos($property, 'twitter:') === 0 || strpos($property, 'og:') === 0) ? $property : "og:{$property}";
            $html .= "    <meta {$prefix}=\"{$key}\" content=\"{$content}\" />\n";
        }

        // Twitter fallbacks if not explicitly in ogData
        if (!isset($this->ogData['twitter:card'])) {
            $html .= "    <meta name=\"twitter:card\" content=\"summary_large_image\" />\n";
        }
        if (!isset($this->ogData['twitter:site'])) {
            $html .= "    <meta name=\"twitter:site\" content=\"@nestlyapp\" />\n";
        }

        // Schema.org
        if (!empty($this->schema)) {
            foreach ($this->schema as $schema) {
                $html .= "    <script type=\"application/ld+json\">\n" . json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n    </script>\n";
            }
        }

        return $html;
    }
}
