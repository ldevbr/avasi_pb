<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="relative max-w-2xl mx-auto mb-14 text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden md:block absolute bottom-0 left-0 -ml-40 lg:-ml-80 xl:-ml-112 lg:-mb-24 w-52 lg:w-auto', 'placeholderClass' => 'hidden md:block absolute bottom-0 left-0 -ml-40 lg:-ml-80 xl:-ml-112 lg:-mb-24 w-52 lg:w-auto aspect-[4/3]'])
      @endif
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-flex items-center px-3.5 h-7 mb-4 text-xs font-medium text-(--b-heading) leading-6 bg-gradient-tag rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl xl:text-7xl font-medium text-(--b-heading) tracking-tight mb-4">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-md mx-auto text-lg text-(--b-text) tracking-tight">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="px-4 overflow-x-auto">
      <table class="table-auto text-(--b-heading) w-full min-w-max">
        <thead>
          <tr class="border-b border-(--b-text)/20">
            <th class="pb-12 pr-4"></th>
            @foreach ($data['plans'] as $item)
            <th class="pb-12 px-4">
              <div class="relative w-64 p-6 rounded-2xl overflow-hidden">
                <div class="relative">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-18 h-18 mb-6', 'placeholderClass' => 'block w-18 h-18 mb-6'])
                  <div class="flex items-end">{{ $item['price'] }}</div>
                </div>
              </div>
            </th>
            @endforeach
            </tr>
        </thead>
        <tbody>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <tr>
            <td class="p-0">
              <div class="flex items-center py-4 px-8 h-18 text-lg font-medium tracking-tight">
                <span class="relative">{{ $item['text'] }}</span>
              </div>
            </td>
            <td class="p-0">
              <div class="flex items-center justify-center h-18">
                <div class="flex items-center justify-center w-5 h-5 rounded-full bg-(--b-accent)">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.4732 4.80667C12.4112 4.74418 12.3375 4.69458 12.2563 4.66074C12.175 4.62689 12.0879 4.60947 11.9999 4.60947C11.9119 4.60947 11.8247 4.62689 11.7435 4.66074C11.6623 4.69458 11.5885 4.74418 11.5266 4.80667L6.55989 9.78L4.47322 7.68667C4.40887 7.62451 4.33291 7.57563 4.24967 7.54283C4.16644 7.51003 4.07755 7.49394 3.9881 7.49549C3.89865 7.49703 3.81037 7.51619 3.72832 7.55185C3.64627 7.58751 3.57204 7.63898 3.50989 7.70333C3.44773 7.76768 3.39885 7.84364 3.36605 7.92688C3.33324 8.01011 3.31716 8.099 3.31871 8.18845C3.32025 8.2779 3.3394 8.36618 3.37507 8.44823C3.41073 8.53028 3.4622 8.60451 3.52655 8.66667L6.08655 11.2267C6.14853 11.2892 6.22226 11.3387 6.3035 11.3726C6.38474 11.4064 6.47188 11.4239 6.55989 11.4239C6.64789 11.4239 6.73503 11.4064 6.81627 11.3726C6.89751 11.3387 6.97124 11.2892 7.03322 11.2267L12.4732 5.78667C12.5409 5.72424 12.5949 5.64847 12.6318 5.56414C12.6688 5.4798 12.6878 5.38873 12.6878 5.29667C12.6878 5.2046 12.6688 5.11353 12.6318 5.02919C12.5949 4.94486 12.5409 4.86909 12.4732 4.80667Z" fill="black"></path>
                  </svg>
                </div>
              </div>
            </td>
            <td class="p-0">
              <div class="flex items-center justify-center h-18">
                <div class="flex items-center justify-center w-5 h-5 rounded-full bg-(--b-accent)">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.4732 4.80667C12.4112 4.74418 12.3375 4.69458 12.2563 4.66074C12.175 4.62689 12.0879 4.60947 11.9999 4.60947C11.9119 4.60947 11.8247 4.62689 11.7435 4.66074C11.6623 4.69458 11.5885 4.74418 11.5266 4.80667L6.55989 9.78L4.47322 7.68667C4.40887 7.62451 4.33291 7.57563 4.24967 7.54283C4.16644 7.51003 4.07755 7.49394 3.9881 7.49549C3.89865 7.49703 3.81037 7.51619 3.72832 7.55185C3.64627 7.58751 3.57204 7.63898 3.50989 7.70333C3.44773 7.76768 3.39885 7.84364 3.36605 7.92688C3.33324 8.01011 3.31716 8.099 3.31871 8.18845C3.32025 8.2779 3.3394 8.36618 3.37507 8.44823C3.41073 8.53028 3.4622 8.60451 3.52655 8.66667L6.08655 11.2267C6.14853 11.2892 6.22226 11.3387 6.3035 11.3726C6.38474 11.4064 6.47188 11.4239 6.55989 11.4239C6.64789 11.4239 6.73503 11.4064 6.81627 11.3726C6.89751 11.3387 6.97124 11.2892 7.03322 11.2267L12.4732 5.78667C12.5409 5.72424 12.5949 5.64847 12.6318 5.56414C12.6688 5.4798 12.6878 5.38873 12.6878 5.29667C12.6878 5.2046 12.6688 5.11353 12.6318 5.02919C12.5949 4.94486 12.5409 4.86909 12.4732 4.80667Z" fill="black"></path>
                  </svg>
                </div>
              </div>
            </td>
            <td class="p-0">
              <div class="flex items-center justify-center h-18">
                <div class="flex items-center justify-center w-5 h-5 rounded-full bg-(--b-accent)">
                  <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.4732 4.80667C12.4112 4.74418 12.3375 4.69458 12.2563 4.66074C12.175 4.62689 12.0879 4.60947 11.9999 4.60947C11.9119 4.60947 11.8247 4.62689 11.7435 4.66074C11.6623 4.69458 11.5885 4.74418 11.5266 4.80667L6.55989 9.78L4.47322 7.68667C4.40887 7.62451 4.33291 7.57563 4.24967 7.54283C4.16644 7.51003 4.07755 7.49394 3.9881 7.49549C3.89865 7.49703 3.81037 7.51619 3.72832 7.55185C3.64627 7.58751 3.57204 7.63898 3.50989 7.70333C3.44773 7.76768 3.39885 7.84364 3.36605 7.92688C3.33324 8.01011 3.31716 8.099 3.31871 8.18845C3.32025 8.2779 3.3394 8.36618 3.37507 8.44823C3.41073 8.53028 3.4622 8.60451 3.52655 8.66667L6.08655 11.2267C6.14853 11.2892 6.22226 11.3387 6.3035 11.3726C6.38474 11.4064 6.47188 11.4239 6.55989 11.4239C6.64789 11.4239 6.73503 11.4064 6.81627 11.3726C6.89751 11.3387 6.97124 11.2892 7.03322 11.2267L12.4732 5.78667C12.5409 5.72424 12.5949 5.64847 12.6318 5.56414C12.6688 5.4798 12.6878 5.38873 12.6878 5.29667C12.6878 5.2046 12.6688 5.11353 12.6318 5.02919C12.5949 4.94486 12.5409 4.86909 12.4732 4.80667Z" fill="black"></path>
                  </svg>
                </div>
              </div>
            </td>
          </tr>
          @endforeach
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <tr>
            @foreach ($data['items_2'] as $item)
            <td class="p-0">
              <div class="relative flex items-center py-4 px-8 h-18 text-lg font-medium tracking-tight">
                <span class="relative">{{ $item['text'] }}</span>
              </div>
            </td>
            @endforeach
            </tr>
          @endif
          </tbody>
      </table>
    </div>
  </div>
</div>
