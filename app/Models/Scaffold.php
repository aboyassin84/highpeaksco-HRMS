<?php
// app/Models/Scaffold.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Scaffold extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'code', 'category', 'name', 'length', 'width', 'height',
        'description', 'status', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];
    
    // توليد كود تلقائي
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($scaffold) {
            if (!$scaffold->code) {
                $prefix = ($scaffold->category == 'scaffold') ? 'SCF-' : 'OTH-';
                $year = date('Y');
                $month = date('m');
                
                $last = static::where('code', 'like', $prefix . $year . $month . '%')
                    ->orderBy('code', 'desc')
                    ->first();
                
                if ($last) {
                    $lastNumber = (int) substr($last->code, -4);
                    $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
                } else {
                    $newNumber = '0001';
                }
                
                $scaffold->code = $prefix . $year . $month . $newNumber;
            }
        });
    }
    
    // العلاقات
    public function balances()
    {
        return $this->hasMany(ScaffoldBalance::class);
    }
    
    public function movements()
    {
        return $this->hasMany(ScaffoldMovement::class);
    }
    
    // الحصول على رصيد السقالة في مشروع معين
    public function getBalanceInProject($projectId)
    {
        $balance = $this->balances()->where('project_id', $projectId)->first();
        return $balance ? $balance->quantity : 0;
    }
    
    // هل هي سقالة؟
    public function isScaffold()
    {
        return $this->category == 'scaffold';
    }
    
    // هل هي جاكة أو غيره؟
    public function isOther()
    {
        return $this->category == 'other';
    }
    
    // عرض الأبعاد كنص
    public function getDimensionsAttribute()
    {
        if ($this->isScaffold()) {
            return ($this->length ?? '0') . ' × ' . ($this->width ?? '0') . ' × ' . ($this->height ?? '0') . ' م';
        }
        return '-';
    }
    
    // ========== علاقات التركيبات (BOM) ==========
    
    /**
     * المكونات التي يتكون منها هذا الصنف (إذا كان أب/مركب)
     * مثال: سقالة مصرية تتكون من (سقالة أ + جاكة ب)
     */
    public function components()
    {
        return $this->hasMany(AssemblyBom::class, 'parent_scaffold_id');
    }
    
    /**
     * المكونات مع تحميل بيانات المكون نفسه
     */
    public function componentsWithDetails()
    {
        return $this->hasMany(AssemblyBom::class, 'parent_scaffold_id')->with('component');
    }
    
    /**
     * هل هذا الصنف مركب (له مكونات)؟
     */
    public function isAssembly()
    {
        return $this->components()->count() > 0;
    }
    
    /**
     * التركيبات التي هذا الصنف مكون فيها (تابع)
     * مثال: سقالة أ تدخل في تركيب سقالة مصرية وجاكة أمريكي
     */
    public function usedInAssemblies()
    {
        return $this->hasMany(AssemblyBom::class, 'component_scaffold_id');
    }
    
    /**
     * التركيبات التي هذا الصنف مكون فيها مع تحميل بيانات الأب
     */
    public function usedInAssembliesWithParent()
    {
        return $this->hasMany(AssemblyBom::class, 'component_scaffold_id')->with('parent');
    }
    
    /**
     * حساب عدد المجموعات الممكن تكوينها من هذا الصنف المركب
     * بناءً على أرصدة المكونات في مشروع معين
     * 
     * @param int $projectId
     * @return array ['possible' => int, 'components' => array, 'remaining' => array]
     */
    public function calculatePossibleAssemblies($projectId)
    {
        if (!$this->isAssembly()) {
            return [
                'possible' => 0,
                'components' => [],
                'remaining' => [],
                'message' => 'هذا الصنف ليس مركبا'
            ];
        }
        
        $components = $this->components()->with('component')->get();
        $maxAssemblies = PHP_INT_MAX;
        $componentDetails = [];
        
        foreach ($components as $component) {
            $compId = $component->component_id;
            $requiredQty = $component->quantity;
            
            // رصيد المكون المتوفر في المشروع
            $availableQty = $this->getComponentBalance($compId, $projectId);
            
            $possibleFromThis = floor($availableQty / $requiredQty);
            $maxAssemblies = min($maxAssemblies, $possibleFromThis);
            
            $componentDetails[] = [
                'id' => $compId,
                'name' => $component->component->name,
                'category' => $component->component->category,
                'required' => $requiredQty,
                'available' => $availableQty,
                'possible' => $possibleFromThis
            ];
        }
        
        // حساب الرصيد المتبقي بعد التكوين
        $remaining = [];
        foreach ($components as $component) {
            $compId = $component->component_id;
            $requiredQty = $component->quantity;
            $availableQty = $this->getComponentBalance($compId, $projectId);
            $usedQty = $maxAssemblies * $requiredQty;
            $remaining[$compId] = $availableQty - $usedQty;
        }
        
        return [
            'possible' => $maxAssemblies == PHP_INT_MAX ? 0 : $maxAssemblies,
            'components' => $componentDetails,
            'remaining' => $remaining
        ];
    }
    
    /**
     * الحصول على رصيد المكون في مشروع معين
     */
    private function getComponentBalance($componentId, $projectId)
    {
        $balance = ScaffoldBalance::where('scaffold_id', $componentId)
            ->where('project_id', $projectId)
            ->first();
        
        return $balance ? $balance->quantity : 0;
    }
    
    /**
     * الحصول على جميع الأصناف المركبة (التي لها مكونات)
     */
    public static function getAssemblies()
    {
        return static::has('components')->with('components.component')->get();
    }
    
    /**
     * الحصول على جميع الأصناف البسيطة (التي ليست مركبة ولا تستخدم كأب في أي تركيب)
     * أو التي تستخدم كمكونات
     */
    public static function getSimpleScaffolds($excludeAssemblyId = null)
    {
        $query = static::whereDoesntHave('components');
        
        if ($excludeAssemblyId) {
            $query->where('id', '!=', $excludeAssemblyId);
        }
        
        return $query->get();
    }
}