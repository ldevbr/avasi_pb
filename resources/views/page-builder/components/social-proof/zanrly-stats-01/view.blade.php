<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/3 p-4">
        <div class="flex flex-col justify-end p-10 pt-20 lg:pt-40 bg-(--b-background) h-full border border-(--b-text)/20 rounded-3xl">
          <h2 class="font-heading text-3xl text-(--b-heading) font-bold tracking-tight">{{ $data['title'] }}</h2>
        </div>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full md:w-1/3 p-4">
        <div class="flex flex-col justify-end p-10 pt-20 lg:pt-40 bg-(--b-background) h-full border border-(--b-text)/20 rounded-3xl">
          <h2 class="font-heading text-3xl text-(--b-heading) font-bold tracking-tight">{{ $data['subtitle'] }}</h2>
        </div>
      </div>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <div class="w-full md:w-1/3 p-4">
        <div class="flex flex-col justify-end p-10 pt-20 lg:pt-40 bg-(--b-background) h-full border border-(--b-text)/20 rounded-3xl">
          <h2 class="font-heading text-3xl text-(--b-heading) font-bold tracking-tight">{{ $data['extra_text'] }}</h2>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
