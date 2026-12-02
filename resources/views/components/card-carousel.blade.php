@props([
'autoplay' => false,
'interval' => 5000,
])

<div
    x-data="{
        skip: 1,
        atBeginning: true,
        atEnd: false,
        timer: null,
        init() {
            this.$nextTick(() => this.checkScroll());
            @if($autoplay)
                this.startAutoplay();
            @endif
        },
        next() {
            let slider = this.$refs.slider;
            let step = slider.firstElementChild ? slider.firstElementChild.getBoundingClientRect().width + 16 : 300;
            if (this.atEnd) {
                slider.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                slider.scrollBy({ left: step * this.skip, behavior: 'smooth' });
            }
        },
        prev() {
            let slider = this.$refs.slider;
            let step = slider.firstElementChild ? slider.firstElementChild.getBoundingClientRect().width + 16 : 300;
            slider.scrollBy({ left: -(step * this.skip), behavior: 'smooth' });
        },
        checkScroll() {
            let slider = this.$refs.slider;
            this.atBeginning = slider.scrollLeft <= 5;
            this.atEnd = Math.ceil(slider.scrollLeft + slider.clientWidth) >= slider.scrollWidth - 5;
        },
        startAutoplay() {
            this.timer = setInterval(() => this.next(), {{ $interval }});
        },
        stopAutoplay() {
            if (this.timer) clearInterval(this.timer);
        }
    }"
    @mouseenter="stopAutoplay()"
    @mouseleave="@if($autoplay) startAutoplay() @endif"
    class="relative w-full group">
    <!-- Tombol Navigasi Kiri -->
    <button
        type="button"
        @click="prev()"
        :disabled="atBeginning"
        :class="atBeginning ? 'opacity-30 cursor-not-allowed' : 'opacity-100 hover:bg-gray-100'"
        class="absolute -left-3 top-1/2 -translate-y-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-md border border-gray-200 text-gray-700 transition"
        aria-label="Sebelumnya">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <!-- Track Carousel (Multi-Kolom) -->
    <div
        x-ref="slider"
        @scroll.debounce.50ms="checkScroll()"
        class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden py-2">
        {{ $slot }}
    </div>

    <!-- Tombol Navigasi Kanan -->
    <button
        type="button"
        @click="next()"
        class="absolute -right-3 top-1/2 -translate-y-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-md border border-gray-200 text-gray-700 hover:bg-gray-100 transition"
        aria-label="Berikutnya">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div>