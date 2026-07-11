<section class="glass-card rounded-2xl border border-base-content/10 bg-base-100 p-5 shadow-sm">
    <h2 class="text-lg font-semibold text-white">Global Settings</h2>
    <p class="mt-1 text-sm text-base-content/60">Configure SEO metadata and dynamic landing section headers.</p>

    <form wire:submit="save" class="mt-6 grid gap-4 lg:max-w-4xl">
        <div class="divider text-xs uppercase tracking-[0.18em] text-base-content/50">SEO</div>
        <x-ui.input-field label="Site Title (ID)" name="siteTitleId" wire:model.defer="siteTitleId" required />
        <x-ui.textarea-field label="Site Description (ID)" name="siteDescriptionId" wire:model.defer="siteDescriptionId" :rows="4" required />
        <x-ui.input-field label="Keywords (ID)" name="siteKeywordsId" wire:model.defer="siteKeywordsId" placeholder="fullstack, laravel, devops" />

        <div class="divider text-xs uppercase tracking-[0.18em] text-base-content/50">Landing Section Headers (ID)</div>

        <x-ui.input-field label="About Badge (ID)" name="aboutBadgeId" wire:model.defer="aboutBadgeId" required />
        <x-ui.input-field label="Skills Badge (ID)" name="skillsBadgeId" wire:model.defer="skillsBadgeId" required />
        <x-ui.input-field label="Skills Title (ID)" name="skillsTitleId" wire:model.defer="skillsTitleId" required />
        <x-ui.input-field label="Projects Badge (ID)" name="projectsBadgeId" wire:model.defer="projectsBadgeId" required />
        <x-ui.input-field label="Projects Title (ID)" name="projectsTitleId" wire:model.defer="projectsTitleId" required />
        <x-ui.input-field label="Featured Badge (ID)" name="featuredBadgeId" wire:model.defer="featuredBadgeId" required />
        <x-ui.input-field label="Featured Title (ID)" name="featuredTitleId" wire:model.defer="featuredTitleId" required />
        <x-ui.input-field label="Journal Badge (ID)" name="journalBadgeId" wire:model.defer="journalBadgeId" required />
        <x-ui.input-field label="Journal Title (ID)" name="journalTitleId" wire:model.defer="journalTitleId" required />
        <x-ui.input-field label="Journey Badge (ID)" name="journeyBadgeId" wire:model.defer="journeyBadgeId" required />
        <x-ui.input-field label="Journey Title (ID)" name="journeyTitleId" wire:model.defer="journeyTitleId" required />
        <x-ui.input-field label="Education Badge (ID)" name="educationBadgeId" wire:model.defer="educationBadgeId" required />
        <x-ui.input-field label="Education Title (ID)" name="educationTitleId" wire:model.defer="educationTitleId" required />
        <x-ui.input-field label="Experience Badge (ID)" name="experienceBadgeId" wire:model.defer="experienceBadgeId" required />
        <x-ui.input-field label="Experience Title (ID)" name="experienceTitleId" wire:model.defer="experienceTitleId" required />
        <x-ui.input-field label="Services Badge (ID)" name="servicesBadgeId" wire:model.defer="servicesBadgeId" required />
        <x-ui.input-field label="Services Title (ID)" name="servicesTitleId" wire:model.defer="servicesTitleId" required />
        <x-ui.input-field label="Testimonials Badge (ID)" name="testimonialsBadgeId" wire:model.defer="testimonialsBadgeId" required />
        <x-ui.input-field label="Testimonials Title (ID)" name="testimonialsTitleId" wire:model.defer="testimonialsTitleId" required />

        <div>
            <button type="submit" class="btn btn-info rounded-xl text-white">Save Settings</button>
        </div>
    </form>
</section>
