<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-12 max-w-2xl mx-auto text-center">
      <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/3 p-4">
        <div class="pb-card flex flex-col justify-between p-8 h-full bg-(--b-background)">
          <div class="flex-initial mb-6">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="pb-lead inline-block mb-6 text-(--b-accent) uppercase">{{ $data['subtitle'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-(--b-heading)">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-sm mb-8 text-(--b-text)">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="flex items-center mb-4">
                <svg class="mr-2.5" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 10.8333L7.50033 14.1667L15.8337 5.83333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p class="text-(--b-heading)">{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
          <div class="flex-initial">
            <div class="flex flex-wrap -m-2">
              <div class="w-full p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
            </div>
          </div>
        </div>
      </div>
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="pb-card flex flex-col justify-between p-8 h-full bg-(--b-surface) border border-(--b-text)/20 shadow-md">
          <div class="flex-initial mb-6">
            <span class="pb-heading inline-block mb-6 text-(--b-accent) uppercase">{{ $item['name'] }}</span>
            <h2 class="pb-price text-(--b-heading)">{{ $item['price'] }}</h2>
            <p class="text-sm mb-8 text-(--b-text)">{{ $item['period'] }}</p>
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
              <div class="w-full p-2">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full'])</div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
