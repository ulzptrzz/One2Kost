@php
    $initialToasts = [];

    if (session()->has('status')) {
        $initialToasts[] = [
            'type' => 'success',
            'message' => (string) session('status'),
            'actionUrl' => null,
            'actionLabel' => null,
        ];
    }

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
            }, 4000);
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
            }, 200);
        }
    }"
    @app-toast.window="push($event.detail)"
    aria-live="polite"
    aria-atomic="true"
    class="fixed top-20 right-4 z-[10000] flex flex-col items-end gap-2 max-w-[calc(100vw-2rem)] pointer-events-none"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-cloak
            @mouseenter="clearTimer(toast)"
            @mouseleave="startTimer(toast)"
            x-transition:enter="transition-[transform,opacity] ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition-[transform,opacity] ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            role="status"
            class="pointer-events-auto inline-flex items-center gap-3 w-auto max-w-sm px-3.5 py-2.5 rounded-xl shadow-[0_8px_24px_rgba(45,35,28,0.12)]"
            :class="toast.type === 'error' ? 'bg-[#F9E6E2] text-[#9E4735]' : 'bg-[#FAF6EE] text-[#2D231C]'"
        >
            <span
                class="w-1 self-stretch rounded-full shrink-0"
                :class="toast.type === 'error' ? 'bg-[#9E4735]' : 'bg-[#A67B5B]'"
            ></span>

            <div class="min-w-0 py-0.5">
                <p
                    class="text-xs font-medium leading-relaxed break-words tabular-nums"
                    :class="toast.type === 'error' ? 'text-[#9E4735]' : 'text-[#2D231C]'"
                    x-text="toast.message"
                ></p>
                <template x-if="toast.actionUrl">
                    <a
                        :href="toast.actionUrl"
                        class="inline-flex items-center gap-1 mt-1 text-xs font-semibold text-[#8F6547] hover:text-[#5C402C] underline underline-offset-2 transition-colors"
                        x-text="toast.actionLabel || 'Lihat'"
                    ></a>
                </template>
            </div>

            <button
                type="button"
                @click="dismiss(toast.id)"
                aria-label="Tutup notifikasi"
                class="w-6 h-6 rounded-lg flex items-center justify-center transition-colors cursor-pointer shrink-0 text-sm leading-none"
                :class="toast.type === 'error' ? 'text-[#9E4735]/75 hover:text-[#9E4735] hover:bg-[#9E4735]/10' : 'text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4]'"
            >
                &times;
            </button>
        </div>
    </template>
</div>
