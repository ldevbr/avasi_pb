<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-14 lg:mb-0">
        <div class="max-w-md lg:max-w-sm mx-auto lg:mx-0">
          <h2 class="text-4xl md:text-5xl font-heading mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="leading-8">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 lg:pl-0">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-3/12 px-2 mb-8 md:mb-0 h-full lg:pb-8">
            <div class="mb-8">
              <div class="p-4 h-40 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</div>
            </div>
            <div>
              <div class="p-4 h-40 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</div>
            </div>
          </div>
          @endforeach
          @if ($elements['image'])
          <div class="w-full md:w-6/12 px-4 mb-8 md:mb-0 h-full self-center">
            <div>
              <div class="p-4 h-64 flex items-center justify-center bg-(--b-accent)/10">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</div>
            </div>
          </div>
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
