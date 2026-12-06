<div
    x-data="{
        url: '',
        status: null,
        busy: false,
        async deleteWebhook() {
            this.status = null;
            if (!this.url) return;

            const regex = /^(https?:\/\/)(www\.|canary\.|ptb\.)?(discord(?:app)?\.com)\/api(\/v\d{1,2})?\/webhooks\/\d{17,20}\/[a-z0-9_-]+/i;
            if (!regex.test(this.url)) return (this.status = 'invalid');

            this.busy = true;
            try {
                const response = await fetch(this.url, { method: 'DELETE' });
                this.status = response.ok ? 'deleted' : 'failed';
            } catch {
                this.status = 'failed';
            } finally {
                this.busy = false;
            }
        },
    }"
>
    <h2 class="page-title">{{ __('Discord Webhook Invalidator') }}</h2>
    <form x-on:submit.prevent="deleteWebhook()" class="py-12 xl:max-w-3xl mx-auto px-4 lg:px-10 space-y-3">
        <x-input-prepend-icon icon="fas fa-link">
            <input
                x-model.trim="url"
                type="text"
                placeholder="{{ __('Discord Webhook URL') }}"
                class="input pl-12 pr-5 py-3 leading-6 w-full"
                autocomplete="off"
                autofocus
            />
        </x-input-prepend-icon>

        <button type="submit" class="inline-flex justify-center items-center gap-2 border font-semibold px-4 py-2 leading-6 w-full btn-primary" x-bind:disabled="busy">
            <i class="fas fa-spinner fa-spin" x-show="busy" x-cloak></i>
            {{ __('Delete Webhook') }}
        </button>

        <div x-show="status === 'invalid'" x-cloak>
            <x-error-message>
                {{ __('The entered link is not a valid Discord webhook URL.') }}
            </x-error-message>
        </div>

        <div x-show="status === 'failed'" x-cloak>
            <x-error-message>
                {{ __('Deleting the Discord webhook failed. The webhook may have already been deleted or is invalid.') }}
            </x-error-message>
        </div>

        <div x-show="status === 'deleted'" x-cloak>
            <x-success-message>
                {{ __('The Discord webhook was successfully deleted.') }}
            </x-success-message>
        </div>
    </form>
</div>
