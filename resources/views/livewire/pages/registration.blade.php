<div>

    <section class="relative overflow-hidden bg-[#C0809A]">
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_12%_20%,rgba(14,30,65,0.7),transparent_35%),radial-gradient(circle_at_90%_80%,rgba(78,102,144,0.95),transparent_45%)]">
        </div>
        <div class="relative mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:px-12 lg:py-24">
            <h2 class="text-white uppercase text-2xl font-bold tracking-wide lg:text-4xl">Registration</h2>
            <div class="mt-7 h-1 w-20 bg-[#f6c945]"></div>
        </div>
    </section>
    <x-section.breadcrumbs />
    <section class="px-5 md:px-10 pt-0 pb-10 md:py-20 bg-competition">

        <div class="tabs tabs-border justify-evenly">


            <input type="radio" name="my_tabs_2" class="tab uppercase text-lg text-[#C0809A]"
                aria-label="Foreign Participant" checked="checked" />
            <div class="tab-content">
                <div class="pb-6 text-gray-500">
                    @foreach ($uniqueForeigns as $category)
                    @if ($category == 'symposium')
                    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
                    <div class="relative overflow-x-auto shadow sm:rounded-lg ">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                            <thead class=" text-white uppercase text-center bg-[#C0809A] ">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        Category
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Early Bird Registration <br>
                                        up to 1 May 2027
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Regular Registration <br>
                                        2 May - 26 Jul 2027
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Late/Onsite Registration <br>
                                        after 26 Jul 2027
                                    </th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($regForeigns as $regForeign)
                                @if ($regForeign->category_reg == $category)
                                <tr class="bg-white border-b  border-gray-200 hover:bg-sky-50 ">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        {{$regForeign->title}}
                                    </th>
                                    <td class="px-6 py-4 text-center">
                                        USD {{$regForeign->early_bird_reg != 0 ?
                                        number_format($regForeign->early_bird_reg,
                                        0, ',', '.') : 'to be announce'}}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        USD {{$regForeign->normal_reg != 0 ? number_format($regForeign->normal_reg, 0,
                                        ',',
                                        '.') : 'to be announce'}}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        USD {{$regForeign->onsite_reg != 0 ? number_format($regForeign->onsite_reg, 0,
                                        ',',
                                        '.'): 'to be announce'}}
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                        <div class="relative mt-2">
                            <a href="https://expo.virconex-id.com/registration/ashno2027"
                                class="btn hover:bg-[#C0809A] btn-outline btn-lg rounded-xl mb-3 float-end text-sm"><i
                                    class="fa-solid fa-list mx-3"></i>Register Now!</a>
                        </div>
                    </div>

                    @elseif ($category == 'workshop')
                    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
                    <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-4">
                        @foreach ($regForeigns as $regForeign)
                        @if ($regForeign->category_reg == $category)
                        @php
                        $isEarlyBird = filled($regForeign->date_early_bird)
                        && now()->lte(\Carbon\Carbon::parse($regForeign->date_early_bird));
                        $isRegular = filled($regForeign->date_normal_reg)
                        && now()->lte(\Carbon\Carbon::parse($regForeign->date_normal_reg));
                        @endphp
                        <div class="card w-full lg:w-96 bg-base-100 shadow-sm">
                            <div class="card-body">
                                <span class="badge badge-warning">{{$regForeign->title}}</span>
                                @if ($isEarlyBird)
                                <span class="badge badge-xs border-none badge-info">Early Bird Registration</span>
                                @elseif ($isRegular)
                                <span class="badge badge-xs badge-info">Regular Registration</span>
                                @else
                                <span class="badge badge-xs badge-info">Late / Onsite Registration</span>
                                @endif
                                {{-- <div class="flex flex-wrap justify-between">
                                    <h2 class="text-xl font-bold">{{$regForeign->subtitle}}</h2>
                                    <span class="text-xl">IDR {{$regForeign->early_bird_reg != 0 ?
                                        number_format($regForeign->early_bird_reg,
                                        0, ',', '.') : 'to be announce'}}</span>
                                </div> --}}
                                <div class="flex justify-between">
                                    <h2 class="md:text-2xl text-xl font-bold">{{$regForeign->subtitle}}</h2>
                                    @if ($isEarlyBird)
                                    <span class="text-xl">USD
                                        {{number_format($regForeign->early_bird_reg, 0, ',', '.')}}
                                    </span>
                                    @elseif ($isRegular)
                                    <span class="text-xl">USD
                                        {{number_format($regForeign->normal_reg, 0, ',', '.')}}
                                    </span>
                                    @else
                                    <span class="text-xl">USD
                                        {{number_format($regForeign->onsite_reg, 0, ',', '.')}}
                                    </span>
                                    @endif
                                </div>
                                {!! str($regForeign->description)->markdown()->sanitizeHtml() !!}
                                <div class="mt-6 flex justify-between gap-2">
                                    <a href="https://expo.virconex-id.com/registration/ashno2027"
                                        class="btn hover:bg-[#C0809A]  rounded-xl mb-3 "><i
                                            class="fa-solid fa-list mx-3"></i>Register Now!</a>
                                    @if (filled($regForeign->flyer_id) && $regForeign->flyer)
                                    <button
                                        onclick="document.getElementById('openModal{{ $regForeign->id }}').showModal()"
                                        class="btn bg-[#C0809A]  rounded-xl mb-3 "><i
                                            class="fa-solid fa-eye mx-3"></i>Read More</button>
                                    @endif
                                </div>
                                @if (filled($regForeign->flyer_id) && $regForeign->flyer)
                                <dialog id="openModal{{ $regForeign->id }}" class="modal">
                                    <div class="modal-box py-4 w-11/12 max-w-5xl bg-gray-900">
                                        <h3 class="text-lg font-bold text-white">{{$regForeign->flyer->title ?? 'No
                                            Title'}}</h3>
                                        {!! str($regForeign->flyer->description ?? '')->markdown()->sanitizeHtml() !!}
                                        <div class="modal-action">
                                            <form method="dialog">
                                                <!-- if there is a button in form, it will close the modal -->
                                                <button class="btn">Close</button>
                                            </form>
                                        </div>
                                    </div>
                                </dialog>
                                @endif
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @else
                    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
                    <p class="text-center mt-5">No registration information available.</p>
                    @endif
                    @endforeach

                </div>

            </div>
            <input type="radio" name="my_tabs_2" class="tab text-lg uppercase text-[#C0809A]"
                aria-label="Indonesian Participant" />
            <div class="tab-content">
                <div class="pb-6 text-gray-500">
                    @foreach ($uniqueLocals as $category)
                    @if ($category == 'symposium')
                    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
                    <div class="relative overflow-x-auto shadow sm:rounded-lg ">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                            <thead class=" text-white uppercase text-center bg-[#C0809A] ">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        Category
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Early Bird Registration <br>
                                        up to 1 May 2027
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Regular Registration <br>
                                        2 May - 26 jul 2027
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Late/Onsite Registration <br>
                                        after 26 Jul 2027
                                    </th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($regLocals as $regLocal)
                                @if ($regLocal->category_reg == $category)
                                <tr class="bg-white border-b  border-gray-200 hover:bg-sky-50 ">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        {{$regLocal->title}}
                                    </th>
                                    <td class="px-6 py-4 text-center">
                                        IDR {{$regLocal->early_bird_reg != 0 ? number_format($regLocal->early_bird_reg,
                                        0, ',', '.') : 'to be announce'}}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        IDR {{$regLocal->normal_reg != 0 ? number_format($regLocal->normal_reg, 0, ',',
                                        '.') : 'to be announce'}}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        IDR {{$regLocal->onsite_reg != 0 ? number_format($regLocal->onsite_reg, 0, ',',
                                        '.'): 'to be announce'}}
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                        <div class="relative mt-2">
                            <a href="https://expo.virconex-id.com/registration/ashno2027"
                                class="btn hover:bg-[#C0809A] btn-outline btn-lg rounded-xl mb-3 float-end text-sm"><i
                                    class="fa-solid fa-list mx-3"></i>Register Now!</a>
                        </div>
                    </div>
                    @elseif ($category == 'workshop')
                    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
                    <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-4">
                        @foreach ($regLocals as $regLocal)
                        @if ($regLocal->category_reg == $category)
                        @php
                        $isEarlyBird = filled($regLocal->date_early_bird)
                        && now()->lte(\Carbon\Carbon::parse($regLocal->date_early_bird));
                        $isRegular = filled($regLocal->date_normal_reg)
                        && now()->lte(\Carbon\Carbon::parse($regLocal->date_normal_reg));
                        @endphp
                        <div class="card w-full lg:w-96 bg-base-100 shadow-sm">
                            <div class="card-body">
                                <span class="badge badge-warning">{{$regLocal->title}}</span>
                                @if ($isEarlyBird)
                                <span class="badge badge-xs border-none badge-info">Early Bird Registration</span>
                                @elseif ($isRegular)
                                <span class="badge badge-xs badge-info">Regular Registration</span>
                                @else
                                <span class="badge badge-xs badge-info">Late / Onsite Registration</span>
                                @endif
                                {{-- <div class="flex flex-wrap justify-between">
                                    <h2 class="text-xl font-bold">{{$regLocal->subtitle}}</h2>
                                    <span class="text-xl">IDR {{$regLocal->early_bird_reg != 0 ?
                                        number_format($regLocal->early_bird_reg,
                                        0, ',', '.') : 'to be announce'}}</span>
                                </div> --}}
                                <div class="flex justify-between">
                                    <h2 class="md:text-2xl text-xl font-bold">{{$regLocal->subtitle}}</h2>
                                    @if ($isEarlyBird)
                                    <span class="text-xl">IDR
                                        {{number_format($regLocal->early_bird_reg, 0, ',', '.')}}
                                    </span>
                                    @elseif ($isRegular)
                                    <span class="text-xl">IDR
                                        {{number_format($regLocal->normal_reg, 0, ',', '.')}}
                                    </span>
                                    @else
                                    <span class="text-xl">IDR
                                        {{number_format($regLocal->onsite_reg, 0, ',', '.')}}
                                    </span>
                                    @endif
                                </div>
                                {!! str($regLocal->description)->markdown()->sanitizeHtml() !!}
                                <div class="mt-6 flex justify-between gap-2">
                                    <a href="https://expo.virconex-id.com/registration/ashno2027"
                                        class="btn hover:bg-[#C0809A]  rounded-xl mb-3"><i
                                            class="fa-solid fa-list mx-3"></i>Register Now!</a>
                                    @if (filled($regLocal->flyer_id) && $regLocal->flyer)
                                    <button
                                        onclick="document.getElementById('openModal{{ $regLocal->id }}').showModal()"
                                        class="btn bg-[#C0809A]  rounded-xl mb-3 "><i
                                            class="fa-solid fa-eye mx-3"></i>Read More</button>
                                    @endif
                                    @if (filled($regLocal->flyer_id) && $regLocal->flyer)
                                    <dialog id="openModal{{ $regLocal->id }}" class="modal">
                                        <div class="modal-box py-4 w-11/12 max-w-5xl bg-gray-900">
                                            <h3 class="text-lg font-bold text-white">{{$regLocal->flyer->title ?? 'No
                                                Title'}}</h3>
                                            {!! str($regLocal->flyer->description ?? '')->markdown()->sanitizeHtml() !!}
                                            <div class="modal-action">
                                                <form method="dialog">
                                                    <!-- if there is a button in form, it will close the modal -->
                                                    <button class="btn">Close</button>
                                                </form>
                                            </div>
                                        </div>
                                    </dialog>
                                    @endif
                                </div>
                                @if (filled($regForeign->flyer_id) && $regForeign->flyer)
                                <dialog id="openModal{{ $regForeign->id }}" class="modal">
                                    <div class="modal-box py-4 w-11/12 max-w-5xl bg-gray-900">
                                        <h3 class="text-lg font-bold text-white">{{$regForeign->flyer->title ?? 'No
                                            Title'}}</h3>
                                        {!! str($regForeign->flyer->description ?? '')->markdown()->sanitizeHtml() !!}
                                        <div class="modal-action">
                                            <form method="dialog">
                                                <!-- if there is a button in form, it will close the modal -->
                                                <button class="btn">Close</button>
                                            </form>
                                        </div>
                                    </div>
                                </dialog>
                                @endif
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @else
                    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
                    <p class="text-sm text-gray-500">No registration information available for this category.</p>
                    @endif
                    @endforeach

                </div>
            </div>
        </div>
        <div>
            <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">Group Registrations (10+ Participants):</h2>
            <p class="text-sm text-gray-500">
                Enjoy special discounted rates when registering as a group in a single payment.
            </p>
            <a onclick="contact.showModal()" class="text-sm hover:underline hover:text-[#C0809A] hover:cursor-pointer">Contact our secretariat for details </a>
        </div>

    </section>

    <section class="px-5 md:px-10 py-10 md:py-20 bg-competition border-t border-dashed border-gray-400">
        <div class=" mt-10">
            <div class="text-center lg:text-start">
                <h2 class="mb-2 uppercase text-3xl font-semibold">Registration
                    <span class="text-[#C0809A]">Rules & Regulations</span>
                </h2>
            </div>

            <div>
                @foreach ($regInfos as $regInfo)
                <div class="collapse collapse-arrow bg-base-100 border border-base-300">
                    <input type="radio" name="my-accordion-2" />
                    <div class="collapse-title font-semibold">{{ $regInfo->title }}</div>
                    <div class="collapse-content text-sm text-gray-500">
                        {!!str($regInfo->description)->markdown()->sanitizeHtml() !!}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

{{-- <div class="pb-6 text-gray-500">
    @foreach ($uniqueLocals as $category)
    @if ($category == 'symposium')
    <h2 class="uppercase font-semibold text-[#C0809A] mb-2 mt-5">{{$category}}</h2>
    <div class="relative overflow-x-auto shadow sm:rounded-lg ">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
            <thead class=" text-white uppercase text-center bg-[#C0809A] ">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Category
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Early Bird Registration <br>
                        up to 31 August 2026
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Regular Registration <br>
                        2 May - 26 jul 2027
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Late/Onsite Registration <br>
                        Start from 1 September 2026
                    </th>

                </tr>
            </thead>
            <tbody>
                @foreach ($regLocals as $regLocal)
                @if ($regLocal->category_reg == $category)
                <tr class="bg-white border-b  border-gray-200 hover:bg-sky-50 ">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{$regLocal->title}}
                    </th>
                    <td class="px-6 py-4 text-center">
                        IDR {{$regLocal->early_bird_reg != 0 ? number_format($regLocal->early_bird_reg,
                        0, ',', '.') : 'to be announce'}}
                    </td>
                    <td class="px-6 py-4 text-center">
                        IDR {{$regLocal->normal_reg != 0 ? number_format($regLocal->normal_reg, 0, ',',
                        '.') : 'to be announce'}}
                    </td>
                    <td class="px-6 py-4 text-center">
                        IDR {{$regLocal->onsite_reg != 0 ? number_format($regLocal->onsite_reg, 0, ',',
                        '.'): 'to be announce'}}
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
        <div class="relative mt-2">
            <a href="https://expo.virconex-id.com/registration/ashno2027"
                class="btn hover:bg-[#C0809A] btn-outline btn-lg rounded-xl mb-3 float-end text-sm"><i
                    class="fa-solid fa-list mx-3"></i>Register Now!</a>
        </div>
    </div>
    @elseif ($category == 'workshop')
    <h2 class="uppercase font-semibold text-[#C0809A]mb-2 mt-5">{{$category}}</h2>
    <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-4">
        @foreach ($regLocals as $regLocal)
        @if ($regLocal->category_reg == $category)
        <div class="card w-full lg:w-96 bg-base-100 shadow-sm">
            <div class="card-body">
                <span class="badge badge-xs badge-warning">{{$regLocal->title}}</span>
                <div class="flex flex-wrap justify-between">
                    <h2 class="text-xl font-bold">{{$regLocal->subtitle}}</h2>
                    <span class="text-xl">IDR {{$regLocal->early_bird_reg != 0 ?
                        number_format($regLocal->early_bird_reg,
                        0, ',', '.') : 'to be announce'}}</span>
                </div>
                {!! str($regLocal->description)->markdown()->sanitizeHtml() !!}
                <div class="mt-6">
                    <a href="https://expo.virconex-id.com/registration/ashno2027"
                        class="btn hover:bg-[#C0809A]  rounded-xl mb-3 btn-block"><i
                            class="fa-solid fa-list mx-3"></i>Register Now!</a>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    @else
    <h2 class="uppercase font-semibold text-[#C0809A]mb-2 mt-5">{{$category}}</h2>
    <div class="relative overflow-x-auto shadow sm:rounded-lg ">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
            <thead class=" text-white uppercase text-center bg-[#C0809A] ">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Category
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Early Bird Registration <br>
                        up to 31 August 2026
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Late/Onsite Registration <br>
                        Start from 1 September 2026
                    </th>

                </tr>
            </thead>
            <tbody>
                @foreach ($regLocals as $regLocal)
                @if ($regLocal->category_reg == $category)
                <tr class="bg-white border-b  border-gray-200 hover:bg-sky-50 ">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{$regLocal->title}}
                    </th>
                    <td class="px-6 py-4 text-center">
                        {{$regLocal->early_bird_reg != 0 ? 'IDR ' .
                        number_format($regLocal->early_bird_reg,
                        0, ',', '.') : 'to be announce'}}
                    </td>
                    <td class="px-6 py-4 text-center">
                        {{$regLocal->normal_reg != 0 ? 'IDR' . number_format($regLocal->normal_reg, 0,
                        ',',
                        '.') : ''}}
                    </td>

                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
        <div class="relative mt-2">
            <a href="https://expo.virconex-id.com/registration/ashno2027"
                class="btn hover:bg-[#C0809A] btn-lg rounded-xl mb-3 float-end text-sm"><i
                    class="fa-solid fa-list mx-3"></i>Register Now!</a>
        </div>
    </div>
    @endif
    @endforeach

</div> --}}