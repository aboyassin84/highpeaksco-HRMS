<?php

namespace App\Http\Controllers\ContainerSystem;

use App\Http\Controllers\Controller;
use App\Models\ContainerSystem\Container;
use App\Models\ContainerSystem\ContainerContent;
use App\Models\ContainerSystem\ContentTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContainerTransferController extends Controller
{
    /**
     * عرض صفحة نقل المحتويات بين الحاويات
     */
    public function transferContainerForm()
    {
        $containers = Container::where('status', 'active')
            ->select('id', 'name', 'code')
            ->get();
        
        return view('container_system.contents.transfer-container', compact('containers'));
    }

    /**
 * جلب محتويات حاوية معينة (AJAX)
 */
public function getContainerContents($containerId)
{
    $contents = ContainerContent::where('container_id', $containerId)
        ->with('category')
        ->select('id', 'name', 'category_id', 'quantity', 'barcode', 'status', 'specifications', 'images')
        ->get();
    
    return response()->json($contents);
}

/**
 * نقل المحتويات المحددة
 */
public function transferSelectedItems(Request $request)
{
    $validated = $request->validate([
        'from_container_id' => 'required|exists:containers,id',
        'to_container_id' => 'required|exists:containers,id|different:from_container_id',
        'items' => 'required',
        'transfer_date' => 'required|date',
        'transfer_reason' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
    ]);

    $fromContainer = Container::findOrFail($validated['from_container_id']);
    $toContainer = Container::findOrFail($validated['to_container_id']);
    
    // ✅ معالجة الـ items (قد يكون JSON string أو array)
    if (is_string($validated['items'])) {
        $items = json_decode($validated['items'], true);
        if (!is_array($items)) {
            return redirect()->back()->with('error', 'تنسيق العناصر غير صحيح');
        }
    } elseif (is_array($validated['items'])) {
        $items = $validated['items'];
    } else {
        return redirect()->back()->with('error', 'تنسيق العناصر غير صحيح');
    }
    
    // ✅ التأكد من أن $items array وليس فارغاً
    if (empty($items) || !is_array($items)) {
        return redirect()->back()->with('error', 'لم يتم تحديد أي عناصر للنقل');
    }
    
    $transferredItems = 0;

    foreach ($items as $itemId) {
        $content = ContainerContent::findOrFail($itemId);
        
        if ($content->container_id != $validated['from_container_id']) {
            continue;
        }

        ContentTransfer::create([
            'item_id' => $content->id,
            'from_container' => $validated['from_container_id'],
            'to_container' => $validated['to_container_id'],
            'transfer_date' => $validated['transfer_date'],
            'transferred_by' => auth()->id(),
            'transfer_reason' => $validated['transfer_reason'],
            'notes' => $validated['notes'],
        ]);

        $content->update(['container_id' => $validated['to_container_id']]);
        $transferredItems++;
    }

    $this->updateContainerTotalValue($fromContainer);
    $this->updateContainerTotalValue($toContainer);

    return redirect()->route('containers.transfers.transferContainerForm')
        ->with('success', "تم نقل $transferredItems عنصر بنجاح.");
}
    /**
     * نقل محتويات الحاوية بالكامل
     */
    public function transferContainer(Request $request)
    {
        $validated = $request->validate([
            'from_container_id' => 'required|exists:containers,id',
            'to_container_id' => 'required|exists:containers,id|different:from_container_id',
            'transfer_date' => 'required|date',
            'transfer_reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $fromContainer = Container::findOrFail($validated['from_container_id']);
        $toContainer = Container::findOrFail($validated['to_container_id']);
        
        $contents = ContainerContent::where('container_id', $validated['from_container_id'])->get();
        
        if ($contents->isEmpty()) {
            return redirect()->back()->with('error', 'لا توجد محتويات لنقلها من هذه الحاوية.');
        }

        $transferredCount = 0;

        foreach ($contents as $content) {
            ContentTransfer::create([
                'item_id' => $content->id,
                'from_container' => $validated['from_container_id'],
                'to_container' => $validated['to_container_id'],
                'transfer_date' => $validated['transfer_date'],
                'transferred_by' => auth()->id(),
                'transfer_reason' => $validated['transfer_reason'] ?? 'نقل كامل محتويات الحاوية',
                'notes' => $validated['notes'] ?? 'تم نقل جميع محتويات الحاوية: ' . $fromContainer->name,
            ]);

            $content->update(['container_id' => $validated['to_container_id']]);
            $transferredCount++;
        }

        $this->updateContainerTotalValue($fromContainer);
        $this->updateContainerTotalValue($toContainer);

        activity()
            ->performedOn($fromContainer)
            ->causedBy(auth()->user())
            ->log("تم نقل جميع محتويات الحاوية '{$fromContainer->name}' إلى '{$toContainer->name}' (عدد: $transferredCount عنصر)");

        return redirect()->route('containers.transfers.transferContainerForm')
            ->with('success', "تم نقل $transferredCount عنصر بنجاح من '{$fromContainer->name}' إلى '{$toContainer->name}'.");
    }

    /**
     * دالة مساعدة: تحديث القيمة الإجمالية للحاوية
     */
   private function updateContainerTotalValue(Container $container)
{
    $totalValue = $container->contents()
        ->where('status', 'active')
        ->sum(DB::raw('quantity * value')); // ✅ استخدم value بدلاً من current_value

    $container->update([
        'total_contents_value' => $totalValue,
        'contents_updated_at' => now(),
    ]);
}
}