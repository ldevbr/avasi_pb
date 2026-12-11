<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="font-heading mb-24 text-6xl text-center text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
    <div class="w-full overflow-x-auto">
      <table class="w-full min-w-max">
        <thead>
          <tr>
            <th class="p-0 px-4"></th>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <th class="p-0 px-4">
              <div class="flex items-center justify-center pb-7">
                <div class="inline-block px-5 py-1 font-semibold text-(--b-button-text) bg-(--b-accent) tracking-tight rounded-full">{{ $item['text'] }}</div>
              </div>
            </th>
            @endforeach
            @endif
            </tr>
        </thead>
        <tbody>
          @foreach ($data['plans'] as $item)
          <tr>
            @foreach ($pb->lines($item['features']) as $line)
            <td class="py-8 border-b border-(--b-text)/20">
              <p class="font-semibold text-(--b-heading) tracking-tight">{{ $line }}</p>
            </td>
            @endforeach
            </tr>
          @endforeach
          </tbody>
      </table>
    </div>
  </div>
</div>
