<div class="font-medium overflow-hidden overflow-x-clip">
  <div class="lg:grid lg:grid-cols-2 gap-8 xl:gap-36">
    @if ($elements['image'])
    <div class="pb-card px-10 py-24 lg:flex lg:items-center bg-(--b-surface)">
      <div class="relative mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
      </div>
    </div>
    @endif
    <div class="pb-container">
      <div class="max-w-4xl px-4 lg:pl-0 py-24 2xl:pt-44 2xl:pb-52">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-text) mb-9 block text-center lg:text-left">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mb-20 xl:mb-36 text-center lg:text-left text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="grid gap-4 mb-20 xl:mb-24">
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
        <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mx-auto lg:ml-0'])</div>
      </div>
    </div>
  </div>
</div>
