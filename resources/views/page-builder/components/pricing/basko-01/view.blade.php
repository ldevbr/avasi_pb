<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -m-2 mb-8">
      <div class="w-auto p-2">
        <h3 class="text-3xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h3>
      </div>
      <div class="w-auto p-2">
        <span class="flex p-2 border border-(--b-text)/20 rounded-full">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="inline-block px-6 py-2.5 font-medium tracking-tight bg-(--b-accent) hover:bg-(--b-accent) text-(--b-button-text) rounded-full transition duration-500">{{ $data['subtitle'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="px-6 py-2.5 font-medium tracking-tight rounded-full">{{ $data['extra_text'] }}</span>
          @endif
        </span>
      </div>
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 p-8">
        <div class="p-10 bg-(--b-surface) rounded-t-lg">
          <h4 class="mb-2 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $item['name'] }}</h4>
          <p class="text-xl tracking-tight">{{ $item['text'] }}</p>
        </div>
        <div class="relative px-10 bg-(--b-surface) rounded-b-lg">
          <div class="flex flex-wrap justify-between items-center py-1">
            <div class="w-auto p-2">
              <h3 class="text-3xl text-(--b-background) font-semibold">{{ $item['price'] }}</h3>
              <h3 class="hidden text-3xl text-(--b-background) font-semibold">{{ $item['period'] }}</h3>
            </div>
            <div class="w-auto p-2">
              <p class="text-(--b-background) font-medium tracking-tight">{{ $item['extra_text'] }}</p>
              <p class="hidden text-(--b-background) font-medium tracking-tight">{{ $item['extra_text_2'] }}</p>
            </div>
          </div>
        </div>
        <div class="pt-4 px-10 pb-11 border-l border-r border-b rounded-b-lg">
          <div class="py-5 border-b border-(--b-text)/20">
            <div class="flex flex-wrap items-center justify-between -m-2">
              <div class="w-auto p-2">
                <p class="text-(--b-text) tracking-tight">{{ $item['extra_text_3'] }}</p>
              </div>
              <div class="w-auto p-2">
                <p class="font-medium tracking-tight">{{ $item['extra_text_4'] }}</p>
              </div>
            </div>
          </div>
          <div class="py-5 border-b border-(--b-text)/20">
            <div class="flex flex-wrap items-center justify-between -m-2">
              <div class="w-auto p-2">
                <p class="text-(--b-text) tracking-tight">{{ $item['extra_text_5'] }}</p>
              </div>
              <div class="w-auto p-2">
                <p class="font-medium tracking-tight">{{ $item['extra_text_6'] }}</p>
              </div>
            </div>
          </div>
          <div class="py-5 border-b border-(--b-text)/20">
            <div class="flex flex-wrap items-center justify-between -m-2">
              <div class="w-auto p-2">
                <p class="text-(--b-text) tracking-tight">{{ $item['extra_text_7'] }}</p>
              </div>
              <div class="w-auto p-2">
                <p class="font-medium tracking-tight">{{ $item['extra_text_8'] }}</p>
              </div>
            </div>
          </div>
          <div class="py-5 border-b border-(--b-text)/20">
            <div class="flex flex-wrap items-center justify-between -m-2">
              <div class="w-auto p-2">
                <p class="text-(--b-text) tracking-tight">{{ $item['extra_text_9'] }}</p>
              </div>
              <div class="w-auto p-2">
                <p class="font-medium tracking-tight">{{ $item['extra_text_10'] }}</p>
              </div>
            </div>
          </div>
          <div class="mb-8 py-5 border-b border-(--b-text)/20">
            <div class="flex flex-wrap items-center justify-between -m-2">
              <div class="w-auto p-2">
                <p class="text-(--b-text) tracking-tight">{{ $item['extra_text_11'] }}</p>
              </div>
              <div class="w-auto p-2">
                <p class="font-medium tracking-tight">{{ $item['extra_text_12'] }}</p>
              </div>
            </div>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 w-full text-center font-semibold tracking-tight border'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
