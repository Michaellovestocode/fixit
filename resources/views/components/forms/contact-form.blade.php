{{--
    Contact and quote form. Behaviour lives in public/js/app.js (data-* hooks below): mode switching,
    validation, posting JSON to the contact route, and the success / error states.
--}}
<div class="enquiry" data-enquiry-root>
    <div data-enquiry-main>
        <h3 id="enquiry-form-title" class="enquiry__title" tabindex="-1" data-form-title>Send us a message</h3>

        <form id="enquiry-form" class="enquiry__form" action="{{ route('contact.store') }}" method="post" novalidate data-enquiry-form>
            <fieldset class="enquiry__modes">
                <legend class="sr-only">Type of enquiry</legend>
                <label class="enquiry__mode">
                    <input type="radio" name="mode" value="enquiry" checked>
                    <span>General enquiry</span>
                </label>
                <label class="enquiry__mode">
                    <input type="radio" name="mode" value="quote">
                    <span>Request a quote</span>
                </label>
            </fieldset>

            <noscript>
                <p class="enquiry__noscript">
                    This form needs JavaScript to send your message.
                    @if ($site->has('email'))
                        Please email us at <a href="{{ $site->mailtoHref() }}">{{ $site->value('email') }}</a> instead.
                    @endif
                </p>
            </noscript>

            <div class="enquiry__alert" role="alert" data-form-alert hidden>
                <x-ui.icon name="circle-alert" :size="20" />
                <div>
                    <p class="enquiry__alert-title">Your message wasn&rsquo;t sent</p>
                    <p>
                        <span data-alert-text></span>
                        @if ($site->has('email'))
                            You can also email us at <a href="{{ $site->mailtoHref() }}">{{ $site->value('email') }}</a>.
                        @endif
                    </p>
                </div>
            </div>

            <div class="enquiry__grid">
                <x-forms.field name="name" label="Full name">
                    <input id="field-name" name="name" type="text" autocomplete="name" maxlength="100" required>
                </x-forms.field>

                <x-forms.field name="email" label="Email address">
                    <input id="field-email" name="email" type="email" autocomplete="email" inputmode="email" maxlength="254" required>
                </x-forms.field>

                <x-forms.field name="phone" label="Phone number" hint="Optional">
                    <input id="field-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="20">
                </x-forms.field>

                <x-forms.field name="service" label="Service required">
                    <select id="field-service" name="service" required>
                        <option value="">Choose a service</option>
                        @foreach ($catalog->serviceOptions() as $option)
                            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </x-forms.field>

                <x-forms.field name="device_type" label="Device type" data-repair-only hidden>
                    <select id="field-device-type" name="device_type" disabled>
                        <option value="">Choose a device</option>
                        <option value="Laptop">Laptop</option>
                        <option value="Desktop computer">Desktop computer</option>
                        <option value="Other device">Other device</option>
                    </select>
                </x-forms.field>

                <x-forms.field name="device_model" label="Make and model" hint="Optional" data-repair-only hidden>
                    <input id="field-device-model" name="device_model" type="text" maxlength="100" placeholder="For example, Dell Inspiron 15" disabled>
                </x-forms.field>

                <x-forms.field name="budget" label="Estimated budget" hint="Optional" :quote-only="true">
                    <select id="field-budget" name="budget" disabled>
                        <option value="">Select a range</option>
                        @foreach ($catalog->budgetOptions() as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </x-forms.field>

                <x-forms.field name="timeline" label="Preferred timeline" hint="Optional" :quote-only="true">
                    <select id="field-timeline" name="timeline" disabled>
                        <option value="">Select a timeline</option>
                        @foreach ($catalog->timelineOptions() as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </x-forms.field>

                <x-forms.field name="message" label="How can we help?" :wide="true">
                    <textarea id="field-message" name="message" rows="5" maxlength="3000" required
                              data-placeholder-enquiry="Tell us about your project or the problem you're facing."
                              data-placeholder-repair="Describe the problem, when it started, and anything you've already tried. Please don't include passwords or payment details."
                              data-placeholder-quote="What would you like us to build or fix? Include any deadlines or features that matter."
                              placeholder="Tell us about your project or the problem you're facing."></textarea>
                </x-forms.field>
            </div>

            {{-- Honeypot: hidden from people, tempting to bots. --}}
            <div class="enquiry__hp" aria-hidden="true">
                <label>Leave this field empty
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </label>
            </div>

            <button type="submit" class="btn btn--primary btn--lg enquiry__submit" data-submit>
                <span class="enquiry__submit-idle" data-submit-idle>
                    <x-ui.icon name="send" :size="18" />
                    <span data-submit-label>Send message</span>
                </span>
                <span class="enquiry__submit-busy" data-submit-busy hidden>
                    <x-ui.icon name="loader-circle" :size="18" class="spin" />
                    Sending...
                </span>
            </button>
            <p class="enquiry__privacy">We use your details only to reply to this enquiry.</p>
        </form>
    </div>

    <div class="enquiry__success" role="status" tabindex="-1" aria-labelledby="enquiry-success-title" data-enquiry-success hidden>
        <span class="enquiry__success-icon"><x-ui.icon name="circle-check" :size="30" /></span>
        <h3 id="enquiry-success-title" class="enquiry__success-title" data-success-title>Message sent</h3>
        <p>
            Thank you. We&rsquo;ll reply to <strong data-success-email></strong> with next steps. If it
            doesn&rsquo;t arrive, check your spam folder.
        </p>
        <button type="button" class="btn btn--outline" data-send-another>Send another message</button>
    </div>

    <div class="enquiry__toast" role="status" aria-live="polite" aria-atomic="true" data-success-toast hidden>
        <span class="enquiry__toast-icon"><x-ui.icon name="circle-check" :size="22" /></span>
        <div class="enquiry__toast-copy">
            <p class="enquiry__toast-title" data-toast-title>Message sent</p>
            <p>Thanks for reaching out. We&rsquo;ll get back to you soon.</p>
        </div>
        <button type="button" class="enquiry__toast-dismiss" data-toast-dismiss aria-label="Dismiss notification">&times;</button>
    </div>
</div>
