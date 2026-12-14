<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="relative max-w-xl mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          <div class="max-w-md">
            <div class="flex flex-wrap -mx-4 -mb-12">
              @foreach ($data['logos'] as $item)
              <div class="w-full sm:w-1/2 px-4 mb-12">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
              </div>
              @endforeach
              </div>
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-xl mx-auto lg:mr-0">
            <h2 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead max-w-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
