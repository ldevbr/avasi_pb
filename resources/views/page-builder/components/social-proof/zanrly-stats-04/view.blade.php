<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card px-8 border border-(--b-text)/20">
      <div class="pb-container">
        <div class="mb-12 max-w-lg mx-auto text-center">
          <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        @if ($elements['stats'] && filled($data['stats']))
        <div class="flex flex-wrap -m-4">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 p-4">
            <div class="pb-card py-14 px-8 text-center h-full bg-(--b-surface)">
              <div class="md:max-w-xs mx-auto">
                <h2 class="pb-heading mb-6 text-(--b-heading)">
                  <span class="pb-stat text-transparent bg-clip-text">{{ $item['value'] }}</span>
                </h2>
                <h3 class="mb-3.5 text-(--b-heading)">{{ $item['label'] }}</h3>
                <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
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
