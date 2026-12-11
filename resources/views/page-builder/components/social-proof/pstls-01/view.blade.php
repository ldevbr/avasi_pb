<div class="relative overflow-x-clip">
  <div class="relative z-10">
    <div class="container px-4 mx-auto">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8 mb-20 text-center text-(--b-background)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-wrap -mx-4 items-center">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/4 px-4 text-center mb-14 lg:mb-0">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])</div>
        @endforeach
        </div>
    </div>
  </div>
</div>
