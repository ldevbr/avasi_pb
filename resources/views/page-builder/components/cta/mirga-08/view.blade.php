<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="rounded-4xl pl-6 lg:pl-24 pr-6">
    <div class="flex flex-wrap justify-between -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-col justify-between h-full pt-24 md:pb-36">
          <div class="w-full mb-12">
            @if ($elements['logos'] && filled($data['logos']))
            <div class="flex flex-wrap gap-4 mb-6">
              @foreach ($data['logos'] as $item)
              @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
              @endforeach
              </div>
            @endif
            <h3 class="text-6xl sm:text-8xl font-semibold mb-6 text-(--b-heading) max-w-md md:max-w-lg font-heading">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl text-(--b-text) font-semibold tracking-tight md:max-w-lg">{{ $data['subtitle'] }}</p>
            @endif
          </div>
          <div class="w-full">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex items-center justify-center text-center h-20 p-5 font-semibold text-2xl tracking-tight'])</div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto md:mr-0 object-cover rounded-4xl w-full', 'placeholderClass' => 'mx-auto md:mr-0 object-cover rounded-4xl w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
