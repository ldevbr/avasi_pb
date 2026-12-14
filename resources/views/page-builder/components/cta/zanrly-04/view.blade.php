<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="px-8 md:px-16 rounded-3xl">
      <div class="flex flex-wrap items-center -m-4">
        <div class="w-full md:w-1/2 p-4">
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        <div class="w-full md:w-1/2 p-4">
          <div class="flex flex-wrap md:justify-end -m-2">
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full'])</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
