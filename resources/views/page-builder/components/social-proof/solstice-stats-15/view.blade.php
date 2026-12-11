<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="bg-(--b-accent) rounded-2xl py-6 px-4 h-full flex flex-col justify-center">
          <h2 class="text-(--b-button-text) text-5xl lg:text-6xl font-bold font-heading text-center mb-4">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-button-text) font-medium text-center">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full lg:w-1/2 p-4">
        @foreach ($data['stats'] as $item)
        <div class="bg-(--b-accent) rounded-2xl py-6 px-4 mb-6">
          <h2 class="text-(--b-button-text) text-5xl lg:text-6xl font-bold font-heading text-center mb-4">{{ $item['value'] }}</h2>
          <p class="text-(--b-button-text) font-medium text-center">{{ $item['label'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
