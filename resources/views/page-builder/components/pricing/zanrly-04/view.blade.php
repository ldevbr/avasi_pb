<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-12 max-w-2xl mx-auto text-center">
      <h2 class="font-heading text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/3 p-4">
        <div class="flex flex-col justify-between p-8 h-full bg-(--b-background) rounded-3xl">
          <div class="flex-initial mb-6">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="inline-block mb-6 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['subtitle'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="font-heading text-4xl text-(--b-heading) font-black tracking-tight">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="mb-8 text-sm text-(--b-text) font-bold">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="flex items-center mb-4">
                <svg class="mr-2.5" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1667L15.8337 5.83333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p class="text-(--b-heading) font-bold">{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
          <div class="flex-initial">
            <div class="flex flex-wrap -m-2">
              <div class="w-full p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
            </div>
          </div>
        </div>
      </div>
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="flex flex-col justify-between p-8 h-full bg-(--b-surface) border border-(--b-text)/20 rounded-3xl shadow-md">
          <div class="flex-initial mb-6">
            <span class="inline-block mb-6 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $item['name'] }}</span>
            <h2 class="font-heading text-4xl text-(--b-heading) font-black tracking-tight">{{ $item['price'] }}</h2>
            <p class="mb-8 text-sm text-(--b-text) font-bold">{{ $item['period'] }}</p>
            <ul>
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-4">
                <svg class="mr-2.5" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1667L15.8337 5.83333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p class="text-(--b-heading) font-bold">{{ $line }}</p>
              </li>
              @endforeach
              </ul>
          </div>
          <div class="flex-initial">
            <div class="flex flex-wrap -m-2">
              <div class="w-full p-2">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary block w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
