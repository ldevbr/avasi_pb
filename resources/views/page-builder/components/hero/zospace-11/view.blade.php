<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative lg:absolute h-128 w-full lg:w-1/2 mt-6 px-4">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'lg:absolute left-0 top-0 lg:-ml-48 w-full h-96 lg:h-128 2xl:h-144 object-cover', 'placeholderClass' => 'lg:absolute left-0 top-0 lg:-ml-48 w-full h-96 lg:h-128 2xl:h-144 object-cover'])
    @endif
    <div class="absolute bottom-0 left-0 w-52 h-92 ml-10 mb-6">
      @if ($elements['image_2'])
      @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
      @endif
      <span class="absolute bottom-0 left-0 ml-6 mb-6 pt-3 pb-4 px-6 flex items-center hover:text-(--b-accent) bg-(--b-background) border-t-4 border-(--b-accent) rounded-t-sm rounded-b-2xl">
        <svg class="h-3 w-2 mr-2 text-(--b-accent)" width="11" height="13" viewbox="0 0 11 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.66236 5.29284L2.44137 0.349369C2.10789 0.120911 1.77189 0 1.4926 0C0.952657 0 0.618652 0.433344 0.618652 1.15871V11.843C0.618652 12.5675 0.952237 13 1.49092 13C1.77062 13 2.10126 12.879 2.43548 12.6499L9.65984 7.70653C10.1244 7.3881 10.3817 6.9596 10.3817 6.49942C10.3818 6.03956 10.1275 5.61116 9.66236 5.29284Z" fill="currentColor"></path>
        </svg>
        @if ($elements['badge'] && filled($data['badge']))
        <p class="text-lg font-bold">{{ $data['badge'] }}</p>
        @endif
      </span>
    </div>
  </div>
  <div class="container px-4 mx-auto pt-12 lg:pt-16">
    <div class="flex flex-wrap -mx-4 mb-24 lg:mb-32 2xl:mb-40">
      <div class="w-full lg:w-1/2 lg:ml-auto px-4">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="text-lg text-(--b-accent) font-bold">{{ $data['extra_text'] }}</span>
        @endif
        <h2 class="max-w-sm my-8 lg:my-12 text-6xl 2xl:text-7xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-16 mb-20 2xl:mb-24 text-(--b-text) text-xl">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-12 py-6 text-lg font-bold'])
      </div>
    </div>
    @if ($elements['logos'] && filled($data['logos']))
    <div class="max-w-6xl mx-auto -mb-12 flex flex-wrap items-center justify-center">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-8 mx-auto', 'placeholderClass' => 'h-8 mx-auto w-28'])
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
