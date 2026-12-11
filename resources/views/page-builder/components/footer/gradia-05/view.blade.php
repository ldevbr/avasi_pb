<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-6">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-3/12 p-6">
        <div class="h-full">
          <h3 class="mb-9 font-heading font-semibold text-xs text-(--b-text) uppercase tracking-px">{{ $item['text'] }}</h3>
          @if ($elements['menu'])
          <ul>
            @foreach ($pb->menu($data['menu']) as $link)
            <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="font-heading font-medium text-base text-(--b-heading) hover:text-(--b-text)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      @endforeach
      </div>
    @endif
    <div class="pt-20 pb-8">
      <div class="border-b border-(--b-text)/20"></div>
    </div>
    <div class="flex flex-wrap items-center justify-between pb-8 -m-6">
      @if ($elements['copyright'] && filled($data['copyright']))
      <div class="w-auto p-6">
        <p class="text-sm text-(--b-heading)">{{ $data['copyright'] }}</p>
      </div>
      @endif
      <div class="w-auto p-6">
        <div class="flex flex-wrap items-center -m-1.5">
          <div class="w-auto p-1.5">
            <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2.5 6.66667L9.0755 11.0503C9.63533 11.4236 10.3647 11.4236 10.9245 11.0503L17.5 6.66667M4.16667 15.8333H15.8333C16.7538 15.8333 17.5 15.0871 17.5 14.1667V5.83334C17.5 4.91286 16.7538 4.16667 15.8333 4.16667H4.16667C3.24619 4.16667 2.5 4.91286 2.5 5.83334V14.1667C2.5 15.0871 3.24619 15.8333 4.16667 15.8333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="w-auto p-1.5">
            <h3 class="font-heading font-medium text-base text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
