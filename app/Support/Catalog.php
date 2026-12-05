<?php

namespace App\Support;

/**
 * Read access to the site content defined in config/catalog.php.
 */
final class Catalog
{
    public const NOT_SURE = 'not-sure';

    /** @return list<array<string, mixed>> */
    public function services(): array
    {
        return array_values(config('catalog.services', []));
    }

    /** @return array<string, mixed>|null */
    public function service(string $slug): ?array
    {
        foreach ($this->services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    /** @return list<array<string, mixed>> */
    public function servicesExcept(string $slug): array
    {
        return array_values(array_filter($this->services(), fn (array $s) => $s['slug'] !== $slug));
    }

    /** Values accepted by the "service required" field. @return list<string> */
    public function serviceValues(): array
    {
        return [...array_column($this->services(), 'slug'), self::NOT_SURE];
    }

    /** Options for the "service required" select. @return list<array{value: string, label: string}> */
    public function serviceOptions(): array
    {
        $options = array_map(
            fn (array $s) => ['value' => $s['slug'], 'label' => $s['title']],
            $this->services(),
        );
        $options[] = ['value' => self::NOT_SURE, 'label' => "I'm not sure yet"];

        return $options;
    }

    public function serviceLabel(?string $value): string
    {
        foreach ($this->serviceOptions() as $option) {
            if ($option['value'] === $value) {
                return $option['label'];
            }
        }

        return 'General enquiry';
    }

    /** @return list<array<string, mixed>> */
    public function whyChooseUs(): array
    {
        return config('catalog.why_choose_us', []);
    }

    /** @return list<array{title: string, text: string}> */
    public function process(): array
    {
        return config('catalog.process', []);
    }

    /** @return list<string> */
    public function platforms(): array
    {
        return config('catalog.platforms', []);
    }

    /** @return list<string> */
    public function projectCategories(): array
    {
        return config('catalog.project_categories', []);
    }

    /** @return list<array<string, mixed>> */
    public function projects(): array
    {
        return config('catalog.projects', []);
    }

    /** @return list<array<string, mixed>> */
    public function testimonials(): array
    {
        return config('catalog.testimonials', []);
    }

    /** @return list<string> */
    public function budgetOptions(): array
    {
        return config('catalog.budget_options', []);
    }

    /** @return list<string> */
    public function timelineOptions(): array
    {
        return config('catalog.timeline_options', []);
    }
}
