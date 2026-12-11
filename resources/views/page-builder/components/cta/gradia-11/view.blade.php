<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-between -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-xl">
          <h2 class="font-heading font-bold text-(--b-heading) text-6xl sm:text-7xl">{{ $data['title'] }}</h2>
        </div>
      </div>
      @if ($elements['logos'] && filled($data['logos']))
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap md:justify-end -m-2">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-2"><span>@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</span></div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
