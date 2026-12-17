{{--
    Questions of a FAQ block that open on click (no JavaScript).

    - `class`: classes of the list (default space-y-3);
    - `itemClass`: classes of each question (default: card on the surface color).
--}}
<div class="{{ $class ?? 'space-y-3' }}">
    @foreach ($data['questions'] as $question)
        <details class="group {{ $itemClass ?? 'pb-card bg-(--b-surface) px-6 py-4' }}">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-(--b-heading) [&::-webkit-details-marker]:hidden">
                {{ $question['question'] }}
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 shrink-0 text-(--b-accent) transition group-open:rotate-180" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
            </summary>
            <p class="mt-3 leading-relaxed whitespace-pre-line">{{ $question['answer'] }}</p>
        </details>
    @endforeach
</div>
