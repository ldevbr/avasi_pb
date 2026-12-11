<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="relative z-10 md:max-w-md">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading mb-6 text-6xl md:text-7xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-(--b-heading)/60">{{ $data['subtitle'] }}</p>
          @endif
          <ul>
            @foreach ($data['benefits'] as $item)
            <li class="inline-flex mb-3.5">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-3.5 w-full', 'placeholderClass' => 'mr-3.5 w-full aspect-[4/3]'])
              <span class="text-(--b-heading)">{{ $item['title'] }}</span>
            </li>
            @endforeach
            </ul>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
