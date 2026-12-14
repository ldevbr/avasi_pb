<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-2/5 px-4 mb-20 lg:mb-0">
        <div class="lg:max-w-lg">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-8 mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-3/5 px-4">
        <div class="flex justify-center items-center">
          @if ($elements['image'])
          <div class="pb-card py-8 px-2 sm:px-6 mr-3 bg-(--b-surface)">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-16 mx-auto w-full'])
          </div>
          @endif
          @foreach ($data['logos'] as $item)
          <div class="flex flex-col mr-3">
            <div class="pb-card inline-block ml-auto py-12 px-4 sm:px-8 mb-3 bg-(--b-surface)">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 mx-auto w-32'])
            </div>
            <div class="pb-card py-16 px-2 sm:px-12 bg-(--b-surface)">
              @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-4 md:h-8 mx-auto w-32'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
