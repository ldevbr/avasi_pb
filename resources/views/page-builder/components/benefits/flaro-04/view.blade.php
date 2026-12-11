<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/3 p-8">
        <div class="md:max-w-sm">
          <div class="flex flex-wrap items-center -m-3">
            @if ($elements['image'])
            <div class="w-auto p-3">
              <div class="flex items-center justify-center w-20 h-20 bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
            </div>
            @endif
            <div class="flex-1 p-3">
              <h3 class="text-xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h3>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 p-8">
        <div class="md:max-w-sm">
          <div class="flex flex-wrap items-center -m-3">
            @if ($elements['image_2'])
            <div class="w-auto p-3">
              <div class="flex items-center justify-center w-20 h-20 bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
            </div>
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="flex-1 p-3">
              <h3 class="text-xl font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</h3>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/3 p-8">
        <div class="md:max-w-sm">
          <div class="flex flex-wrap items-center -m-3">
            @if ($elements['image_3'])
            <div class="w-auto p-3">
              <div class="flex items-center justify-center w-20 h-20 bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
            </div>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="flex-1 p-3">
              <h3 class="text-xl font-semibold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
