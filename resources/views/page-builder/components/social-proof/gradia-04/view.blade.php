<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="max-w-sm">
          @if ($elements['badge'] && filled($data['badge']))
          <p class="mb-5 inline-block font-heading font-semibold text-transparent bg-clip-text bg-gradient-cyan uppercase tracking-px">{{ $data['badge'] }}</p>
          @endif
          <h2 class="font-heading font-semibold text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center md:justify-start -m-5">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-5">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
