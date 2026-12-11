<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl text-center mx-auto">
      <h2 class="mb-5 font-heading font-bold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-10 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="mb-20 w-64 mx-auto border border-(--b-text)/20 overflow-hidden rounded-full">
        <div class="relative flex p-0.5">
          @foreach ($data['items'] as $item)
          <div class="relative w-1/2 flex items-center justify-center">
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'block py-3.5 font-heading text-xs text-(--b-background) font-semibold uppercase tracking-px rounded-full'])
            @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'hidden py-3.5 font-heading text-xs text-(--b-heading) font-semibold uppercase tracking-px rounded-full'])
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <tbody><tr>
          <th></th>
          <th>
            <div class="px-12 pb-7 text-left">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h3 class="mb-1 font-heading text-xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
              @endif
              @if ($elements['items_4'] && filled($data['items_4']))
              @foreach ($data['items_4'] as $item)
              <p class="mb-1 font-heading font-bold text-3xl text-transparent bg-clip-text bg-gradient-orange">{{ $item['text'] }}</p>
              @endforeach
              @endif
              </div>
          </th>
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <th>
            <div class="px-12 pb-7 text-left">
              <h3 class="mb-1 font-heading text-xl font-bold text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="mb-1 font-heading font-bold text-3xl text-transparent bg-clip-text bg-gradient-orange">{{ $item['text'] }}</p>
              <p class="hidden mb-1 font-heading font-bold text-3xl text-transparent bg-clip-text bg-gradient-orange">{{ $item['extra_text'] }}</p>
              <p class="text-sm font-normal text-(--b-text)">{{ $item['extra_text_2'] }}</p>
            </div>
          </th>
          @endforeach
          @endif
          </tr>
        @foreach ($data['plans'] as $item)
        <tr>
          @foreach ($pb->lines($item['features']) as $line)
          <td class="border-b border-t border-(--b-text)/20">
            <div class="pt-6 pb-4 px-12 pl-0">
              <p class="text-lg text-(--b-heading)">{{ $line }}</p>
            </div>
          </td>
          @endforeach
          </tr>
        @endforeach
        @if ($elements['items_2'] && filled($data['items_2']))
        @foreach ($data['items_2'] as $item)
        <tr>
          <td class="border-b border-t border-(--b-text)/20">
            <div class="py-4 px-12 pl-0">
              <p class="text-lg text-(--b-heading)">{{ $item['text'] }}</p>
            </div>
          </td>
          <td class="border-b border-t border-(--b-text)/20">
            <div class="py-4 px-12">
              <p class="font-heading font-semibold text-lg">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="currentColor"></path>
                </svg>
              </p>
            </div>
          </td>
          <td class="border-b border-t border-(--b-text)/20">
            <div class="py-4 px-12">
              <p class="font-heading font-semibold text-lg">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="currentColor"></path>
                </svg>
              </p>
            </div>
          </td>
          <td class="border-b border-t border-(--b-text)/20">
            <div class="py-4 px-12">
              <p class="font-heading font-semibold text-lg">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="currentColor"></path>
                </svg>
              </p>
            </div>
          </td>
          <td class="border-b border-t border-(--b-text)/20">
            <div class="py-4 px-12">
              <p class="font-heading font-semibold text-lg">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="currentColor"></path>
                </svg>
              </p>
            </div>
          </td>
        </tr>
        @endforeach
        @endif
        <tr>
          <td>
            <div class="py-4 px-12 pl-0"></div>
          </td>
          <td>
            <div class="pt-4 px-12">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary font-heading font-bold px-11 py-2.5 text-base border'])
            </div>
          </td>
          @if ($elements['note'] && filled($data['note']))
          <td>
            <div class="pt-4 px-12">
              <span class="group relative font-heading font-bold px-11 py-2.5 text-base bg-gradient-orange text-(--b-background) overflow-hidden rounded-md">
                <p class="relative z-10 group-hover:text-(--b-background)">{{ $data['note'] }}</p>
              </span>
            </div>
          </td>
          @endif
          @if ($elements['secondary_button'])
          <td>
            <div class="pt-4 px-12">
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary font-heading font-bold px-11 py-2.5 text-base border'])
            </div>
          </td>
          @endif
          @if ($elements['link'])
          <td>
            <div class="pt-4 px-12">
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary font-heading font-bold px-11 py-2.5 text-base border'])
            </div>
          </td>
          @endif
        </tr>
      </tbody></table>
    </div>
  </div>
</div>
