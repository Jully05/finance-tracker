@if (session('toast'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition
        class="fixed inset-x-0 top-4 z-[60] mx-auto w-fit max-w-[90vw] rounded-full bg-inverse-surface px-5 py-3 type-label-lg text-inverse-on-surface shadow-soft">
        {{ session('toast') }}
    </div>
@endif