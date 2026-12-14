<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="pb-card p-6 bg-(--b-background)">
          <h3 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h3>
          <div class=""></div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <div class="pb-card p-6 bg-(--b-background)">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          <div class=""></div>
        </div>
      </div>
    </div>
  </div>
</div>
