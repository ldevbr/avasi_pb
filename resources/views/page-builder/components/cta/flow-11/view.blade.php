<div class="relative overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4 relative">
            <div class="flex justify-end">
                <div class="max-w-md lg:max-w-xl xl:max-w-none mx-auto md:mx-0">
                    <h1 class="font-heading text-5xl sm:text-6xl tracking-sm text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-lg text-(--b-heading) opacity-80 mb-10">{{ $data['subtitle'] }}</p>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
                </div>
            </div>
        </div>
        <div class="md:hidden flex mt-20 items-center justify-center p-2 bg-(--b-accent)">
        </div>
    </div>
