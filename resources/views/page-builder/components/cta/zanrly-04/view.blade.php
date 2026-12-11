<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 md:px-16 rounded-3xl">
      <div class="flex flex-wrap items-center -m-4">
        <div class="w-full md:w-1/2 p-4">
          <h2 class="font-heading text-4xl md:text-5xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
        </div>
        <div class="w-full md:w-1/2 p-4">
          <div class="flex flex-wrap md:justify-end -m-2">
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block w-full px-8 py-3.5 text-lg text-center font-bold'])</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
