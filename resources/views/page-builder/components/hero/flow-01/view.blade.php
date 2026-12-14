<div class="overflow-x-clip">
        <div class="relative">
            <div class="pb-container">
                <div class="max-w-lg xl:max-w-xl mx-auto lg:mx-0 pt-12 pb-28 lg:py-24">
                    <div class="flex mb-6 items-center">
                        <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="12" height="12" rx="2" fill="currentColor"></rect>
                            <circle cx="6" cy="6" r="4" fill="currentColor"></circle>
                        </svg>
                        @if ($elements['badge'] && filled($data['badge']))
                        <span class="pb-eyebrow ml-2">{{ $data['badge'] }}</span>
                        @endif
                    </div>
                    <h1 class="pb-display mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="pb-lead max-w-md xl:max-w-none text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    <div class="flex flex-col sm:flex-row">
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-3 sm:mb-0 sm:mr-4'])
                        @if ($elements['secondary_button'])
                        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])
                        @endif
                    </div>
                </div>
            </div>
            @if ($elements['avatars'] && filled($data['avatars']))
            @foreach ($data['avatars'] as $item)
            <div class="hidden lg:flex items-center justify-center absolute top-0 right-0 h-full max-w-lg xl:max-w-none xl:w-2/5 p-3 ml-auto bg-(--b-accent)">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block xl:h-full mx-auto rounded-full size-12'])
            </div>
            @endforeach
            @endif
            </div>
    </div>
