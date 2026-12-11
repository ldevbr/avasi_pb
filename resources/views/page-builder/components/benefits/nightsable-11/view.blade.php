<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-5xl mx-auto">
      <div class="flex flex-wrap lg:items-center -m-8 lg:-m-12">
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8 lg:p-12">
          <div class="mx-auto">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'rounded-3xl w-full', 'placeholderClass' => 'rounded-3xl w-full aspect-[4/3]'])
          </div>
        </div>
        @endif
        <div class="w-full md:w-1/2 p-8 lg:p-12">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading mb-6 text-7xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-(--b-heading)/60">{{ $data['subtitle'] }}</p>
          @endif
          <ul class="mb-8">
            @foreach ($data['benefits'] as $item)
            <li class="inline-flex mb-3.5">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mr-3.5 w-full', 'placeholderClass' => 'mr-3.5 w-full aspect-[4/3]'])
              <span class="text-(--b-heading)">{{ $item['title'] }}</span>
            </li>
            @endforeach
            </ul>
          <div class="flex flex-wrap -m-2">
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-8 py-4 tracking-tighter border-2'])</div>
            @if ($elements['secondary_button'])
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-8 py-4 tracking-tighter border-2'])</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
