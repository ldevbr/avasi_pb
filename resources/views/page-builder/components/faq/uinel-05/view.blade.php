<div class="font-medium overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow text-(--b-text) mb-9 block text-center">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-20 xl:mb-36 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="grid lg:grid-cols-2 gap-20">
      <div class="grid gap-4">
        @foreach ($data['questions'] as $item)
        <div>
            <div class="mx-auto w-3/4 md:w-80 md:ml-16 bg-(--b-accent)"></div>
            <div class="pb-card w-full border border-(--b-text)/10 py-9 px-6 md:px-16">
                <div class="flex items-start justify-between">
                    <h3 class="pb-heading text-left mr-16 text-(--b-heading)">{{ $item['question'] }}</h3>
                    <span class="inline-block transform">
                    </span>
                </div>
                <div class="duration-500">
                    <p class="text-left mt-5">{{ $item['answer'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
        </div>
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      @endif
    </div>
  </div>
</div>
