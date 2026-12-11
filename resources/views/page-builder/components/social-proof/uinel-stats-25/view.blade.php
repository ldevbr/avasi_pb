<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="px-8 rounded-2xl">
      <div class="text-right mb-6">
        <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
          <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
        </span>
      </div>
      @if ($elements['badge'] && filled($data['badge']))
      <div class="inline-block px-6 py-1 mb-8 leading-7 font-bold tracking-tight text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</div>
      @endif
      <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-10 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-wrap items-center justify-between">
        <div class="flex flex-wrap items-center">
          @foreach ($data['logos'] as $item)
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          @endforeach
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="relative flex justify-center items-center">
            <span class="absolute left-1 text-sm font-heading font-semibold">{{ $data['extra_text'] }}</span>
          </div>
          @endif
        </div>
        <div class="flex">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary flex mr-4 p-1 border border-transparent'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary flex p-1 border border-transparent'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
