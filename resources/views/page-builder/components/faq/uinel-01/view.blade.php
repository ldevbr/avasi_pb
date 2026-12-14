<div class="font-medium overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="pb-eyebrow block mb-9">{{ $data['badge'] }}</span>
    @endif
    <h2 class="pb-title mb-20 xl:mb-24 text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['items'] && filled($data['items']))
    <div class="relative flex justify-between md:hidden mb-16">
      @foreach ($data['items'] as $item)
      <div class="relative w-12 h-12 bg-(--b-heading) z-10 rounded-full text-(--b-background)">
        <span class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2">{{ $item['text'] }}</span>
      </div>
      @endforeach
      </div>
    @endif
    <div class="flex mx-auto max-w-max">
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="relative md:top-12 md:flex md:flex-col mr-12 hidden">
        @foreach ($data['items_2'] as $item)
        <div class="relative mb-44 lg:mb-32 w-12 h-12 bg-(--b-heading) z-10 rounded-full text-(--b-background)">
          <span class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2">{{ $item['text'] }}</span>
        </div>
        @endforeach
        </div>
      @endif
      <div class="max-w-max">
        @foreach ($data['questions'] as $item)
        <div class="pb-card px-8 md:px-14 py-9 mb-12 bg-(--b-heading) max-w-max text-(--b-background)">
          <div class="flex justify-between items-center">
              <h2 class="pb-heading text-(--b-background)">{{ $item['question'] }}</h2>
              <span class="inline-block transform ml-10">
              </span>
          </div>
          <div class="duration-500">
              <p class="text-left mt-5">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
      </div>
    </div>
  </div>
</div>
