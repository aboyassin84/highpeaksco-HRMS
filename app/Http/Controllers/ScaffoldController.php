<?php
// app/Http/Controllers/ScaffoldController.php

namespace App\Http\Controllers;

use App\Models\Scaffold;
use App\Models\Project;
use App\Models\ScaffoldBalance;
use App\Models\AssemblyBom; 
use App\Models\ScaffoldMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ScaffoldController extends Controller
{
    // ==========================================
    // الصفحة الرئيسية
    // ==========================================
  
// ==========================================
// الصفحة الرئيسية
// ==========================================
public function index()
{
    $projectIds = Auth::user()->accessibleProjectIds();
    $scaffolds = Scaffold::with(['balances' => function ($q) use ($projectIds) {
        $q->whereIn('project_id', $projectIds)->with('project');
    }])->orderBy('id', 'desc')->get();
    $projects = Project::where('is_active', true)
        ->whereIn('id', $projectIds)
        ->orderBy('name')
        ->get();
    
    // حساب عدد المشاريع التي بها أرصدة (طريقة مختصرة)
    $projectsWithBalance = $projects->filter(function($project) use ($scaffolds) {
        return $scaffolds->contains(function($scaffold) use ($project) {
            $balance = $scaffold->balances->where('project_id', $project->id)->first();
            return $balance && $balance->quantity > 0;
        });
    })->count();
    
    return view('scaffolds.index', compact('scaffolds', 'projects', 'projectsWithBalance'));
}
    
    // ==========================================
    // إضافة جديدة
    // ==========================================
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|in:scaffold,other',
            'name' => 'required|string|max:255',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);
        
        Scaffold::create([
            'category' => $request->category,
            'name' => $request->name,
            'length' => ($request->category == 'scaffold') ? $request->length : null,
            'width' => ($request->category == 'scaffold') ? $request->width : null,
            'height' => ($request->category == 'scaffold') ? $request->height : null,
            'description' => $request->description,
        ]);
        
        return redirect()->back()->with('success', 'تم الإضافة بنجاح');
    }
    
    // ==========================================
    // تعديل
    // ==========================================
    public function update(Request $request, $id)
    {
        $scaffold = Scaffold::findOrFail($id);
        
        $request->validate([
            'category' => 'required|in:scaffold,other',
            'name' => 'required|string|max:255',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);
        
        $scaffold->update([
            'category' => $request->category,
            'name' => $request->name,
            'length' => ($request->category == 'scaffold') ? $request->length : null,
            'width' => ($request->category == 'scaffold') ? $request->width : null,
            'height' => ($request->category == 'scaffold') ? $request->height : null,
            'description' => $request->description,
        ]);
        
        return redirect()->back()->with('success', 'تم التعديل بنجاح');
    }
    
    // ==========================================
    // حذف
    // ==========================================
    public function destroy($id)
    {
        $scaffold = Scaffold::findOrFail($id);
        
        $hasBalance = $scaffold->balances()->where('quantity', '>', 0)->exists();
        
        if ($hasBalance) {
            return redirect()->back()->with('error', 'لا يمكن الحذف لأن لها أرصدة في المشاريع');
        }
        
        $scaffold->delete();
        
        return redirect()->back()->with('success', 'تم الحذف بنجاح');
    }
    
    // ==========================================
    // تحديث الرصيد
    // ==========================================
    public function updateBalance(Request $request)
    {
        $request->validate([
            'scaffold_id' => 'required|exists:scaffolds,id',
            'project_id' => 'required|exists:projects,id',
            'receiver_name' => 'nullable|string|max:255',
            'quantity' => 'required|integer|min:0'
        ]);
        
        $scaffold = Scaffold::findOrFail($request->scaffold_id);
        $oldQuantity = $scaffold->getBalanceInProject($request->project_id);
        $newQuantity = $request->quantity;
        
        if ($oldQuantity == $newQuantity) {
            return redirect()->back()->with('info', 'الرصيد لم يتغير');
        }
        
        DB::transaction(function () use ($request, $scaffold, $oldQuantity, $newQuantity) {
            // تحديث الرصيد
            ScaffoldBalance::updateOrCreate(
                [
                    'scaffold_id' => $request->scaffold_id,
                    'project_id' => $request->project_id
                ],
                ['quantity' => $newQuantity]
            );
            
            // تسجيل الحركة
            $movementType = $newQuantity > $oldQuantity ? 'in' : 'out';
            $difference = abs($newQuantity - $oldQuantity);
            
            ScaffoldMovement::create([
                'scaffold_id' => $request->scaffold_id,
                'from_project_id' => $newQuantity < $oldQuantity ? $request->project_id : null,
                'to_project_id' => $newQuantity > $oldQuantity ? $request->project_id : null,
                'movement_type' => $movementType,
                'quantity' => $difference,
                'balance_before' => $oldQuantity,
                'balance_after' => $newQuantity,
                'reason' => $request->reason ?? 'تعديل يدوي',
                'receiver_name' => $request->receiver_name, 
                'movement_date' => now(),
                'created_by' => Auth::id(),
            ]);
        });
        
        return redirect()->back()->with('success', 'تم تحديث الرصيد بنجاح');
    }
    
    // ==========================================
    // نقل بين المشاريع
    // ==========================================
    public function transfer(Request $request)
{
    $request->validate([
        'scaffold_id' => 'required|exists:scaffolds,id',
        'from_project_id' => 'required|exists:projects,id',
        'to_project_id' => 'required|exists:projects,id|different:from_project_id',
        'quantity' => 'required|integer|min:1',
        'delivered_by' => 'nullable|string|max:255',
        'received_by' => 'nullable|string|max:255'
    ]);

    if (!Auth::user()->canAccessProject($request->from_project_id)
        || !Auth::user()->canAccessProject($request->to_project_id)) {
        abort(403, 'غير مصرح لك بهذا المشروع');
    }
    
    $scaffold = Scaffold::findOrFail($request->scaffold_id);
    
    try {
        DB::transaction(function () use ($request, $scaffold) {
            // الرصيد في المصدر
            $fromBalance = ScaffoldBalance::where('scaffold_id', $request->scaffold_id)
                ->where('project_id', $request->from_project_id)
                ->first();
            
            if (!$fromBalance || $fromBalance->quantity < $request->quantity) {
                throw new \Exception('الرصيد غير كافٍ');
            }
            
            $oldFromQuantity = $fromBalance->quantity;
            $newFromQuantity = $oldFromQuantity - $request->quantity;
            
            if ($newFromQuantity == 0) {
                $fromBalance->delete();
            } else {
                $fromBalance->update(['quantity' => $newFromQuantity]);
            }
            
            // تسجيل حركة خروج (منصرف) - delivered_by
            ScaffoldMovement::create([
                'scaffold_id' => $request->scaffold_id,
                'from_project_id' => $request->from_project_id,
                'to_project_id' => null,
                'movement_type' => 'out',
                'quantity' => $request->quantity,
                'balance_before' => $oldFromQuantity,
                'balance_after' => $newFromQuantity,
                'reason' => $request->reason ?? 'نقل إلى مشروع آخر',
                'receiver_name' => $request->delivered_by,
                'movement_date' => now(),
                'created_by' => Auth::id(),
            ]);
            
            // الرصيد في الهدف
            $toBalance = ScaffoldBalance::firstOrCreate(
                [
                    'scaffold_id' => $request->scaffold_id,
                    'project_id' => $request->to_project_id
                ],
                ['quantity' => 0]
            );
            
            $oldToQuantity = $toBalance->quantity;
            $newToQuantity = $oldToQuantity + $request->quantity;
            $toBalance->update(['quantity' => $newToQuantity]);
            
            // تسجيل حركة دخول (وارد) - received_by
            ScaffoldMovement::create([
                'scaffold_id' => $request->scaffold_id,
                'from_project_id' => null,
                'to_project_id' => $request->to_project_id,
                'movement_type' => 'in',
                'quantity' => $request->quantity,
                'balance_before' => $oldToQuantity,
                'balance_after' => $newToQuantity,
                'reason' => $request->reason ?? 'وارد من مشروع آخر',
                'receiver_name' => $request->received_by,
                'movement_date' => now(),
                'created_by' => Auth::id(),
            ]);
        });
        
        return redirect()->back()->with('success', 'تم النقل بنجاح');
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}
    
    // ==========================================
    // تقرير الأرصدة
    // ==========================================
    public function report()
    {
        $projectIds = Auth::user()->accessibleProjectIds();
        $scaffolds = Scaffold::with(['balances' => function ($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds)->with('project');
        }])->get();
        
        $reportData = [];
        
        // بناء البيانات للتقرير
        foreach ($scaffolds as $scaffold) {
            foreach ($scaffold->balances as $balance) {
                if ($balance->quantity > 0 && $balance->project) {
                    $projectId = $balance->project_id;
                    
                    if (!isset($reportData[$projectId])) {
                        $reportData[$projectId] = [
                            'project' => $balance->project,
                            'total' => 0,
                            'items' => []
                        ];
                    }
                    
                    $reportData[$projectId]['total'] += $balance->quantity;
                    $reportData[$projectId]['items'][] = [
                        'scaffold' => $scaffold,
                        'quantity' => $balance->quantity
                    ];
                }
            }
        }
        
        // المشاريع التي لها رصيد فقط
        $projectsWithBalance = collect($reportData)->map(function($data) {
            return $data['project'];
        })->values();
        
        return view('scaffolds.report', compact('reportData', 'projectsWithBalance'));
    }
    
   
// ==========================================
// سجل حركات سقالة معينة مع الفلترة
// ==========================================
public function movements(Request $request, $id)
{
    $scaffold = Scaffold::with(['movements.fromProject', 'movements.toProject', 'movements.createdBy'])
        ->findOrFail($id);

    $userProjectIds = Auth::user()->accessibleProjectIds();
    
    // بناء الاستعلام الأساسي
    $query = $scaffold->movements()->where(function ($q) use ($userProjectIds) {
        $q->whereIn('from_project_id', $userProjectIds)
          ->orWhereIn('to_project_id', $userProjectIds);
    });
    
    // فلتر التاريخ من
    if ($request->filled('from_date')) {
        $query->whereDate('movement_date', '>=', $request->from_date);
    }
    
    // فلتر التاريخ إلى
    if ($request->filled('to_date')) {
        $query->whereDate('movement_date', '<=', $request->to_date);
    }
    
    // فلتر المشروع
    if ($request->filled('project_id') && in_array((int) $request->project_id, $userProjectIds, true)) {
        $query->where(function($q) use ($request) {
            $q->where('from_project_id', $request->project_id)
              ->orWhere('to_project_id', $request->project_id);
        });
    }
    
    // جلب الحركات مع الترتيب
    $movements = $query->orderBy('movement_date', 'desc')
                      ->orderBy('id', 'desc')
                      ->get();
    
    $projects = Project::whereIn('id', $userProjectIds)
        ->where('is_active', true)
        ->orderBy('name')
        ->get();
    
    return view('scaffolds.movements', compact('scaffold', 'movements', 'projects'));
}


    
    // ==========================================
    // جلب الرصيد (AJAX)
    // ==========================================
    public function getBalance($scaffoldId, $projectId)
    {
        if (!Auth::user()->canAccessProject($projectId)) {
            return response()->json(['success' => false, 'message' => 'غير مصرح لك'], 403);
        }

        $scaffold = Scaffold::findOrFail($scaffoldId);
        $balance = $scaffold->getBalanceInProject($projectId);
        
        return response()->json([
            'success' => true,
            'balance' => $balance
        ]);
    }
    
    // ==========================================
// إدارة التركيبات (BOM)
// ==========================================

/**
 * جلب تركيبة صنف معين (AJAX)
 */
public function getAssemblyBom($scaffold)
{
    $scaffold = Scaffold::with('components.component')->findOrFail($scaffold);
    
    return response()->json([
        'success' => true,
        'scaffold' => $scaffold,
        'components' => $scaffold->components,
        'is_assembly' => $scaffold->components()->count() > 0
    ]);
}

/**
 * إضافة مكون إلى تركيبة صنف
 */
public function addComponentToAssembly(Request $request)
{
    $request->validate([
        'parent_scaffold_id' => 'required|exists:scaffolds,id',
        'component_scaffold_id' => 'required|exists:scaffolds,id|different:parent_scaffold_id',
        'quantity' => 'required|integer|min:1'
    ]);
    
    // منع إضافة نفس المكون مرتين
    $exists = AssemblyBom::where('parent_scaffold_id', $request->parent_scaffold_id)
        ->where('component_scaffold_id', $request->component_scaffold_id)
        ->exists();
    
    if ($exists) {
        return redirect()->back()->with('error', 'هذا المكون مضاف بالفعل');
    }
    
    AssemblyBom::create([
        'parent_scaffold_id' => $request->parent_scaffold_id,
        'component_scaffold_id' => $request->component_scaffold_id,
        'quantity' => $request->quantity
    ]);
    
    return redirect()->back()->with('success', 'تم إضافة المكون بنجاح');
}

/**
 * حذف مكون من تركيبة صنف
 */
public function removeComponentFromAssembly($id)
{
    $component = AssemblyBom::findOrFail($id);
    $component->delete();
    
    return redirect()->back()->with('success', 'تم حذف المكون بنجاح');
}

public function reportWithAssemblies()
{
    // جلب جميع الأصناف المركبة (التي لها مكونات)
    $assemblies = Scaffold::whereHas('components')->with(['components.component'])->get();
    
    // جلب مشاريع المستخدم
    $projectIds = Auth::user()->accessibleProjectIds();
    $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
    
    $reportData = [];
    $assembliesReport = [];
    
    foreach ($projects as $project) {
        // جلب أرصدة هذا المشروع
        $balances = ScaffoldBalance::where('project_id', $project->id)
            ->where('quantity', '>', 0)
            ->with('scaffold')
            ->get();
        
        if ($balances->isEmpty()) {
            continue;
        }
        
        // تجميع الأصناف
        $items = [];
        foreach ($balances as $balance) {
            $scaffoldId = (int)$balance->scaffold_id;
            $items[$scaffoldId] = [
                'scaffold' => $balance->scaffold,
                'scaffold_id' => $scaffoldId,
                'quantity' => (int)$balance->quantity,
                'remaining' => (int)$balance->quantity,
                'used_quantity' => 0
            ];
        }
        
        // حساب الأصناف المركبة
        $projectAssemblies = [];
        foreach ($assemblies as $assembly) {
            $maxPossible = PHP_INT_MAX;
            $componentDetails = [];
            $missingComponents = [];
            
            foreach ($assembly->components as $component) {
                // ✅ استخدم component_scaffold_id (وليس component_id)
                $compId = (int)$component->component_scaffold_id;
                $requiredQty = (int)$component->quantity;
                
                // البحث عن رصيد المكون
                $availableQty = isset($items[$compId]) ? $items[$compId]['quantity'] : 0;
                $possibleFromThis = floor($availableQty / $requiredQty);
                $maxPossible = min($maxPossible, $possibleFromThis);
                
                // اسم المكون من العلاقة component()
                $componentName = $component->component ? $component->component->name : 'غير معروف';
                
                $componentDetails[] = [
                    'id' => $compId,
                    'name' => $componentName,
                    'required' => $requiredQty,
                    'available' => $availableQty,
                    'possible' => $possibleFromThis
                ];
                
                if ($availableQty == 0) {
                    $missingComponents[] = $componentName;
                }
            }
            
            if ($maxPossible == PHP_INT_MAX) {
                $maxPossible = 0;
            }
            
            $projectAssemblies[$assembly->id] = [
                'assembly' => $assembly,
                'possible_count' => $maxPossible,
                'components' => $componentDetails,
                'missing_components' => $missingComponents
            ];
            
            // تحديث الرصيد المتبقي
            if ($maxPossible > 0) {
                foreach ($assembly->components as $component) {
                    $compId = (int)$component->component_scaffold_id;
                    $usedQty = $maxPossible * (int)$component->quantity;
                    if (isset($items[$compId])) {
                        $items[$compId]['remaining'] = $items[$compId]['quantity'] - $usedQty;
                        $items[$compId]['used_quantity'] = $usedQty;
                    }
                }
            }
        }
        
        // حساب الإجمالي المتبقي
        $totalRemaining = 0;
        foreach ($items as $item) {
            $totalRemaining += $item['remaining'];
        }
        
        $reportData[$project->id] = [
            'project' => $project,
            'total' => $totalRemaining,
            'items' => $items
        ];
        
        $assembliesReport[$project->id] = $projectAssemblies;
    }
    
    return view('scaffolds.report-assemblies', compact('reportData', 'assembliesReport'));
}

public function debugReport()
{
    // جلب سقالة تونسية
    $assembly = Scaffold::find(20);
    $components = $assembly->components;
    
    // جلب مشروع عمارات قنفودة (ID = 1)
    $projectId = 1;
    
    echo "=== تشخيص سقالة تونسية ===\n";
    echo "الصنف المركب: " . $assembly->name . " (ID: " . $assembly->id . ")\n\n";
    
    foreach ($components as $comp) {
        $compId = $comp->component_id;
        $required = $comp->quantity;
        
        // جلب الرصيد مباشرة
        $balance = ScaffoldBalance::where('scaffold_id', $compId)
            ->where('project_id', $projectId)
            ->first();
        
        $available = $balance ? $balance->quantity : 0;
        $possible = floor($available / $required);
        
        echo "المكون: " . $comp->component->name . "\n";
        echo "  - ID: " . $compId . "\n";
        echo "  - المطلوب: " . $required . "\n";
        echo "  - المتوفر: " . $available . "\n";
        echo "  - يمكن عمل: " . $possible . "\n\n";
    }
    
    // حساب الحد الأدنى
    $minPossible = PHP_INT_MAX;
    foreach ($components as $comp) {
        $balance = ScaffoldBalance::where('scaffold_id', $comp->component_id)
            ->where('project_id', $projectId)
            ->first();
        $available = $balance ? $balance->quantity : 0;
        $possible = floor($available / $comp->quantity);
        $minPossible = min($minPossible, $possible);
    }
    
    echo "=== النتيجة ===\n";
    echo "✅ عدد سقالات تونسية الممكنة: " . $minPossible . "\n";
    
    return response()->json([
        'possible_count' => $minPossible,
        'message' => 'يرجى التحقق من القيمة'
    ]);
}
// ==========================================
// صفحة إدارة التركيبات (بالمودال)
// ==========================================

/**
 * عرض صفحة التركيبات الرئيسية (كل شيء في صفحة واحدة مع مودال)
 */
public function assembliesIndex()
{
    // جلب جميع الأصناف المركبة
    $assemblies = Scaffold::whereHas('components')->with('components.component')->get();
    
    // جلب جميع الأصناف العادية لاستخدامها في المودال
    $allScaffolds = Scaffold::all();
    
    return view('scaffolds.assemblies.index', compact('assemblies', 'allScaffolds'));
}

/**
 * تخزين تركيبة جديدة (عن طريق AJAX)
 */
public function assembliesStore(Request $request)
{
    try {
        $request->validate([
            'assembly_name' => 'required|string|max:255',
            'assembly_category' => 'required|in:scaffold,other',
            'assembly_description' => 'nullable|string',
            'components' => 'required|array|min:1',
            'components.*.id' => 'required|exists:scaffolds,id',
            'components.*.quantity' => 'required|integer|min:1'
        ]);
        
        $assembly = null;
        
        DB::transaction(function () use ($request, &$assembly) {
            // إنشاء الصنف المركب الجديد
            $assembly = Scaffold::create([
                'category' => $request->assembly_category,
                'name' => $request->assembly_name,
                'description' => $request->assembly_description,
            ]);
            
            // إضافة المكونات
            foreach ($request->components as $component) {
                if ($component['id'] == $assembly->id) continue;
                
                AssemblyBom::create([
                    'parent_scaffold_id' => $assembly->id,
                    'component_scaffold_id' => $component['id'],
                    'quantity' => $component['quantity']
                ]);
            }
        });
        
        // تحميل العلاقات
        $assembly->load('components.component');
        
        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء التركيبة بنجاح',
            'assembly' => $assembly
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

/**
 * تحديث تركيبة (عن طريق AJAX)
 */
public function assembliesUpdate(Request $request, $id)
{
    try {
        $assembly = Scaffold::findOrFail($id);
        
        $request->validate([
            'assembly_name' => 'required|string|max:255',
            'assembly_category' => 'required|in:scaffold,other',
            'assembly_description' => 'nullable|string',
            'components' => 'required|array|min:1',
            'components.*.id' => 'required|exists:scaffolds,id',
            'components.*.quantity' => 'required|integer|min:1'
        ]);
        
        DB::transaction(function () use ($request, $assembly) {
            // تحديث بيانات الصنف المركب
            $assembly->update([
                'name' => $request->assembly_name,
                'category' => $request->assembly_category,
                'description' => $request->assembly_description,
            ]);
            
            // حذف المكونات القديمة
            AssemblyBom::where('parent_scaffold_id', $assembly->id)->delete();
            
            // إضافة المكونات الجديدة
            foreach ($request->components as $component) {
                if ($component['id'] == $assembly->id) continue;
                
                AssemblyBom::create([
                    'parent_scaffold_id' => $assembly->id,
                    'component_scaffold_id' => $component['id'],
                    'quantity' => $component['quantity']
                ]);
            }
        });
        
        // تحميل العلاقات
        $assembly->load('components.component');
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التركيبة بنجاح',
            'assembly' => $assembly
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

/**
 * حذف تركيبة (عن طريق AJAX)
 */
public function assembliesDestroy($id)
{
    try {
        $assembly = Scaffold::findOrFail($id);
        
        DB::transaction(function () use ($assembly) {
            // حذف علاقات التركيبة
            AssemblyBom::where('parent_scaffold_id', $assembly->id)->delete();
            // حذف الصنف نفسه
            $assembly->delete();
        });
        
        return response()->json([
            'success' => true,
            'message' => 'تم حذف التركيبة بنجاح'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

/**
 * جلب بيانات تركيب معين (للتعديل)
 */
public function getAssemblyJson($id)
{
    try {
        // جلب البيانات مباشرة من جدول assembly_boms
        $boms = AssemblyBom::where('parent_scaffold_id', $id)
            ->with('component')
            ->get();
        
        $components = [];
        foreach ($boms as $bom) {
            $components[] = [
                'id' => $bom->id,
                'component_id' => $bom->component_scaffold_id,  // الحقل الصحيح
                'component_name' => $bom->component->name ?? 'غير معروف',
                'quantity' => $bom->quantity
            ];
        }
        
        $assembly = Scaffold::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'assembly' => [
                'id' => $assembly->id,
                'name' => $assembly->name,
                'category' => $assembly->category,
                'description' => $assembly->description,
                'components' => $components
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

}