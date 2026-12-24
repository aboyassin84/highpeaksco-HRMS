<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\OrgChartNode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrgChartController extends Controller
{
    public function index()
    {
        $this->authorizeChart();

        $nodes = OrgChartNode::with(['employee:id,name,job_title,is_active', 'department:id,name'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $grouped = $nodes->groupBy(fn (OrgChartNode $node) => $node->parent_id ?: 0);
        $nest = function ($parentId) use (&$nest, $grouped) {
            return ($grouped[$parentId] ?? collect())->map(function (OrgChartNode $node) use ($nest) {
                $node->setRelation('children', $nest($node->id));

                return $node;
            })->values();
        };

        $linkedIds = $nodes->pluck('employee_id')->filter()->all();
        $employees = Employee::query()
            ->where(function ($query) use ($linkedIds) {
                $query->where('is_active', 1);
                if ($linkedIds) {
                    $query->orWhereIn('id', $linkedIds);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'job_title', 'is_active']);

        return view('org-chart.index', [
            'roots' => $nest(0),
            'nodes' => $nodes,
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeChart();
        $payload = $this->payload($request);
        $payload['sort_order'] = $this->nextSort($payload['parent_id']);
        OrgChartNode::create($payload);

        return redirect()->route('org-chart.index')->with('success', 'تمت إضافة المنصب إلى الهيكل.');
    }

    public function update(Request $request, OrgChartNode $node)
    {
        $this->authorizeChart();
        $payload = $this->payload($request, $node);
        $parentChanged = (int) ($node->parent_id ?? 0) !== (int) ($payload['parent_id'] ?? 0);
        if ($parentChanged) {
            $payload['sort_order'] = $this->nextSort($payload['parent_id']);
        }
        $node->update($payload);

        return redirect()->route('org-chart.index')->with('success', 'تم تحديث المنصب.');
    }

    public function move(Request $request, OrgChartNode $node)
    {
        $this->authorizeChart();
        $direction = $request->validate([
            'direction' => 'required|in:right,left',
        ])['direction'];

        $siblings = OrgChartNode::siblings($node->parent_id)->orderBy('sort_order')->orderBy('id')->get()->values();
        foreach ($siblings as $index => $sibling) {
            if ((int) $sibling->sort_order !== $index) {
                $sibling->sort_order = $index;
                $sibling->save();
            }
        }

        $index = $siblings->search(fn (OrgChartNode $sibling) => $sibling->id === $node->id);
        $target = $direction === 'right' ? $index - 1 : $index + 1;
        if ($index === false || $target < 0 || $target >= $siblings->count()) {
            return back();
        }

        $current = $siblings[$index];
        $other = $siblings[$target];
        $currentSort = $current->sort_order;
        $current->sort_order = $other->sort_order;
        $other->sort_order = $currentSort;
        $current->save();
        $other->save();

        return back();
    }

    public function destroy(Request $request, OrgChartNode $node)
    {
        $this->authorizeChart();
        $mode = $request->validate([
            'mode' => 'required|in:lift,branch',
        ])['mode'];

        DB::transaction(function () use ($node, $mode) {
            if ($mode === 'lift') {
                $sort = $this->nextSort($node->parent_id);
                $children = OrgChartNode::where('parent_id', $node->id)->orderBy('sort_order')->orderBy('id')->get();
                foreach ($children as $child) {
                    $child->update([
                        'parent_id' => $node->parent_id,
                        'sort_order' => $sort,
                    ]);
                    $sort++;
                }
                $node->delete();

                return;
            }

            $this->deleteBranch($node);
        });

        return redirect()->route('org-chart.index')->with('success', 'تم حذف المنصب من الهيكل.');
    }

    private function authorizeChart(): void
    {
        abort_unless(auth()->user() && auth()->user()->can('الهيكل الوظيفي'), 403);
    }

    private function payload(Request $request, ?OrgChartNode $node = null): array
    {
        $request->merge([
            'employee_id' => $request->input('employee_id') ?: null,
            'department_id' => $request->input('department_id') ?: null,
            'parent_id' => $request->input('parent_id') ?: null,
        ]);

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'person_mode' => 'required|in:text,employee',
            'person_name' => 'nullable|string|max:150|required_if:person_mode,text',
            'employee_id' => 'nullable|integer|exists:employees,id|required_if:person_mode,employee|unique:org_chart_nodes,employee_id'.($node ? ','.$node->id : ''),
            'department_id' => 'nullable|integer|exists:departments,id',
            'parent_id' => 'nullable|integer|exists:org_chart_nodes,id',
        ], [
            'title.required' => 'اكتب المسمى الظاهر على المربع.',
            'person_name.required_if' => 'اكتب الاسم، أو بدّل الاختيار إلى موظف.',
            'employee_id.required_if' => 'اختر الموظف، أو بدّل الاختيار إلى اسم مكتوب.',
            'employee_id.unique' => 'هذا الموظف موجود بالفعل في الهيكل.',
        ]);

        $parentId = $data['parent_id'] ? (int) $data['parent_id'] : null;
        if ($node && $parentId && ($parentId === $node->id || $this->parentCreatesCycle($node, $parentId))) {
            throw ValidationException::withMessages([
                'parent_id' => 'لا يمكن وضع المنصب تحت نفسه أو تحت أحد تابعيه.',
            ]);
        }

        return [
            'title' => trim($data['title']),
            'person_name' => $data['person_mode'] === 'text' ? trim((string) $data['person_name']) : null,
            'employee_id' => $data['person_mode'] === 'employee' ? (int) $data['employee_id'] : null,
            'department_id' => $data['department_id'] ? (int) $data['department_id'] : null,
            'parent_id' => $parentId,
        ];
    }

    private function parentCreatesCycle(OrgChartNode $node, int $parentId): bool
    {
        $currentId = $parentId;
        $guard = 0;
        while ($currentId && $guard < 100) {
            if ($currentId === $node->id) {
                return true;
            }
            $currentId = OrgChartNode::whereKey($currentId)->value('parent_id');
            $guard++;
        }

        return false;
    }

    private function nextSort($parentId): int
    {
        $max = OrgChartNode::siblings($parentId)->max('sort_order');

        return $max === null ? 0 : ((int) $max + 1);
    }

    private function deleteBranch(OrgChartNode $node): void
    {
        OrgChartNode::where('parent_id', $node->id)->orderBy('id')->get()->each(function (OrgChartNode $child) {
            $this->deleteBranch($child);
        });
        $node->delete();
    }
}
