<div>
    {{-- @if ($flyers && $flyers->isNotEmpty())
    <div class="carousel w-full max-w-md rounded-2xl" x-data="{ 
         currentSlide: 0, 
         totalSlides: {{ count($flyers) }},
         interval: null 
     }" x-init="interval = setInterval(() => { 
         currentSlide = (currentSlide + 1) % totalSlides;
     }, 6000)" @mouseenter="clearInterval(interval)" @mouseleave="interval = setInterval(() => { 
         currentSlide = (currentSlide + 1) % totalSlides;
     }, 6000)">
        <div class="flex transition-transform duration-500 ease-in-out h-full"
            :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
            @foreach ($flyers as $index => $flyer)
            <div id="slide{{ $index + 1 }}"
                class="carousel-item relative w-full ease-in-out duration-300 h-full object-cover">
                @foreach ($flyer->image as $image)
                <div class="flex w-full flex-col">
                    <figure>
                        <img src="{{ asset('storage/' . $flyer->image)}}" alt=""
                            class="h-full object-cover max-w-full rounded-2xl" />
                    </figure>
                    @if (filled($flyer->description))
                    <div class="mt-2 text-center">
                        <button class="btn btn-warning btn-sm rounded-xl"
                            onclick="document.getElementById('flyer-modal-{{ $flyer->id }}').showModal()">Read
                            More</button>
                    </div>
                    @endif
                </div>
                @if (filled($flyer->description))
                <dialog id="flyer-modal-{{ $flyer->id }}" class="modal">
                    <div class="modal-box py-4 w-11/12 max-w-5xl bg-gray-900">
                        <h3 class="text-lg font-bold text-white">{{$flyer->title}}</h3>
                        {!! str($flyer->description)->markdown()->sanitizeHtml() !!}
                        <div class="modal-action">
                            <form method="dialog">
                                <button class="btn btn-error">Close</button>
                            </form>
                        </div>
                    </div>
                </dialog>
                @endif
                @endforeach
                <div class="absolute left-5 right-5 top-1/2 flex -translate-y-1/2 transform justify-between">
                    <button
                        @click="clearInterval(interval); currentSlide = currentSlide === 0 ? totalSlides - 1 : currentSlide - 1; setTimeout(() => interval = setInterval(() => { currentSlide = (currentSlide + 1) % totalSlides; }, 6000), 6000)"
                        class="btn btn-circle btn-xs btn-outline">❮</button>
                    <button
                        @click="clearInterval(interval); currentSlide = (currentSlide + 1) % totalSlides; setTimeout(() => interval = setInterval(() => { currentSlide = (currentSlide + 1) % totalSlides; }, 6000), 6000)"
                        class="btn btn-circle btn-xs btn-outline">❯</button>
                </div>
            </div>
            @endforeach

        </div>
    </div>
    @else
    <img src="assets/images/banner.png" class="w-full rounded-xl" alt="Banner">
    @endif --}}
    @if ($flyers && $flyers->isNotEmpty())
    <div class="max-w-md mx-auto px-4 py-8" x-data="flyerModal()" x-init="init()">
        <x-card-carousel :autoplay="true" :interval="4000">
            @foreach($flyers as $item)
            <div wire:key="flyer-{{ $item->id }}"
                class="snap-start shrink-0 w-full md:w-[calc(100%-0.5rem)] lg:w-[calc(100%-0.7rem)]">
                <div class="h-full rounded-lg flex flex-col justify-between">
                    <div class="flex w-full flex-col">
                        <img src="{{asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                            class="h-full object-cover max-w-full rounded-2xl">
                        @if (filled($item->description))
                        <div class="mt-2 text-center">
                            <button class="btn btn-warning btn-sm rounded-xl" @click="openModal('{{ $item->id }}')">Read
                                More</button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </x-card-carousel>

        <!-- Single Modal Container -->
        <dialog id="flyer-main-modal" class="modal">
            <div class="modal-box py-4 w-11/12 max-w-5xl bg-gray-900">
                <h3 class="text-lg font-bold text-white" x-text="currentFlyer?.title || ''"></h3>
                <div class="py-4 text-gray-200" x-html="currentFlyer?.description || ''"></div>
                <div class="modal-action">
                    <div class="flex justify-between w-full gap-2">
                        <div class="flex gap-2">
                            <button class="btn btn-dark hover:bg-[#C0809A] btn-sm" @click="previousModal()"
                                :disabled="flyerIds.length <= 1">
                                <i class="fas fa-arrow-left"></i> Previous
                            </button>
                            <button class="btn btn-dark hover:bg-[#C0809A] btn-sm" @click="nextModal()"
                                :disabled="flyerIds.length <= 1">
                                Next <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                        <form method="dialog">
                            <button class="btn btn-error">Close</button>
                        </form>
                    </div>
                </div>
            </div>
        </dialog>
    </div>

    <script>
        function flyerModal() {
            return {
                flyerIds: [
                    @foreach($flyers as $item)
                        @if (filled($item->description))
                            '{{ $item->id }}',
                        @endif
                    @endforeach
                ],
                flyersData: {
                    @foreach($flyers as $item)
                        @if (filled($item->description))
                            '{{ $item->id }}': {
                                id: '{{ $item->id }}',
                                title: `{{ addslashes($item->title) }}`,
                                description: `{!! addslashes(str($item->description)->markdown()->sanitizeHtml()) !!}`
                            },
                        @endif
                    @endforeach
                },
                currentIndex: 0,
                currentFlyer: null,
                
                init() {
                    if (this.flyerIds.length > 0) {
                        this.currentFlyer = this.flyersData[this.flyerIds[0]];
                    }
                },
                
                openModal(flyerId) {
                    const index = this.flyerIds.indexOf(flyerId);
                    if (index !== -1) {
                        this.currentIndex = index;
                        this.currentFlyer = this.flyersData[flyerId];
                    }
                    const modal = document.getElementById('flyer-main-modal');
                    if (modal) {
                        modal.showModal();
                    }
                },
                
                nextModal() {
                    if (this.flyerIds.length === 0) return;
                    this.currentIndex = (this.currentIndex + 1) % this.flyerIds.length;
                    this.currentFlyer = this.flyersData[this.flyerIds[this.currentIndex]];
                },
                
                previousModal() {
                    if (this.flyerIds.length === 0) return;
                    this.currentIndex = (this.currentIndex - 1 + this.flyerIds.length) % this.flyerIds.length;
                    this.currentFlyer = this.flyersData[this.flyerIds[this.currentIndex]];
                }
            }
        }
    </script>
    @else
    <img src="assets/images/banner.png" class="w-full rounded-xl" alt="Banner">
    @endif
</div>