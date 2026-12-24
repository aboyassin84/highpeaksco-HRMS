@php
    $depth = $depth ?? 0;
    $level = min((int) $depth, 3);
    $siblings = (int) ($siblings ?? 1);
@endphp
<li class="org-node org-level-{{ $level }} {{ $siblings <= 1 ? 'org-solo' : '' }}">
    <article class="org-card">
        <div class="org-role">{{ $node->title }}</div>
        <div class="org-person">{{ $node->personLabel() }}</div>
        @if($node->employee && $node->employee->job_title)
            <div class="org-meta">{{ $node->employee->job_title }}</div>
        @endif
        @if($node->department)
            <div class="org-dept">{{ $node->department->name }}</div>
        @endif
        @if(empty($viewOnly))
            <div class="org-actions no-print">
                <button type="button" class="org-btn org-open" data-mode="child" data-parent="{{ $node->id }}" title="إضافة تابع" aria-label="إضافة تابع">
                    <i class="fas fa-plus"></i>
                </button>
                <button type="button" class="org-btn org-open"
                    data-mode="edit"
                    data-id="{{ $node->id }}"
                    data-title="{{ $node->title }}"
                    data-person-mode="{{ $node->employee_id ? 'employee' : 'text' }}"
                    data-person-name="{{ $node->person_name }}"
                    data-employee-id="{{ $node->employee_id }}"
                    data-department-id="{{ $node->department_id }}"
                    data-parent-id="{{ $node->parent_id }}"
                    title="تعديل" aria-label="تعديل">
                    <i class="fas fa-pen"></i>
                </button>
                <form method="POST" action="{{ route('org-chart.move', $node) }}">
                    @csrf
                    <input type="hidden" name="direction" value="right">
                    <button type="submit" class="org-btn" title="تحريك لليمين" aria-label="تحريك لليمين"><i class="fas fa-arrow-right"></i></button>
                </form>
                <form method="POST" action="{{ route('org-chart.move', $node) }}">
                    @csrf
                    <input type="hidden" name="direction" value="left">
                    <button type="submit" class="org-btn" title="تحريك لليسار" aria-label="تحريك لليسار"><i class="fas fa-arrow-left"></i></button>
                </form>
                <button type="button" class="org-btn org-danger org-delete"
                    data-id="{{ $node->id }}"
                    data-title="{{ $node->title }}"
                    title="حذف" aria-label="حذف">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        @endif
    </article>
    @if($node->children->isNotEmpty())
        <ul>
            @foreach($node->children as $child)
                @include('org-chart.node', ['node' => $child, 'depth' => $depth + 1, 'siblings' => $node->children->count()])
            @endforeach
        </ul>
    @endif
</li>