<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap xl:items-center -m-8">
            <div class="w-full md:w-1/2 p-8">
                <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead mb-14 text-(--b-text)">{{ $data['subtitle'] }}</p>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
            </div>
            <div class="w-full md:w-1/2 p-8">
                <div class="max-w-xl mx-auto">
                    <div class="flex flex-wrap justify-center -m-8">
                        @foreach ($data['logos'] as $item)
                        <div class="w-auto p-8">
                            <div class="pb-card p-8 flex justify-center items-center bg-(--b-heading)/5">
                                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
