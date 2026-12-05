<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_home_page_renders_every_section(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Technology Solutions That Keep You Ahead.')
            ->assertSee('Explore Our Services')
            ->assertSee('Get a Free Consultation')
            ->assertSee('Get a Quote');

        foreach (['services', 'about', 'why-us', 'projects', 'process', 'testimonials', 'contact'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
        }

        // Four service categories, five process steps, six sample projects
        $response->assertSee('Computer Repair &amp; IT Support', false)
            ->assertSee('Web Design &amp; Development', false)
            ->assertSee('Mobile App Development')
            ->assertSee('Business Automation &amp; Digital Solutions', false)
            ->assertSee('Understanding Requirements')
            ->assertSee('Sample project');
    }

    public function test_home_page_has_seo_basics(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="http://localhost/">', false)
            ->assertSee('<meta name="description"', false)
            ->assertSee('application/ld+json', false)
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_missing_company_details_show_as_placeholders_and_never_become_links(): void
    {
        config([
            'site.contact.email' => null,
            'site.contact.phone' => null,
            'site.contact.whatsapp' => null,
            'site.social' => ['LinkedIn' => null],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('[Business email]')
            ->assertSee('[Business phone]')
            ->assertSee('[WhatsApp number]')
            ->assertSee('[Business address]')
            ->assertSee('[Social media links]')
            ->assertDontSee('mailto:', false)
            ->assertDontSee('tel:', false)
            ->assertDontSee('wa.me', false);
    }

    public function test_configured_company_details_become_links(): void
    {
        config([
            'site.contact.email' => 'hello@acme.test',
            'site.contact.phone' => '+1 (555) 123-4567',
            'site.contact.whatsapp' => '+1 555 123 4567',
            'site.social' => ['LinkedIn' => 'https://linkedin.com/company/acme', 'X' => 'javascript:alert(1)'],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('mailto:hello@acme.test', false)
            ->assertSee('tel:+15551234567', false)
            ->assertSee('https://wa.me/15551234567', false)
            ->assertSee('https://linkedin.com/company/acme', false)
            ->assertDontSee('javascript:alert', false);
    }

    public function test_testimonials_show_an_empty_state_until_real_reviews_exist(): void
    {
        config(['catalog.testimonials' => []]);
        $this->get('/')->assertSee('Client reviews will appear here');

        config(['catalog.testimonials' => [
            ['quote' => 'Fixed my laptop the same day.', 'name' => 'A. Client', 'role' => 'Owner', 'company' => 'Acme'],
        ]]);
        $this->get('/')
            ->assertSee('Fixed my laptop the same day.')
            ->assertDontSee('Client reviews will appear here');
    }

    public function test_every_service_has_its_own_page(): void
    {
        foreach (config('catalog.services') as $service) {
            $this->get('/services/'.$service['slug'])
                ->assertOk()
                ->assertSee($service['items'][0])
                ->assertSee('id="contact"', false);
        }
    }

    public function test_unknown_service_returns_the_branded_404(): void
    {
        $this->get('/services/does-not-exist')
            ->assertNotFound()
            ->assertSee('find that page');
    }

    public function test_sitemap_lists_the_homepage_and_services(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $response->assertSee('<loc>http://localhost/</loc>', false)
            ->assertSee('<loc>http://localhost/services/web-design-development</loc>', false);
    }

    public function test_robots_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: http://localhost/sitemap.xml', false);
    }
}
