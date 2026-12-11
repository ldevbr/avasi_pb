<div class="relative overflow-hidden overflow-x-clip">
        <div class="container mx-auto px-4 relative">
            <div class="max-w-6xl mx-auto text-center">
                <h1 class="font-heading text-4xl sm:text-6xl md:text-7xl text-(--b-heading) tracking-sm mb-16">{{ $data['title'] }}</h1>
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
            </div>
        </div>
    </div>
