<div class="relative overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-14 lg:mb-0">
        <div class="max-w-md lg:max-w-sm mx-auto lg:mx-0">
          <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 lg:pl-0">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-3/12 px-2 mb-8 md:mb-0 h-full lg:pb-8">
            <div class="mb-8">
              <div class="p-4 h-40 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
            </div>
            <div>
              <div class="p-4 h-40 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
            </div>
          </div>
          @endforeach
          @if ($elements['image'])
          <div class="w-full md:w-6/12 px-4 mb-8 md:mb-0 h-full self-center">
            <div>
              <div class="p-4 h-64 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])</div>
            </div>
          </div>
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
