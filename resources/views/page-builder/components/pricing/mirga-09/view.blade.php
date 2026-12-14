<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container mb-24 text-center">
      <h1 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-12 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @if ($elements['items'] && filled($data['items']))
      <div class="max-w-max mx-auto p-3 border border-(--b-text)/20 rounded-2xl md:rounded-full">
        <div class="flex flex-wrap gap-4">
          @foreach ($data['items'] as $item)
          <div class="w-full sm:w-auto">
            <div class="block px-9 text-center border border-transparent hover:border-(--b-accent) rounded-full transition duration-200">
              <div class="flex items-center justify-center h-14">
                <svg class="inline-block mr-4" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
                <span>{{ $item['text'] }}</span>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
    <div class="flex flex-wrap items-end -m-2 mb-20">
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="pb-card p-10 bg-(--b-background) border border-(--b-text)/20">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-4">{{ $data['extra_text'] }}</p>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-12 flex items-center">{{ $data['extra_text_2'] }}</p>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="mb-16 md:mb-36">
            @foreach ($data['items_2'] as $item)
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
              </div>
              <span class="text-(--b-text)">{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full bg-transparent'])
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="pb-card bg-(--b-background) overflow-hidden border border-(--b-text)/20">
          @if ($elements['note'] && filled($data['note']))
          <div class="py-2 px-10 bg-(--b-accent)">
            <p>{{ $data['note'] }}</p>
          </div>
          @endif
          <div class="p-10">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="mb-4">{{ $data['extra_text_3'] }}</p>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="mb-12 flex items-center">{{ $data['extra_text_4'] }}</p>
            @endif
            @if ($elements['items_3'] && filled($data['items_3']))
            <ul class="mb-16 md:mb-36">
              @foreach ($data['items_3'] as $item)
              <li class="mb-2.5 flex items-center">
                <div class="mr-4">
                  <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
                </div>
                <span class="text-(--b-text)">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full bg-transparent'])
            @endif
          </div>
        </div>
      </div>
      @foreach ($data['plans'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="pb-card p-10 bg-(--b-background) border border-(--b-text)/20">
          <p class="pb-heading mb-4">{{ $item['name'] }}</p>
          <p class="pb-price mb-12 flex items-center">{{ $item['price'] }}</p>
          <ul class="mb-16 md:mb-36">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
              </div>
              <span class="text-(--b-text) font-medium tracking-tight">{{ $line }}</span>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full bg-transparent'])
        </div>
      </div>
      @endforeach
      </div>
    <div class="pb-container w-full overflow-x-auto">
      <table class="w-full min-w-max">
        <tbody>
          @if ($elements['items_6'] && filled($data['items_6']))
          <tr class="text-left">
          @foreach ($data['items_6'] as $item)
          <th class="p-0">
            <div class="pb-9 px-9">
              <p>{{ $item['text'] }}</p>
            </div>
          </th>
          @endforeach
          </tr>
          @endif
        @if ($elements['items_4'] && filled($data['items_4']))
        @foreach ($data['items_4'] as $item)
        <tr>
          <td>
            <div class="pb-card flex items-center px-9 bg-(--b-accent)/10">
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-accent)/10">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-accent)/10">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-accent)/10">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
          <td>
            <div class="pb-card flex justify-center items-center px-12 bg-(--b-accent)/10">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
        </tr>
        @endforeach
        @endif
        @if ($elements['items_5'] && filled($data['items_5']))
        @foreach ($data['items_5'] as $item)
        <tr>
          <td>
            <div class="pb-card flex items-center px-9 bg-(--b-accent)/10">
              <p class="text-(--b-text)">{{ $item['text'] }}</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-accent)/10"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-accent)/10">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-accent)/10"></div>
          </td>
          <td>
            <div class="pb-card flex justify-center items-center px-12 bg-(--b-accent)/10">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
        </tr>
        @endforeach
        @endif
        <tr>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <td>
            <div class="pb-card flex items-center px-9 bg-(--b-background)">
              <p class="text-(--b-text)">{{ $data['extra_text_5'] }}</p>
            </div>
          </td>
          @endif
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-background)"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-background)">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-(--b-background)">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
          <td>
            <div class="pb-card flex justify-center items-center px-12 bg-(--b-background)">
              <svg class="inline-block" width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="currentColor"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="currentColor"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="currentColor"></line></svg>
            </div>
          </td>
        </tr>
        </tbody></table>
    </div>
  </div>
</div>
