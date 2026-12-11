<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="max-w-lg mx-auto lg:max-w-none">
                <div class="flex flex-wrap -mx-4">
                    <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                        <div class="max-w-lg">
                            @if ($elements['extra_text'] && filled($data['extra_text']))
                            <p class="text-2xl font-medium text-(--b-heading) mb-20">{{ $data['extra_text'] }}</p>
                            @endif
                            <div>
                                <div class="cursor-pointer text-(--b-background)">
                                    <div class="relative">
                                        <div class="inline-block relative">
                                            <h4 class="text-5xl text-(--b-heading)">{{ $data['title'] }}</h4>
                                            <div class="relative transition duration-250">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        @if ($elements['subtitle'] && filled($data['subtitle']))
                                        <p class="text-lg text-(--b-heading) opacity-80 mb-12">{{ $data['subtitle'] }}</p>
                                        @endif
                                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'absolute bottom-0 left-0 inline-block text-lg font-medium text-(--b-heading) hover:text-(--b-accent)'])
                                    </div>
                                </div>
                                <div class="cursor-pointer text-(--b-background)">
                                    <div class="relative">
                                        <div class="inline-block relative">
                                            @if ($elements['note'] && filled($data['note']))
                                            <h4 class="text-5xl text-(--b-heading)">{{ $data['note'] }}</h4>
                                            @endif
                                            <div class="relative transition duration-250">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                        <p class="text-lg text-(--b-heading) opacity-80 mb-12">{{ $data['extra_text_2'] }}</p>
                                        @endif
                                        @if ($elements['secondary_button'])
                                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'absolute bottom-0 left-0 inline-block text-lg font-medium text-(--b-heading) hover:text-(--b-accent)'])
                                        @endif
                                    </div>
                                </div>
                                <div class="cursor-pointer text-(--b-background)">
                                    <div class="relative">
                                        <div class="inline-block relative">
                                            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                            <h4 class="text-5xl text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                                            @endif
                                            <div class="relative transition duration-250">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                        <p class="text-lg text-(--b-heading) opacity-80 mb-12">{{ $data['extra_text_4'] }}</p>
                                        @endif
                                        @if ($elements['link'])
                                        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'absolute bottom-0 left-0 inline-block text-lg font-medium text-(--b-heading) hover:text-(--b-accent)'])
                                        @endif
                                    </div>
                                </div>
                                <div class="cursor-pointer text-(--b-background)">
                                    <div class="relative">
                                        <div class="inline-block relative">
                                            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                            <h4 class="text-5xl text-(--b-heading)">{{ $data['extra_text_5'] }}</h4>
                                            @endif
                                            <div class="relative transition duration-250">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                        <p class="text-lg text-(--b-heading) opacity-80 mb-12">{{ $data['extra_text_6'] }}</p>
                                        @endif
                                        @if ($elements['link_2'])
                                        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'absolute bottom-0 left-0 inline-block text-lg font-medium text-(--b-heading) hover:text-(--b-accent)'])
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($elements['image'])
                    <div class="w-full lg:w-1/2 px-4">
                        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full lg:max-w-md lg:ml-auto', 'placeholderClass' => 'block w-full lg:max-w-md lg:ml-auto aspect-[4/3]'])
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
