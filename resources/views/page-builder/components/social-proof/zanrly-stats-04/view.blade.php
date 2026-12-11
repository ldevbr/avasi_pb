<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 border border-(--b-text)/20 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="mb-12 max-w-lg mx-auto text-center">
          <h2 class="font-heading mb-6 text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -m-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 p-4">
            <div class="py-14 px-8 text-center h-full bg-(--b-surface) rounded-3xl">
              <div class="md:max-w-xs mx-auto">
                <h2 class="font-heading mb-6 text-5xl md:text-6xl lg:text-7xl text-(--b-heading) font-black tracking-tight">
                  <span class="text-transparent bg-clip-text bg-gradient-green-dark">{{ $item['value'] }}</span>
                </h2>
                <h3 class="font-heading mb-3.5 text-xl text-(--b-heading) font-bold">{{ $item['label'] }}</h3>
                <p class="text-(--b-text) font-bold">{{ $item['extra_text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
