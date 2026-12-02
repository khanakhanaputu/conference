{{-- Tabel tanggal penting dengan garis rambut. Variabel: $dates, $class (opsional) --}}
<ol class="border-t border-ink {{ $class ?? '' }}">
    @foreach ($dates as $date)
        <li class="grid grid-cols-[2.5rem_1fr] gap-x-4 gap-y-1 border-b border-line py-5 sm:grid-cols-[3.5rem_1fr_auto] sm:items-baseline">
            <span class="text-sm font-medium tabular-nums text-muted">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <div>
                <p class="flex items-center gap-2 text-lg {{ $date->is_highlight ? 'font-bold text-ink' : 'font-normal text-ink' }}">
                    {{ $date->label }}
                    @if ($date->is_highlight)
                        @include('site.partials.spark', ['class' => 'h-3.5 w-3.5'])
                    @endif
                </p>
                @if ($date->note)
                    <p class="text-sm font-light text-muted">{{ $date->note }}</p>
                @endif
            </div>
            <p class="col-start-2 text-base sm:col-start-3 sm:text-right {{ $date->is_highlight ? 'font-bold text-accent' : 'font-light text-ink' }}">
                <time datetime="{{ $date->date->toDateString() }}">{{ $date->date_label }}</time>
            </p>
        </li>
    @endforeach
</ol>
