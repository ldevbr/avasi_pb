<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-(--b-text) text-center mb-12">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -mx-4 -mb-10 items-center">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-10">
        <div class="p-4 h-52 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
      </div>
      @endforeach
      </div>
  </div>
</div>
