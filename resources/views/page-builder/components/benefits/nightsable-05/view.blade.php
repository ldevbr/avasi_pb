<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-tighter-xl">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="px-10 pt-14 pb-12 h-full bg-gradient-radial-dark border border-(--b-text)/30 rounded-3xl">
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block mb-6 px-5 py-3 text-sm font-medium tracking-tight border-2'])
          <h3 class="mb-6 text-4xl text-(--b-heading) tracking-tighter-xl">{{ $item['title'] }}</h3>
          <p class="mb-40 text-(--b-heading)">{{ $item['text'] }}</p>
          <span class="inline-block">
            <svg width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M24.1689 2L2.11268 24" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M24.1689 22.1732V2H3.94413" stroke="white" stroke-width="3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
