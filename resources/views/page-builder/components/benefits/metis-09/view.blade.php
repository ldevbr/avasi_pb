<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mx-auto mb-8 text-center">
        <div class="overflow-hidden">
            <div class="flex -m-10 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-10 snap-start">
                    @if ($elements['badge'] && filled($data['badge']))
                    <span class="inline-block text-xs py-1 px-3 text-(--b-accent) font-semibold bg-(--b-accent)/10 rounded-xl">{{ $data['badge'] }}</span>
                    @endif
                    <h2 class="my-3 text-3xl md:text-4xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <span class="inline-block text-xs py-1 px-3 text-(--b-accent) font-semibold bg-(--b-accent)/10 rounded-xl">{{ $data['extra_text'] }}</span>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h2 class="my-3 text-3xl md:text-4xl text-(--b-heading) font-bold font-heading">{{ $data['extra_text_2'] }}</h2>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <p class="text-(--b-text)">{{ $data['extra_text_3'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <span class="inline-block text-xs py-1 px-3 text-(--b-accent) font-semibold bg-(--b-accent)/10 rounded-xl">{{ $data['extra_text_4'] }}</span>
                    @endif
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h2 class="my-3 text-3xl md:text-4xl text-(--b-heading) font-bold font-heading">{{ $data['extra_text_5'] }}</h2>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <p class="text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                    @endif
                </div>
                <div class="shrink-0 w-full p-10 snap-start">
                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                    <span class="inline-block text-xs py-1 px-3 text-(--b-accent) font-semibold bg-(--b-accent)/10 rounded-xl">{{ $data['extra_text_7'] }}</span>
                    @endif
                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                    <h2 class="my-3 text-3xl md:text-4xl text-(--b-heading) font-bold font-heading">{{ $data['extra_text_8'] }}</h2>
                    @endif
                    @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                    <p class="text-(--b-text)">{{ $data['extra_text_9'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mb-12">
    </div>
    @if ($elements['image'])
    <div class="relative max-w-6xl mx-auto">
      <div class="absolute">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover w-full h-full', 'placeholderClass' => 'object-cover w-full h-full'])
      </div>
    </div>
    @endif
  </div>
</div>
