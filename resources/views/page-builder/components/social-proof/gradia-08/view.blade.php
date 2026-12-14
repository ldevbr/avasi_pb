<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-12 text-(--b-heading)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-6 divide-x divide-(--b-text)/20">
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap -m-8">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-8">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
          @endforeach
          </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="md:mx-auto">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-5 w-full aspect-[4/3] max-h-[40rem]'])
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-2.5 text-(--b-heading)">{{ $data['extra_text'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-1">
            <div class="w-auto p-1">
              <div class="flex items-center -m-1"></div>
            </div>
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-auto p-1">
              <p class="text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
