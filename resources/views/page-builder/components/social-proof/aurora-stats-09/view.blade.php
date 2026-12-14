  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-xs mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/3 px-4 mb-6 md:mb-0">
          <div class="pt-6 text-center pb-12 md:pb-6 md:pr-4 lg:pr-0 border-b md:border-b-0 md:border-r border-(--b-text)/10">
            <div class="flex mb-4 items-center justify-center">
              <span class="flex items-center justify-center w-10 h-10 mr-4 bg-(--b-background)/10 border border-(--b-text)/20 rounded-full">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.15647 6.8633L9.32107 2.50313C9.59895 1.9434 10.4017 1.9434 10.6796 2.50313L12.8442 6.8633L17.6849 7.5668C18.306 7.65706 18.5535 8.41614 18.1039 8.85159L14.6018 12.2431L15.4283 17.0345C15.5344 17.6498 14.8848 18.119 14.3291 17.8284L10.0003 15.565L5.67155 17.8284C5.11583 18.119 4.46623 17.6498 4.57237 17.0345L5.39887 12.2431L1.89678 8.85159C1.44714 8.41614 1.69468 7.65706 2.31576 7.5668L7.15647 6.8633Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="pb-stat text-(--b-heading)">{{ $item['value'] }}</span>
            </div>
            <span class="text-(--b-heading)">{{ $item['label'] }}</span>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
