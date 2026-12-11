<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-16 rounded-2xl">
      <div class="flex flex-wrap items-center -m-6 pb-16">
        <div class="w-auto lg:w-1/2 p-6">
          <div class="lg:max-w-md">
            <h2 class="mb-6 font-heading font-semibold text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-10 text-(--b-text) text-base">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap -m-1.5">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="w-full lg:w-auto p-1.5">
                <span class="group relative font-heading px-6 py-4 w-full lg:w-auto uppercase text-(--b-background) text-xs font-semibold bg-(--b-heading) overflow-hidden rounded-md tracking-px">
                  <p class="relative z-10">{{ $data['extra_text'] }}</p>
                </span>
              </div>
              @endif
              <div class="w-full lg:w-auto p-1.5">
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary font-heading px-6 py-4 w-full lg:w-auto uppercase text-xs font-semibold tracking-px'])
              </div>
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-auto lg:w-1/2 p-6">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto transform hover:-translate-x-24 transition ease-in-out duration-500 w-full', 'placeholderClass' => 'mx-auto transform hover:-translate-x-24 transition ease-in-out duration-500 w-full aspect-[4/3]'])</div>
        @endif
      </div>
      <ul class="flex flex-wrap w-full border-t border-(--b-text)/30">
        @foreach ($data['benefits'] as $item)
        <li class="p-3.5 lg:p-7 flex items-center font-heading font-semibold text-lg text-(--b-heading)">
          <p>{{ $item['title'] }}</p>
        </li>
        @endforeach
        </ul>
    </div>
  </div>
</div>
