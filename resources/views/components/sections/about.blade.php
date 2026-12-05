<section id="about" class="section" aria-labelledby="about-title">
    <div class="container about">
        <div>
            <x-ui.section-heading id="about-title" title="Two specialists, one complete technology partner" />
            <div class="about__body">
                <p>
                    {{ $site->name() }} brings together two technology professionals with complementary skills. One
                    specialises in computer and laptop repair and IT support from the United States. The other
                    focuses on web design, software development, mobile applications and automation.
                </p>
                <p>
                    That means we can look after the equipment your work depends on and also build the digital
                    products and systems that help you grow, without handing you between unrelated providers.
                </p>
                <p>
                    We work with individuals, startups, small businesses and corporate clients across the
                    United States and internationally.
                </p>
            </div>
        </div>

        <div class="about__duo">
            <div class="about__partner about__partner--dark">
                <span class="about__tile"><x-ui.icon name="wrench" :size="24" /></span>
                <h3 class="about__partner-title">Hardware and IT support</h3>
                <p>
                    Laptop and desktop repair, upgrades, diagnostics and technical support, delivered from the
                    United States.
                </p>
            </div>
            <div class="about__partner">
                <span class="about__tile"><x-ui.icon name="layers" :size="24" /></span>
                <h3 class="about__partner-title">Software and automation</h3>
                <p>
                    Websites, web and mobile applications, integrations and automated workflows, designed and
                    built end to end.
                </p>
            </div>
            <p class="about__together">Together: one team for your devices, websites, apps and automations.</p>
        </div>
    </div>
</section>
