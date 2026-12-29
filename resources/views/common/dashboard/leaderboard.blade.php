{{-- Ranked list with value bars. Needs: $boardId, $title, $note, $empty, $people, $rows (id, name, count, value) --}}
@php $best = max(1, (float) $rows->max('value')); @endphp
<section class="sxd-panel" aria-labelledby="sxd-{{ $boardId }}-title">
    <div class="sxd-panel-head">
        <h2 id="sxd-{{ $boardId }}-title">{{ $title }}</h2>
        @if ($note)<span class="sxd-muted">{{ $note }}</span>@endif
    </div>
    @if ($rows->isEmpty())
        <div class="sxd-empty"><i class="fa-solid {{ $people ? 'fa-trophy' : 'fa-box-open' }}" aria-hidden="true"></i><p>{{ $empty }}</p></div>
    @else
        <ol class="sxd-board">
            @foreach ($rows as $index => $row)
                <li>
                    <span class="sxd-rank {{ $index < 3 ? 'is-top-' . ($index + 1) : '' }}">{{ $index + 1 }}</span>
                    @if ($people)
                        @include('common.dashboard.avatar', ['id' => $row['id'], 'name' => $row['name']])
                    @endif
                    <div class="sxd-board-body">
                        <div class="sxd-board-line">
                            <span class="sxd-board-name">{{ $row['name'] }}</span>
                            <strong>{{ \App\Support\PipelineStages::rupees($row['value']) }}</strong>
                        </div>
                        <div class="sxd-board-line">
                            <span class="sxd-board-track" aria-hidden="true"><span style="width: {{ (float) $row['value'] / $best * 100 }}%"></span></span>
                            <span class="sxd-muted">{{ $row['count'] }} {{ (int) $row['count'] === 1 ? 'deal' : 'deals' }}</span>
                        </div>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</section>
