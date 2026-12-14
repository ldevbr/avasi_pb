<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-2 -mb-8">
      <div class="w-full md:w-1/2 px-4 mb-8">
        <div class="pb-card h-full py-12 px-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="h-full flex flex-col text-center">
            <h3 class="pb-title mb-auto text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block max-w-max h-18 mt-12 mb-2 mx-auto w-full'])
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h4 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h4>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="text-(--b-accent)">{{ $data['extra_text'] }}</span>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4 mb-8">
        <div class="pb-card h-full py-12 px-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) shadow-md">
          <div class="h-full flex flex-col text-center">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h3 class="mb-auto text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
            @endif
            @if ($elements['image_2'])
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'block max-w-max h-18 mt-12 mb-2 mx-auto w-full'])
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h4 class="text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="text-(--b-accent)">{{ $data['extra_text_4'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
