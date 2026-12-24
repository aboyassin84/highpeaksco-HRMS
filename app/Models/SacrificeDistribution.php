<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SacrificeDistribution extends Model
{
    use HasFactory;

    // اسم الجدول (اختياري لأن Laravel بياخده تلقائياً من اسم المودل)
    protected $table = 'sacrifice_distributions';

    // الحقول المسموح بتعبئتها (Mass Assignment)
    protected $fillable = [
        'employee_id',
        'serial_number',
        'printed_by'
    ];

    // الحقول المخفية عند التحويل لـ JSON
    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    // تحويل أنواع البيانات
    protected $casts = [
        'employee_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * العلاقة مع جدول الموظفين
     * توزيع الأضاحي يخص موظف واحد
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * العلاقة مع المستخدم الذي قام بالطباعة
     */
    public function printedBy()
    {
        return $this->belongsTo(User::class, 'printed_by', 'name');
    }

    /**
     * سكوب لجلب التوزيعات حسب الموظف
     */
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * سكوب للبحث برقم السيريال
     */
    public function scopeBySerial($query, $serial)
    {
        return $query->where('serial_number', $serial);
    }

    /**
     * التحقق من وجود رقم سيريال
     */
    public static function isSerialUsed($serial)
    {
        return self::where('serial_number', $serial)->exists();
    }
}