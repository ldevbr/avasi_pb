<div class="overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap items-center -mx-4 mb-20 2xl:mb-14">
      <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-display max-w-2xl mt-12 mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-12 lg:mb-16 2xl:mb-24 text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
      <div class="w-full lg:w-1/2 px-4">
      </div>
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="max-w-4xl mx-auto -mb-12 flex flex-wrap items-center justify-center">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-8 mx-auto w-32'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
