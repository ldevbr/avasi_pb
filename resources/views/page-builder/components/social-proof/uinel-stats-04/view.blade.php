<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
        <div class="pb-card pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background)">
          <h3 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h3>
          <div class=""></div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-3">
        <div class="pb-card pt-12 pb-20 px-8 md:px-12 lg:px-16 bg-(--b-background)">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="pb-lead mb-8 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          <div class=""></div>
        </div>
      </div>
    </div>
  </div>
</div>
