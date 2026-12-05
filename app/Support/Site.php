<?php

namespace App\Support;

/**
 * Company details from config/site.php.
 *
 * Missing values come back as a visible [placeholder]; links (mailto:, tel:, wa.me,
 * social) are only produced for real values, never for placeholders.
 */
final class Site
{
    private const PLACEHOLDERS = [
        'email' => '[Business email]',
        'phone' => '[Business phone]',
        'whatsapp' => '[WhatsApp number]',
        'address' => '[Business address]',
        'hours' => '[Business hours]',
    ];

    public function name(): string
    {
        return (string) config('site.name');
    }

    public function legalName(): string
    {
        $legal = config('site.legal_name');

        return filled($legal) ? trim((string) $legal) : $this->name();
    }

    public function tagline(): string
    {
        return (string) config('site.tagline');
    }

    public function description(): string
    {
        return (string) config('site.description');
    }

    public function has(string $key): bool
    {
        return filled(config("site.contact.$key"));
    }

    /** The real value, or a [placeholder] when it has not been configured. */
    public function value(string $key): string
    {
        return $this->has($key) ? trim((string) config("site.contact.$key")) : self::PLACEHOLDERS[$key];
    }

    public function mailtoHref(): ?string
    {
        return $this->has('email') ? 'mailto:'.trim((string) config('site.contact.email')) : null;
    }

    public function telHref(): ?string
    {
        if (! $this->has('phone')) {
            return null;
        }
        $number = preg_replace('/[^\d+]/', '', (string) config('site.contact.phone'));

        return $number !== '' ? 'tel:'.$number : null;
    }

    /** wa.me link, or null until a WhatsApp number has been configured. */
    public function whatsappUrl(?string $message = null): ?string
    {
        if (! $this->has('whatsapp')) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', (string) config('site.contact.whatsapp'));
        if (strlen($digits) < 7) {
            return null;
        }

        return 'https://wa.me/'.$digits.($message ? '?text='.rawurlencode($message) : '');
    }

    /**
     * Rows for the contact section and footer.
     *
     * @return list<array{key: string, icon: string, label: string, value: string, href: ?string, external: bool, configured: bool}>
     */
    public function contactRows(): array
    {
        $whatsapp = $this->whatsappUrl("Hello, I'd like to enquire about your services.");

        return [
            ['key' => 'email', 'icon' => 'mail', 'label' => 'Email', 'value' => $this->value('email'), 'href' => $this->mailtoHref(), 'external' => false, 'configured' => $this->has('email')],
            ['key' => 'phone', 'icon' => 'phone', 'label' => 'Phone', 'value' => $this->value('phone'), 'href' => $this->telHref(), 'external' => false, 'configured' => $this->has('phone')],
            ['key' => 'whatsapp', 'icon' => 'message-circle', 'label' => 'WhatsApp', 'value' => $whatsapp ? 'Message us on WhatsApp' : self::PLACEHOLDERS['whatsapp'], 'href' => $whatsapp, 'external' => true, 'configured' => $whatsapp !== null],
            ['key' => 'address', 'icon' => 'map-pin', 'label' => 'Address', 'value' => $this->value('address'), 'href' => null, 'external' => false, 'configured' => $this->has('address')],
            ['key' => 'hours', 'icon' => 'clock', 'label' => 'Hours', 'value' => $this->value('hours'), 'href' => null, 'external' => false, 'configured' => $this->has('hours')],
        ];
    }

    /** Social links that have a valid http(s) URL. @return array<string, string> */
    public function socialLinks(): array
    {
        $links = [];
        foreach ((array) config('site.social', []) as $label => $url) {
            $url = trim((string) $url);
            if ($url !== '' && preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
                $links[$label] = $url;
            }
        }

        return $links;
    }

    /** Address that enquiries are delivered to, or null when not configured. */
    public function enquiryRecipient(): ?string
    {
        $to = config('site.enquiry_to');

        return filled($to) ? trim((string) $to) : null;
    }

    /** Public asset URL with a cache-busting version taken from the file's modified time. */
    public function asset(string $path): string
    {
        $file = public_path($path);
        $version = is_file($file) ? filemtime($file) : null;

        return asset($path).($version ? '?v='.$version : '');
    }

    /** Canonical URL, built from APP_URL so it stays stable behind proxies and aliases. */
    public function canonical(?string $path = null): string
    {
        $path = $path ?? request()->path();

        return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }

    /** schema.org Organization data for the JSON-LD block. @return array<string, mixed> */
    public function organizationSchema(): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $this->name(),
            'url' => rtrim((string) config('app.url'), '/').'/',
            'description' => $this->description(),
        ];
        if ($this->has('email')) {
            $schema['email'] = $this->value('email');
        }
        if ($this->has('phone')) {
            $schema['telephone'] = $this->value('phone');
        }
        if ($this->socialLinks() !== []) {
            $schema['sameAs'] = array_values($this->socialLinks());
        }

        return $schema;
    }
}
