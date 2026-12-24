<?php
// app/Models/AssemblyBom.php
// السقالات

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssemblyBom extends Model
{
    use HasFactory;

    protected $table = 'assembly_boms';

    protected $fillable = [
        'parent_scaffold_id',
        'component_scaffold_id',
        'quantity'
    ];

    /**
     * العلاقة مع الصنف الأب (المركب)
     */
    public function parent()
    {
        return $this->belongsTo(Scaffold::class, 'parent_scaffold_id');
    }

    /**
     * العلاقة مع المكون (التابع)
     */
    public function component()
    {
        return $this->belongsTo(Scaffold::class, 'component_scaffold_id');
    }
}