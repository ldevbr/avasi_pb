<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow text-(--b-accent) mb-6">{{ $data['badge'] }}</p>
    @endif
    <h1 class="pb-title mb-6 max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap mb-16 -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/2 p-4">
        <p class="pb-heading text-(--b-text)">{{ $item['title'] }}</p>
      </div>
      @endforeach
      </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full mb-16 aspect-[4/3] max-h-[40rem]'])
    @endif
    <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto shadow-sm'])</div>
  </div>
</div>
