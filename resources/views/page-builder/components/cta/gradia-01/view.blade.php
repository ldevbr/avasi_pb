<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4 mb-12">
    <div class="flex flex-wrap -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-xl">
          <h2 class="mb-6 font-heading font-bold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-20 text-base text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-11 font-heading font-semibold w-full lg:w-auto p-5 text-xs uppercase tracking-px'])
          @if ($elements['items'] && filled($data['items']))
          <ul class="flex flex-wrap w-full -m-3.5">
            @foreach ($data['items'] as $item)
            <li class="p-3.5 flex items-center font-heading font-semibold text-lg text-(--b-heading)">
              <svg class="mr-3" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="11" cy="11" r="11" fill="currentColor"></circle>
                <path d="M6.7959 11.6006L9.1982 14.0029L15.2039 7.99713" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <p>{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
  @if ($elements['image'])
  <div class="pl-4 lg:w-1/2 lg:absolute lg:bottom-0 lg:right-0">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative z-10 ml-auto transform hover:-translate-x-28 transition ease-in-out duration-500 w-full', 'placeholderClass' => 'relative z-10 ml-auto transform hover:-translate-x-28 transition ease-in-out duration-500 w-full aspect-[4/3]'])</div>
  @endif
</div>
