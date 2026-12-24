<?php

namespace App\Http\Controllers\ContainerSystem;

use App\Http\Controllers\Controller;
use App\Models\ContainerSystem\Container;
use App\Models\ContainerSystem\ContainerContent;
use App\Models\ContainerSystem\ContentCategory;
use App\Models\ContainerSystem\ContentTransfer;
use App\Models\ContainerSystem\DefaultItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class ContainerContentController extends Controller
{
    /**
     * عرض قائمة محتويات الحاوية
     */
    public function index(Container $container)
{
    $container->load(['contents' => function($query) {
        $query->with('category')
              ->orderBy('created_at', 'desc');
    }]);

    // ✅ جلب الفئات للتعديل في المودال
    $categories = ContentCategory::where('is_active', true)->get();

    return view('container_system.contents.index', compact('container', 'categories'));
}

      /**
     * عرض نموذج إضافة محتوى جديد
     */
    public function create(Container $container)
{
    $categories = ContentCategory::where('is_active', true)->get();
    $defaultItems = DefaultItem::with('category')->where('is_active', true)->get();
    
    // ✅ جلب البيانات من Session ومسحها فوراً
    $duplicateContent = null;
    $duplicateId = session('duplicate_content_id');
    
    if ($duplicateId) {
        $duplicateContent = ContainerContent::find($duplicateId);
        // ✅ مسح Session فوراً بعد القراءة
        session()->forget('duplicate_content_id');
    }
    
    return view('container_system.contents.create', compact(
        'container', 
        'categories', 
        'defaultItems',
        'duplicateContent'
    ));
}

    /**
     * حفظ معرف العنصر للنسخ في Session
     */
public function setDuplicateSession(Request $request, Container $container)
{
    $request->validate([
        'content_id' => 'required|exists:container_contents,id'
    ]);
    
    // ✅ استخدام put (تخزين عادي)
    session()->put('duplicate_content_id', $request->content_id);
    
    return redirect()->route('containers.contents.create', $container)
        ->with('info', 'اختر عنصراً لنسخ بياناته. سيتم تحميل البيانات تلقائياً.');
}
    
    /**
     * حفظ محتوى جديد
     */
    public function store(Request $request, Container $container)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:content_categories,id',
        'quantity' => 'required|integer|min:1',
        'unit' => 'nullable|string|max:50',
        'specifications' => 'nullable|string',
        'serial_number' => 'nullable|string|max:100',
        'model' => 'nullable|string|max:100',
        'brand' => 'nullable|string|max:100',
        'purchase_date' => 'nullable|date',
        'condition' => 'nullable|in:جديد,مستعمل,بحاجة_صيانة,تالف',
        'location_in_container' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
        'status' => 'nullable|in:active,inactive,under_maintenance,disposed',
        'barcode' => 'nullable|string|unique:container_contents,barcode',
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'image_notes' => 'nullable|string',
        'is_duplicate' => 'nullable|boolean',
        'original_content_id' => 'nullable|exists:container_contents,id',
    ]);

    // إزالة معرف العنصر الأصلي من session بعد الاستخدام
    session()->forget('duplicate_content_id');

    // توليد باركود إذا لم يتم إدخاله
    // ✅ توليد باركود جديد دائماً (حتى لو مرسل من الواجهة)
$validated['barcode'] = $this->generateContentBarcode($container->code);

    // إنشاء المحتوى
    $content = $container->contents()->create(array_merge($validated, [
        'added_by' => auth()->id(),
    ]));

    // حفظ الصور إذا كانت موجودة
    if ($request->hasFile('images')) {
        $this->saveImages($request, $content);
    }

    // رسالة نجاح مختلفة للنسخ
    $successMessage = 'تم إضافة المحتوى بنجاح.';
    if ($request->has('is_duplicate') && $request->is_duplicate) {
        $successMessage = 'تم إضافة المحتوى بنجاح (تم النسخ من عنصر سابق).';
    }

    return redirect()->route('containers.contents.index', $container)
        ->with('success', $successMessage);
}

  
    /**
     * دالة مساعدة: حفظ الصور
     */
    private function saveImages(Request $request, ContainerContent $content)
    {
        $imagePaths = [];
        
        foreach ($request->file('images') as $image) {
            $path = $image->store('container-contents/' . $content->id, 'public');
            $imagePaths[] = $path;
        }
        
        // حفظ مسارات الصور في قاعدة البيانات
        if (!empty($imagePaths)) {
            $existingImages = $content->images ?? [];
            $allImages = array_merge($existingImages, $imagePaths);
            $content->update(['images' => $allImages]);
        }
    }

    /**
     * دالة مساعدة: توليد باركود للمحتوى
     */
    private function generateContentBarcode($containerCode)
    {
        do {
            $barcode = 'CONT-' . $containerCode . '-' . strtoupper(Str::random(6));
        } while (ContainerContent::where('barcode', $barcode)->exists());
        
        return $barcode;
    }


    /**
     * تحديث بيانات المحتوى
     */
public function update(Request $request, $container, $content)
{
    try {
        // جلب البيانات يدوياً
        $container = Container::findOrFail($container);
        $content = ContainerContent::where('id', $content)
            ->where('container_id', $container->id)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:content_categories,id',
            'quantity' => 'required|integer|min:1',
            'unit' => 'nullable|string|max:50',
            'specifications' => 'nullable|string',
            'serial_number' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'condition' => 'nullable|in:جديد,مستعمل,بحاجة_صيانة,تالف',
            'location_in_container' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:active,inactive,under_maintenance,disposed',
            'barcode' => 'nullable|string|unique:container_contents,barcode,' . $content->id,
            'purchase_price' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $content->update($validated);

        // ✅ معالجة الصورة
        $images = $content->images ?? [];
        
        // حذف الصورة إذا طلب ذلك
        if ($request->has('remove_image') && $request->remove_image == 1) {
            if (!empty($images)) {
                foreach ($images as $imagePath) {
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                }
            }
            $images = [];
        }
        
        // رفع صورة جديدة
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // حذف الصور القديمة
            if (!empty($images)) {
                foreach ($images as $imagePath) {
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                }
            }
            
            // رفع الصورة الجديدة
            $path = $request->file('image')->store('container-contents/' . $content->id, 'public');
            $images = [$path];
        }
        
        // ✅ تحديث الصور في قاعدة البيانات
        $content->update(['images' => $images]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات المحتوى بنجاح.',
            'data' => $content->fresh(['category']),
        ]);
        
    } catch (\Exception $e) {
        // ✅ إرجاع رسالة الخطأ الحقيقية
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500);
    }
}
/**
 * عرض صورة المحتوى
 */
public function showImage($contentId, $filename)
{
    // جلب المحتوى
    $content = ContainerContent::findOrFail($contentId);
    
    // التحقق من وجود الصورة
    $images = $content->images ?? [];
    $imagePath = null;
    
    foreach ($images as $img) {
        if (str_contains($img, $filename)) {
            $imagePath = $img;
            break;
        }
    }
    
    if (!$imagePath) {
        abort(404);
    }
    
    // جلب الملف من التخزين
    $fullPath = storage_path('app/public/' . $imagePath);
    
    if (!file_exists($fullPath)) {
        abort(404);
    }
    
    // إرجاع الصورة
    return response()->file($fullPath);
}

/**
 * جلب بيانات محتوى معين (للمودال)
 */
public function getContentData($container, $content)
{
    // ✅ جلب الحاوية والمحتوى يدوياً باستخدام findOrFail
    $container = Container::findOrFail($container);
    $content = ContainerContent::where('id', $content)
        ->where('container_id', $container->id)
        ->firstOrFail();

    $content->load('category');

    // ✅ جلب الصور
    $images = $content->images ?? [];

    return response()->json([
        'id' => $content->id,
        'name' => $content->name,
        'category_id' => $content->category_id,
        'quantity' => $content->quantity,
        'unit' => $content->unit,
        'specifications' => $content->specifications,
        'serial_number' => $content->serial_number,
        'model' => $content->model,
        'brand' => $content->brand,
        'purchase_date' => $content->purchase_date ? $content->purchase_date->format('Y-m-d') : null,
        'condition' => $content->condition,
        'location_in_container' => $content->location_in_container,
        'notes' => $content->notes,
        'status' => $content->status,
        'barcode' => $content->barcode,
        'purchase_price' => $content->purchase_price,
        'current_value' => $content->current_value,
        'category_name' => $content->category ? $content->category->name : null,
        'container_name' => $container->name,
        'created_at' => $content->created_at ? $content->created_at->format('Y-m-d H:i') : null,
        'updated_at' => $content->updated_at ? $content->updated_at->format('Y-m-d H:i') : null,
        // ✅ إضافة الصور
        'images' => $images,
    ]);
}
    /**
     * حذف المحتوى
     */
    public function destroy(Container $container, $content)
    {
        $content = ContainerContent::query()
            ->where('container_id', $container->id)
            ->findOrFail($content);

        $contentName = $content->name;
        $content->delete();

        $this->updateContainerTotalValue($container);

        if (function_exists('activity')) {
            activity()
                ->performedOn($container)
                ->causedBy(auth()->user())
                ->log('تم حذف المحتوى: ' . $contentName);
        }

        return redirect()->route('containers.contents.index', $container)
            ->with('success', 'تم حذف المحتوى «'.$contentName.'» بنجاح.');
    }

    /**
     * تغيير حالة المحتوى
     */
    public function toggleStatus(Container $container, ContainerContent $content)
    {
        // التحقق من أن المحتوى ينتمي للحاوية
        if ($content->container_id !== $container->id) {
            abort(404);
        }

        $newStatus = $content->status === 'active' ? 'inactive' : 'active';
        $content->update(['status' => $newStatus]);

        $statusText = $newStatus === 'active' ? 'تفعيل' : 'تعطيل';
        
        // تسجيل سجل النشاط
        activity()
            ->performedOn($content)
            ->causedBy(auth()->user())
            ->log("تم $statusText المحتوى: " . $content->name);

        return redirect()->back()
            ->with('success', "تم $statusText المحتوى بنجاح.");
    }

    /**
     * عرض صفحة توليد باركود للمحتوى
     */
    public function generateBarcode(Container $container, ContainerContent $content)
    {
        // التحقق من أن المحتوى ينتمي للحاوية
        if ($content->container_id !== $container->id) {
            abort(404);
        }

        $barcodeData = [
            'name' => $content->name,
            'container' => $container->name,
            'code' => $content->barcode,
            'serial' => $content->serial_number,
        ];

        // هنا يمكنك استخدام مكتبة لإنشاء الباركود
        // مثال: $barcode = DNS1D::getBarcodeHTML($content->barcode, 'C128');
        
        return view('container_system.contents.barcode', compact('container', 'content', 'barcodeData'));
    }



    /**
     * API: جلب محتويات الحاوية
     */
    public function getContents(Container $container)
    {
        $contents = $container->contents()
            ->with('category')
            ->where('status', 'active')
            ->select('id', 'name', 'quantity', 'unit', 'current_value', 'condition')
            ->get();

        return response()->json($contents);
    }

    /**
     * API: جلب العناصر الافتراضية
     */
    public function getDefaultItems()
    {
        $items = DefaultItem::with('category')
            ->where('is_active', true)
            ->select('id', 'name', 'category_id', 'default_quantity', 'unit', 'estimated_price')
            ->get();

        return response()->json($items);
    }


    /**
     * دالة مساعدة: تحديث القيمة الإجمالية للحاوية
     */
    private function updateContainerTotalValue(Container $container)
    {
        try {
            $valueColumn = \Schema::hasColumn('container_contents', 'current_value')
                ? 'current_value'
                : 'value';

            $totalValue = $container->contents()
                ->where('status', 'active')
                ->sum(\DB::raw("quantity * COALESCE({$valueColumn}, 0)"));

            $updates = [];
            if (\Schema::hasColumn('containers', 'total_contents_value')) {
                $updates['total_contents_value'] = $totalValue;
            }
            if (\Schema::hasColumn('containers', 'contents_updated_at')) {
                $updates['contents_updated_at'] = now();
            }

            if ($updates) {
                $container->forceFill($updates)->save();
            }
        } catch (\Throwable $e) {
            \Log::warning('تعذر تحديث إجمالي قيمة الحاوية: '.$e->getMessage());
        }
    }

    /**
     * تحميل تفاصيل المحتوى في شكل PDF
     */
    public function downloadPdf(Container $container, ContainerContent $content)
    {
        // التحقق من أن المحتوى ينتمي للحاوية
        if ($content->container_id !== $container->id) {
            abort(404);
        }

        $content->load('category');
        
        // هنا يمكنك استخدام مكتبة PDF مثل barryvdh/laravel-dompdf
        // $pdf = PDF::loadView('container_system.contents.pdf', compact('container', 'content'));
        // return $pdf->download('content-' . $content->id . '.pdf');
        
        // مؤقتاً: عرض صفحة بديلة
        return view('container_system.contents.pdf', compact('container', 'content'));
    }

    /**
     * استعراض تاريخ المحتوى
     */

/**
 * استعراض تاريخ المحتوى
 */
public function history(Container $container, ContainerContent $content)
{
    
    // ✅ جلب جميع عمليات النقل لهذا المحتوى
    $transfers = ContentTransfer::where('item_id', $content->id)
        ->with(['fromContainer', 'toContainer', 'transferredBy'])
        ->orderBy('created_at', 'desc')
        ->get();

    // ✅ تحويل البيانات إلى صيغة متوافقة مع الـ View
    $activities = $transfers->map(function($transfer) {
        // تحديد نوع الحركة
        $description = 'تم نقل المحتوى';
        $icon = 'fas fa-exchange-alt';
        $icon_class = 'bg-info';
        
        // تفاصيل إضافية
        $fromName = $transfer->fromContainer ? $transfer->fromContainer->name : 'غير معروف';
        $toName = $transfer->toContainer ? $transfer->toContainer->name : 'غير معروف';
        $details = "من: {$fromName} → إلى: {$toName}";
        
        if ($transfer->transfer_reason) {
            $details .= " | السبب: {$transfer->transfer_reason}";
        }
        
        return (object) [
            'id' => $transfer->id,
            'description' => $description,
            'details' => $details,
            'icon' => $icon,
            'icon_class' => $icon_class,
            'causer' => $transfer->transferredBy,
            'created_at' => $transfer->created_at,
            'properties' => [
                'from_container' => $fromName,
                'to_container' => $toName,
                'quantity' => $transfer->quantity ?? 1,
                'reason' => $transfer->transfer_reason ?? 'لا يوجد سبب',
                'notes' => $transfer->notes ?? '',
            ],
        ];
    });

    return view('container_system.contents.history', compact('container', 'content', 'activities'));
}
    /**
     * تحديث القيمة الحالية للمحتوى
     */
    public function updateValue(Request $request, Container $container, ContainerContent $content)
    {
        // التحقق من أن المحتوى ينتمي للحاوية
        if ($content->container_id !== $container->id) {
            abort(404);
        }

        $request->validate([
            'current_value' => 'required|numeric|min:0',
            'value_update_reason' => 'required|string|max:255',
        ]);

        $oldValue = $content->current_value;
        $content->update([
            'current_value' => $request->current_value,
        ]);

        // تحديث قيمة المحتويات الإجمالية للحاوية
        $this->updateContainerTotalValue($container);

        // تسجيل سجل النشاط
        activity()
            ->performedOn($content)
            ->causedBy(auth()->user())
            ->log("تم تحديث قيمة المحتوى من $oldValue إلى {$request->current_value} - السبب: {$request->value_update_reason}");

        return redirect()->back()
            ->with('success', 'تم تحديث القيمة الحالية بنجاح.');
    }

    /**
     * نقل المحتوى إلى حاوية أخرى
     */
    public function transfer(Request $request, Container $container, ContainerContent $content)
    {
        // التحقق من أن المحتوى ينتمي للحاوية
        if ($content->container_id !== $container->id) {
            abort(404);
        }

        $request->validate([
            'target_container_id' => 'required|exists:containers,id',
            'transfer_quantity' => 'required|integer|min:1|max:' . $content->quantity,
            'transfer_reason' => 'required|string|max:255',
        ]);

        $targetContainer = Container::find($request->target_container_id);

        // إذا كانت الكمية المنقولة تساوي الكمية الكاملة
        if ($request->transfer_quantity == $content->quantity) {
            // نقل المحتوى بالكامل
            $content->update([
                'container_id' => $targetContainer->id,
            ]);
        } else {
            // إنشاء سجل جديد في الحاوية الهدف
            $newContent = $content->replicate();
            $newContent->container_id = $targetContainer->id;
            $newContent->quantity = $request->transfer_quantity;
            $newContent->barcode = $this->generateContentBarcode($targetContainer->code);
            $newContent->save();

            // تحديث الكمية في الحاوية الأصلية
            $content->decrement('quantity', $request->transfer_quantity);
        }

        // تسجيل عملية النقل
        // تأكد من أن لديك نموذج ContainerTransfer
        if (class_exists(\App\Models\ContainerSystem\ContainerTransfer::class)) {
            \App\Models\ContainerSystem\ContainerTransfer::create([
                'from_container_id' => $container->id,
                'to_container_id' => $targetContainer->id,
                'content_id' => $content->id,
                'quantity' => $request->transfer_quantity,
                'transferred_by' => auth()->id(),
                'reason' => $request->transfer_reason,
            ]);
        }

        // تحديث القيم الإجمالية لكلا الحاويتين
        $this->updateContainerTotalValue($container);
        $this->updateContainerTotalValue($targetContainer);

        // تسجيل سجل النشاط
        activity()
            ->performedOn($content)
            ->causedBy(auth()->user())
            ->log("تم نقل المحتوى إلى حاوية {$targetContainer->name} - الكمية: {$request->transfer_quantity}");

        return redirect()->route('containers.contents.index', $container)
            ->with('success', 'تم نقل المحتوى بنجاح.');
    }

    /**
     * جرد المحتوى
     */
    public function inventoryCheck(Request $request, Container $container, ContainerContent $content)
    {
        // التحقق من أن المحتوى ينتمي للحاوية
        if ($content->container_id !== $container->id) {
            abort(404);
        }

        $request->validate([
            'actual_quantity' => 'required|integer|min:0',
            'inventory_notes' => 'nullable|string',
        ]);

        $oldQuantity = $content->quantity;
        $difference = $request->actual_quantity - $oldQuantity;

        $content->update([
            'quantity' => $request->actual_quantity,
            'last_inventory_date' => now(),
        ]);

        // تحديث قيمة المحتويات الإجمالية للحاوية
        $this->updateContainerTotalValue($container);

        // تسجيل عملية الجرد (إذا كان النموذج موجوداً)
        if (class_exists(\App\Models\ContainerSystem\InventoryLog::class)) {
            \App\Models\ContainerSystem\InventoryLog::create([
                'content_id' => $content->id,
                'container_id' => $container->id,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $request->actual_quantity,
                'difference' => $difference,
                'checked_by' => auth()->id(),
                'notes' => $request->inventory_notes,
            ]);
        }

        // تسجيل سجل النشاط
        activity()
            ->performedOn($content)
            ->causedBy(auth()->user())
            ->log("تم جرد المحتوى - الكمية السابقة: $oldQuantity، الكمية الجديدة: {$request->actual_quantity}");

        return redirect()->back()
            ->with('success', 'تم تسجيل عملية الجرد بنجاح.');
    }
   /**
     * البحث عن محتوى
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        $results = collect();
        
        // متغيرات الإحصائيات
        $totalItems = 0;
        $totalContainers = 0;
        $uniqueContainers = collect();
        
        if (!empty($query)) {
            $results = ContainerContent::with(['category', 'container'])
                ->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('barcode', 'LIKE', "%{$query}%");
                })
                ->get();
            
            // ✅ حساب الإحصائيات
            $totalItems = $results->count();
            
            // ✅ الحصول على الحاويات الفريدة
            $uniqueContainers = $results->map(function($item) {
                return $item->container_id;
            })->unique()->filter();
            
            $totalContainers = $uniqueContainers->count();
        }
        
        return view('container_system.contents.search', compact(
            'results', 
            'totalItems', 
            'totalContainers', 
            'uniqueContainers'
        ));
    }

    
}