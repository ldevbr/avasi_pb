<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="mb-20 max-w-3xl mx-auto text-center">
            <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-center text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl text-(--b-text) font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
        </div>
        <div class="mb-24 w-full overflow-x-auto">
            <table class="w-full min-w-max">
                <thead>
                    <tr class="text-left">
                        <th class="p-0 border-b border-(--b-text)/20">
                            <div class="pb-6"></div>
                        </th>
                        @if ($elements['items'] && filled($data['items']))
                        @foreach ($data['items'] as $item)
                        <th class="p-0 border-b border-(--b-text)/20">
                            <div class="pb-6 px-4 text-center">
                                <span class="text-xl font-bold">{{ $item['text'] }}</span>
                            </div>
                        </th>
                        @endforeach
                        @endif
                        </tr>
                </thead>
                <tbody>
                    @if ($elements['items_2'] && filled($data['items_2']))
                    @foreach ($data['items_2'] as $item)
                    <tr>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <span class="text-lg text-(--b-text) font-medium">{{ $item['text'] }}</span>
                        </td>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <div class="flex items-center justify-center w-7 h-7 mx-auto bg-(--b-surface) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                    <path d="M3.87459 10.3311C3.53396 10.3312 3.20728 10.1958 2.96662 9.95477L0.22153 7.21069C-0.0738435 6.91522 -0.0738435 6.43627 0.22153 6.1408C0.516999 5.84542 0.995953 5.84542 1.29142 6.1408L3.87459 8.72397L10.7086 1.88999C11.004 1.59461 11.483 1.59461 11.7785 1.88999C12.0738 2.18546 12.0738 2.66441 11.7785 2.95988L4.78256 9.95477C4.5419 10.1958 4.21523 10.3312 3.87459 10.3311Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </td>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <div class="flex items-center justify-center w-7 h-7 mx-auto bg-(--b-surface) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                    <path d="M3.87459 10.3311C3.53396 10.3312 3.20728 10.1958 2.96662 9.95477L0.22153 7.21069C-0.0738435 6.91522 -0.0738435 6.43627 0.22153 6.1408C0.516999 5.84542 0.995953 5.84542 1.29142 6.1408L3.87459 8.72397L10.7086 1.88999C11.004 1.59461 11.483 1.59461 11.7785 1.88999C12.0738 2.18546 12.0738 2.66441 11.7785 2.95988L4.78256 9.95477C4.5419 10.1958 4.21523 10.3312 3.87459 10.3311Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </td>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <div class="flex items-center justify-center w-7 h-7 mx-auto bg-(--b-surface) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                    <path d="M3.87459 10.3311C3.53396 10.3312 3.20728 10.1958 2.96662 9.95477L0.22153 7.21069C-0.0738435 6.91522 -0.0738435 6.43627 0.22153 6.1408C0.516999 5.84542 0.995953 5.84542 1.29142 6.1408L3.87459 8.72397L10.7086 1.88999C11.004 1.59461 11.483 1.59461 11.7785 1.88999C12.0738 2.18546 12.0738 2.66441 11.7785 2.95988L4.78256 9.95477C4.5419 10.1958 4.21523 10.3312 3.87459 10.3311Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                    @if ($elements['items_3'] && filled($data['items_3']))
                    @foreach ($data['items_3'] as $item)
                    <tr>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <span class="text-lg text-(--b-text) font-medium">{{ $item['text'] }}</span>
                        </td>
                        <td class="py-6 px-10 border-b border-(--b-text)/20"></td>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <div class="flex items-center justify-center w-7 h-7 mx-auto bg-(--b-surface) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                    <path d="M3.87459 10.3311C3.53396 10.3312 3.20728 10.1958 2.96662 9.95477L0.22153 7.21069C-0.0738435 6.91522 -0.0738435 6.43627 0.22153 6.1408C0.516999 5.84542 0.995953 5.84542 1.29142 6.1408L3.87459 8.72397L10.7086 1.88999C11.004 1.59461 11.483 1.59461 11.7785 1.88999C12.0738 2.18546 12.0738 2.66441 11.7785 2.95988L4.78256 9.95477C4.5419 10.1958 4.21523 10.3312 3.87459 10.3311Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </td>
                        <td class="py-6 px-10 border-b border-(--b-text)/20">
                            <div class="flex items-center justify-center w-7 h-7 mx-auto bg-(--b-surface) rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                    <path d="M3.87459 10.3311C3.53396 10.3312 3.20728 10.1958 2.96662 9.95477L0.22153 7.21069C-0.0738435 6.91522 -0.0738435 6.43627 0.22153 6.1408C0.516999 5.84542 0.995953 5.84542 1.29142 6.1408L3.87459 8.72397L10.7086 1.88999C11.004 1.59461 11.483 1.59461 11.7785 1.88999C12.0738 2.18546 12.0738 2.66441 11.7785 2.95988L4.78256 9.95477C4.5419 10.1958 4.21523 10.3312 3.87459 10.3311Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                    </tbody>
            </table>
        </div>
        <div class="flex justify-center">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold'])
        </div>
    </div>
</div>
