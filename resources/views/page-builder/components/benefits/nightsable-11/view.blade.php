<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="flex flex-wrap lg:items-center -m-8 lg:-m-12">
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8 lg:p-12">
          <div class="mx-auto">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
        <div class="w-full md:w-1/2 p-8 lg:p-12">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-8 text-(--b-heading)/60">{{ $data['subtitle'] }}</p>
          @endif
          <ul class="mb-8">
            @foreach ($data['benefits'] as $item)
            <li class="inline-flex mb-3.5">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-3.5 w-full aspect-[4/3] max-h-[40rem]'])
              <span class="pb-heading text-(--b-heading)">{{ $item['title'] }}</span>
            </li>
            @endforeach
            </ul>
          <div class="flex flex-wrap -m-2">
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
            @if ($elements['secondary_button'])
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
