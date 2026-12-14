<div class="overflow-x-clip">
        <div class="pb-container">
            <div class="max-w-lg mx-auto lg:max-w-none">
                <div class="flex flex-wrap -mx-4">
                    <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                        <div class="max-w-lg">
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <p class="text-(--b-heading) mb-20">{{ $data['extra_text'] }}</p>
                            @endif
                            <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
<div>
                                @foreach ($data['benefits'] as $item)
                                <div class="cursor-pointer text-(--b-heading)">
                                    <div class="relative">
                                        <div class="inline-block relative">
                                            <h4 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h4>
                                            <div class="relative transition duration-250">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="relative pr-5 mt-12 duration-500">
                                        <p class="text-(--b-heading) opacity-80 mb-12">{{ $item['text'] }}</p>
                                        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-link absolute bottom-0 left-0 inline-block'])
                                    </div>
                                </div>
                                @endforeach
                                </div>
                        </div>
                    </div>
                    @if ($elements['image'])
                    <div class="w-full lg:w-1/2 px-4">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full lg:max-w-md lg:ml-auto aspect-[4/3] max-h-[40rem]'])
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
