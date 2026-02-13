<div x-data="{
    show: false,
    message: '',
    type: 'success',

    trigger(msg, t = 'success', time=4500) {
        this.message = msg;
        this.type = t;
        this.show = true;
        setTimeout(() => this.show = false, time);
    }
}" x-cloak x-on:toast.window="
        trigger($event.detail.message, $event.detail.type, $event.detail.time);
    "
    x-init="@if(session('success'))
    trigger('{{ session('success') }}', 'success')
    @endif
    
    @if(session('error'))
    trigger('{{ session('error') }}', 'error')
    @endif" class="fixed top-20 right-5 z-99999">
    <div x-show="show" x-transition.opacity.duration.300ms
        class="max-w-100 flex items-center gap-3 px-7 py-5 rounded-lg shadow-lg border border-gray-200 bg-white">
        {{-- ICONS --}}
        <template x-if="type === 'success'">
            <div
                class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-success-600 bg-success-200 rounded">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 11.917 9.724 16.5 19 7.5" />
                </svg>
                <span class="sr-only">Check icon</span>
            </div>
        </template>

        <template x-if="type === 'error'">
            <div class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-error-600 bg-error-200 rounded">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18 17.94 6M18 18 6.06 6" />
                </svg>
                <span class="sr-only">Error icon</span>
            </div>
        </template>

        <template x-if="type === 'warning'">
            <div
                class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-warning-600 bg-warning-200 rounded">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span class="sr-only">Warning icon</span>
            </div>
        </template>

        <template x-if="type === 'info'">
            <div class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-blue-600 bg-blue-200 rounded">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span class="sr-only">Info</span>
            </div>
        </template>

        <span x-text="message" class="text-gray-500"></span>
    </div>
</div>
