<section class="glass-card rounded-2xl border border-base-content/10 bg-base-100 p-5 shadow-sm">
    <h2 class="text-lg font-semibold text-white">Footer Management</h2>
    <p class="mt-1 text-sm text-base-content/60">Manage tagline, copyright, CTA text, and social links with explicit icons.</p>

    <form wire:submit="save" class="mt-6 grid gap-4 lg:grid-cols-2">
        <x-ui.input-field label="Tagline (ID)" name="taglineId" wire:model.defer="taglineId" required />
        <x-ui.input-field label="Copyright (ID)" name="copyrightId" wire:model.defer="copyrightId" required />
        <x-ui.input-field label="Footer CTA (ID)" name="ctaId" wire:model.defer="ctaId" wrapperClass="lg:col-span-2" required />

        <x-ui.textarea-field
            label="Social Links (Format: Label|Link|Icon, one per line)"
            name="socialsText"
            wire:model.defer="socialsText"
            :rows="8"
            wrapperClass="lg:col-span-2"
            placeholder="GitHub|https://github.com/username|brand-github&#10;LinkedIn|https://linkedin.com/in/username|brand-linkedin&#10;X|https://x.com/username|brand-x&#10;WhatsApp|https://wa.me/6281234567890|message-circle"
            hint="Gunakan Label|Link|Icon. Format lama masih didukung."
            required
        />

        <div class="lg:col-span-2">
            <button type="submit" class="btn btn-info rounded-xl text-white">Save Footer</button>
        </div>
    </form>
</section>
