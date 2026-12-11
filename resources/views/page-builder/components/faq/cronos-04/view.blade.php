<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        @if ($elements['badge'] && filled($data['badge']))
        <div class="flex justify-center mb-6">
            <div class="bg-(--b-accent)/10 inline-block px-2 py-1 text-xs font-bold">{{ $data['badge'] }}</div>
        </div>
        @endif
        <h1 class="font-heading text-4xl lg:text-5xl text-center mx-auto mb-8 font-bold max-w-md lg:max-w-xl text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text) max-w-lg mx-auto text-center mb-12">{{ $data['subtitle'] }}</p>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <div class="flex flex-wrap -m-4">
            @foreach ($data['items'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/3 p-4 mb-12">
                <svg width="48" height="48" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M32.117 40H27.8293C27.4175 38.8348 26.3062 38 25 38H23C21.3431 38 20 39.3431 20 41C20 42.6568 21.3431 44 23 44H25C26.3062 44 27.4175 43.1652 27.8293 42H32.117C34.2691 42 36.1798 40.6228 36.8604 38.5811L37.3162 37.2136C37.5578 36.4888 38.236 36 39 36C41.7614 36 44 33.7614 44 31V25C44 22.2385 41.7614 20 39 20H38V17.9688C38 10.2368 31.732 3.96875 24 3.96875C16.268 3.96875 10 10.2368 10 17.9688V20H9C6.23858 20 4 22.2385 4 25V31C4 33.7614 6.23858 36 9 36H13C13.5523 36 14 35.5523 14 35V21C14 20.4477 13.5523 20 13 20H12V17.9688C12 11.3413 17.3726 5.96875 24 5.96875C30.6274 5.96875 36 11.3413 36 17.9688V20H35C34.4477 20 34 20.4477 34 21V35C34 35.5523 34.4477 36 35 36H35.6682C35.5701 36.1842 35.4865 36.3783 35.4189 36.5811L34.963 37.9487C34.5547 39.1737 33.4083 40 32.117 40ZM12 22V34H9C7.34315 34 6 32.6568 6 31V25C6 23.3431 7.34315 22 9 22H12ZM36 22V34H39C40.6569 34 42 32.6568 42 31V25C42 23.3431 40.6569 22 39 22H36ZM23 42C22.4477 42 22 41.5523 22 41C22 40.4477 22.4477 40 23 40H25C25.5523 40 26 40.4477 26 41C26 41.5523 25.5523 42 25 42H23Z" fill="currentColor"></path>
                </svg>
                <h6 class="mt-6 mb-4 text-xl font-bold text-(--b-heading)">{{ $item['text'] }}</h6>
                <ul>
                    <li class="mb-2">
                        @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'text-(--b-text)'])
                    </li>
                    <li class="mb-2">
                        @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'text-(--b-text)'])
                    </li>
                    <li class="mb-2">
                        @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'text-(--b-text)'])
                    </li>
                    <li>
                        @include('page-builder.partials.button', ['button' => $item['button_4'], 'class' => 'text-(--b-text)'])
                    </li>
                </ul>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</div>
