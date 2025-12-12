@props([
    'id',
    'title',
    'action',
])
@once
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endonce
<div x-data="{ open: false }" x-cloak class="inline-block">
    {{-- Trigger único para abrir o modal --}}
    <button type="button"
            @click="open = true"
            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium
                   text-red-700 bg-red-50 hover:bg-red-100 border border-red-200
                   transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 lucide lucide-flag-icon lucide-flag"><path d="M4 22V4a1 1 0 0 1 .4-.8A6 6 0 0 1 8 2c3 0 5 2 7.333 2q2 0 3.067-.8A1 1 0 0 1 20 4v10a1 1 0 0 1-.4.8A6 6 0 0 1 16 16c-3 0-5-2-8-2a6 6 0 0 0-4 1.528"/></svg>
        <span>Report</span>
    </button>

    <div x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <div @click.away="open = false"
           x-transition
             class="w-full max-w-md bg-white rounded-xl shadow-lg p-6 space-y-4">
            <h2 class="text-xl font-semibold">{{ $title }}</h2>
            <p class="text-sm text-gray-600">
                Help us keep this platform safe by telling us what is wrong with this content.
            </p>

            <form method="POST" action="{{ $action }}" class="space-y-4">
                @csrf

                <div class="space-y-1">
                    <label for="{{ $id }}-reason" class="text-sm font-medium">Reason</label>
                    <select id="{{ $id }}-reason" name="reason" required
                            class="w-full rounded-md border-gray-300 border py-1 px-2 text-sm">
                        <option value="">Select a reason</option>
                        <option value="Hate speech or discrimination">Hate speech or discrimination</option>
                        <option value="Harassment or bullying">Harassment or bullying</option>
                        <option value="Scam or fraud">Scam or fraud</option>
                        <option value="Explicit or sexual content">Explicit or sexual content</option>
                        <option value="Violence or threats">Violence or threats</option>
                        <option value="Spam or misleading information">Spam or misleading information</option>
                        <option value="Copyright or IP violation">Copyright or IP violation</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button"
                            @click="open = false"
                            class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-md">
                        Submit report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

