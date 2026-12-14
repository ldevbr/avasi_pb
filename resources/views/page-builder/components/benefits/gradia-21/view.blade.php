<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-16 max-w-md mx-auto">
      <h2 class="pb-title mb-5 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    @foreach ($data['benefits'] as $item)
    <div class="flex flex-wrap justify-center -m-2 mb-7">
      @foreach ($pb->lines($item['features']) as $line)
      <div class="w-auto p-2">
        <div class="font-heading flex items-center font-semibold px-4 py-2.5 text-lg text-(--b-heading) bg-(--b-background) rounded-full">
          <div class="mr-3 w-3.5 h-3.5 rounded-full"></div>
          <p>{{ $line }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endforeach
    </div>
</div>
