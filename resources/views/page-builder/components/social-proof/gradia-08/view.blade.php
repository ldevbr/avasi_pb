<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-12 text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-6 divide-x divide-(--b-text)/20">
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap -m-8">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-8">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</div>
          @endforeach
          </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="md:mx-auto">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-5 w-full', 'placeholderClass' => 'mb-5 w-full aspect-[4/3]'])
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-2.5 font-heading font-semibold text-lg text-(--b-heading)">{{ $data['extra_text'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-1">
            <div class="w-auto p-1">
              <div class="flex items-center -m-1"></div>
            </div>
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-auto p-1">
              <p class="font-heading font-medium text-base text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
