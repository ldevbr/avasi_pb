<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mb-10">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-sm font-semibold uppercase">{{ $data['badge'] }}</span>
      @endif
      <h4 class="font-heading text-3xl sm:text-4xl mt-2 text-(--b-heading)">{{ $data['title'] }}</h4>
    </div>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 px-4 mb-8">
        <div class="flex h-32 px-4 items-center justify-center border-r border-transparent md:border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block', 'placeholderClass' => 'block h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
