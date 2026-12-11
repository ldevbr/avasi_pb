<div class="overflow-hidden overflow-x-clip">
  <nav class="relative px-10">
    <div class="flex items-center justify-between">
      @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
      <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-14">
      @else
      <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
      @endif
      <div class="hidden xl:absolute xl:top-1/2 xl:left-1/2 xl:transform xl:-translate-y-1/2 xl:-translate-x-1/2 xl:flex lg:justify-center gap-7">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex gap-7 items-center text-lg tracking-tight font-medium transition duration-200'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'flex gap-7 items-center text-lg tracking-tight font-medium transition duration-200'])
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'flex gap-7 items-center text-lg tracking-tight font-medium transition duration-200'])
        @endif
        @if ($elements['link_2'])
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'flex gap-7 items-center text-lg tracking-tight font-medium transition duration-200'])
        @endif
        @if ($elements['link_3'])
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'flex items-center text-lg tracking-tight font-medium transition duration-200'])
        @endif
      </div>
      <div class="hidden xl:flex items-center gap-2">
        <span class="hidden 2xl:block mr-8">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
            <g clip-path="url(#clip0_231_6677)">
              <path d="M19.6343 17.871L15.7634 13.9984C18.6598 10.1278 17.87 4.64195 13.9994 1.74551C10.1288 -1.15092 4.64292 -0.361157 1.74649 3.50949C-1.14994 7.38013 -0.36018 12.866 3.51046 15.7624C6.61969 18.0891 10.8901 18.0891 13.9994 15.7624L17.872 19.635C18.3587 20.1216 19.1477 20.1216 19.6343 19.635C20.121 19.1483 20.121 18.3593 19.6343 17.8727L19.6343 17.871ZM8.7872 15.015C5.34716 15.015 2.55848 12.2263 2.55848 8.78623C2.55848 5.34618 5.34716 2.55751 8.7872 2.55751C12.2273 2.55751 15.0159 5.34618 15.0159 8.78623C15.0123 12.2247 12.2257 15.0113 8.7872 15.015Z" fill="currentColor"></path>
            </g>
            <defs><clippath><rect width="20" height="20" fill="white"></rect></clippath></defs>
          </svg>
        </span>
        @if ($elements['link_4'])
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl bg-transparent border'])
        @endif
        @if ($elements['link_5'])
        @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl bg-transparent border'])
        @endif
      </div>
    </div>
  </nav>
</div>
