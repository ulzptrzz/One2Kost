@props([
    'offsetBottom' => false,
])

@php
    $initialToasts = [];

    if (session()->has('success')) {
        $initialToasts[] = [
            'type' => 'success',
            'message' => (string) session('success'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }

    if (session()->has('renewal_message')) {
        $initialToasts[] = [
            'type' => 'success',
            'message' => (string) session('renewal_message'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }

    if (session()->has('error')) {
        $initialToasts[] = [
            'type' => 'error',
            'message' => (string) session('error'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }

    if (session()->has('booking_error')) {
        $initialToasts[] = [
            'type' => 'error',
            'message' => (string) session('booking_error'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }
@endphp

<div
    x-data="{
        toasts: [],
        nextId: 1,
        recentKeys: {},
        init() {
            const initial = @js($initialToasts);
            initial.forEach((item) => this.push(item));
        },
        push(payload) {
            if (!payload || !payload.message) return;

            const type = payload.type === 'error' ? 'error' : 'success';
            const message = String(payload.message).trim();
            if (!message) return;

            const dedupKey = `${type}::${message}`;
            const now = Date.now();
            if (this.recentKeys[dedupKey] && now - this.recentKeys[dedupKey] < 600) {
                if (payload.actionUrl) {
                    const existing = this.toasts.find((t) => `${t.type}::${t.message}` === dedupKey);
                    if (existing) {
                        existing.actionUrl = payload.actionUrl;
                        existing.actionLabel = payload.actionLabel || 'Lihat';
                    }
                }
                return;
            }
            this.recentKeys[dedupKey] = now;

            const id = this.nextId++;
            const toast = {
                id,
                type,
                message,
                actionUrl: payload.actionUrl || null,
                actionLabel: payload.actionLabel || null,
                visible: false,
                timer: null,
            };

            this.toasts.push(toast);

            if (this.toasts.length > 4) {
                const oldest = this.toasts[0];
                if (oldest) {
                    this.dismiss(oldest.id);
                }
            }

            requestAnimationFrame(() => {
                const target = this.toasts.find((t) => t.id === id);
                if (target) {
                    target.visible = true;
                    this.startTimer(target);
                }
            });
        },
        startTimer(toast) {
            this.clearTimer(toast);
            toast.timer = setTimeout(() => {
                this.dismiss(toast.id);
            }, 4500);
        },
        clearTimer(toast) {
            if (toast.timer) {
                clearTimeout(toast.timer);
                toast.timer = null;
            }
        },
        dismiss(id) {
            const target = this.toasts.find((t) => t.id === id);
            if (!target) return;
            this.clearTimer(target);
            target.visible = false;
            setTimeout(() => {
                this.toasts = this.toasts.filter((t) => t.id !== id);
            }, 220);
        }
    }"
    @app-toast.window="push($event.detail)"
    aria-live="polite"
    aria-atomic="true"
    class="fixed {{ $offsetBottom ? 'bottom-20 sm:bottom-5 left-4 sm:left-5' : 'bottom-5 left-5' }} z-[10000] flex flex-col gap-2.5 w-[calc(100vw-2rem)] sm:w-full sm:max-w-sm pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-cloak
            @mouseenter="clearTimer(toast)"
            @mouseleave="startTimer(toast)"
            x-transition:enter="transition-[transform,opacity] ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition-[transform,opacity] ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            role="status"
            class="pointer-events-auto flex items-start gap-3 p-3.5 rounded-xl bg-[#FAF6EE] border border-[#2D231C]/10 shadow-[0_8px_24px_rgba(45,35,28,0.12)]"
        >
            <div
                class="w-1 self-stretch rounded-full shrink-0"
                :class="toast.type === 'error' ? 'bg-[#9E4735]' : 'bg-[#5B8552]'"
            ></div>

            <div
                class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                :class="toast.type === 'error' ? 'bg-[#F9E6E2] text-[#9E4735]' : 'bg-[#EBF2E6] text-[#3F5E30]'"
            >
                <svg x-show="toast.type !== 'error'" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <svg x-show="toast.type === 'error'" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-[#2D231C]" x-text="toast.type === 'error' ? 'Perhatian' : 'Berhasil'"></p>
                <p class="text-xs text-[#5C402C] leading-relaxed mt-0.5 break-words" x-text="toast.message"></p>
                <template x-if="toast.actionUrl">
                    <a
                        :href="toast.actionUrl"
                        class="inline-flex items-center gap-1 mt-1.5 text-xs font-semibold text-[#8F6547] hover:text-[#2D231C] underline underline-offset-2 transition-colors"
                        x-text="toast.actionLabel || 'Lihat'"
                    ></a>
                </template>
            </div>

            <button
                type="button"
                @click="dismiss(toast.id)"
                aria-label="Tutup notifikasi"
                class="w-7 h-7 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
