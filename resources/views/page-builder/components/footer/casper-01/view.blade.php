<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 right-0 w-40 md:w-52 xl:w-auto mt-16 xl:mt-24 lg:mr-24', 'placeholderClass' => 'absolute top-0 right-0 w-40 md:w-52 xl:w-auto mt-16 xl:mt-24 lg:mr-24 aspect-[4/3]'])
  @endif
  <div class="relative container mx-auto px-4">
    <div class="max-w-4xl xl:max-w-6xl mb-20">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="block mb-20">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h3 class="font-heading text-4xl sm:text-5xl sm:text-6xl font-medium text-(--b-background) tracking-tight mb-20">{{ $data['subtitle'] }}</h3>
      @endif
      <div class="-mb-6">
        <div class="inline-flex mb-6 mr-12 items-center">
          <div class="flex justify-center items-center w-12 h-12 rounded-full bg-(--b-accent)">
            <svg width="24" height="25" viewbox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M21 10.5C21 17.5 12 23.5 12 23.5C12 23.5 3 17.5 3 10.5C3 8.11305 3.94821 5.82387 5.63604 4.13604C7.32387 2.44821 9.61305 1.5 12 1.5C14.3869 1.5 16.6761 2.44821 18.364 4.13604C20.0518 5.82387 21 8.11305 21 10.5Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M12 13.5C13.6569 13.5 15 12.1569 15 10.5C15 8.84315 13.6569 7.5 12 7.5C10.3431 7.5 9 8.84315 9 10.5C9 12.1569 10.3431 13.5 12 13.5Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <div class="ml-3">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="block text-(--b-background) tracking-tight">{{ $data['extra_text'] }}</span>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="block text-(--b-background) tracking-tight">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
        <div class="inline-flex mb-6 items-center">
          <div class="flex justify-center items-center w-12 h-12 rounded-full bg-(--b-accent)">
            <svg width="24" height="25" viewbox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7 9.5L11.38 12.99C11.5565 13.1295 11.775 13.2054 12 13.2054C12.225 13.2054 12.4435 13.1295 12.62 12.99L17 9.5M20 19.5H4C3.73478 19.5 3.48043 19.3946 3.29289 19.2071C3.10536 19.0196 3 18.7652 3 18.5V6.5C3 6.23478 3.10536 5.98043 3.29289 5.79289C3.48043 5.60536 3.73478 5.5 4 5.5H20C20.2652 5.5 20.5196 5.60536 20.7071 5.79289C20.8946 5.98043 21 6.23478 21 6.5V18.5C21 18.7652 20.8946 19.0196 20.7071 19.2071C20.5196 19.3946 20.2652 19.5 20 19.5Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div class="ml-3">
            <span class="block text-(--b-background) tracking-tight">{{ $data['extra_text_3'] }}</span>
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="pt-10 border-t border-(--b-text)/20">
      <div class="md:flex items-center justify-between">
        @if ($elements['copyright'] && filled($data['copyright']))
        <div class="mb-6 md:mb-0">
          <span class="text-(--b-text) tracking-tight">{{ $data['copyright'] }}</span>
        </div>
        @endif
        @if ($elements['menu'])
        <div>@foreach ($pb->menu($data['menu']) as $link)
<a href="{{ $link['href'] ?? '#' }}" class="inline-block mr-10 text-(--b-background) hover:underline tracking-tight" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
        @endif
      </div>
    </div>
  </div>
</div>
