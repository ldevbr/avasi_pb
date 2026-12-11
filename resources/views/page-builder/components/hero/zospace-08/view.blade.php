<div class="overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4 mb-20 2xl:mb-14">
      <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-lg font-bold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="max-w-2xl mt-12 mb-12 text-6xl 2xl:text-8xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-12 lg:mb-16 2xl:mb-24 text-xl text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-12 py-5 text-lg font-bold'])
      </div>
      <div class="w-full lg:w-1/2 px-4">
      </div>
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="max-w-4xl mx-auto -mb-12 flex flex-wrap items-center justify-center">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
