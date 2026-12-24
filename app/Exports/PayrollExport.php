<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayrollExport implements FromCollection, WithHeadings, WithMapping
{
    protected $payrollData;
    protected $month;

    public function __construct($payrollData, $month)
    {
        $this->payrollData = $payrollData;
        $this->month = $month;
    }

    public function collection(): Collection
    {
        return collect($this->payrollData);
    }

    public function headings(): array
    {
        return [
            'الموظف',
            'أيام العمل',
            'أيام الغياب',
            'المرتب الأساسي',
            'الخصومات',
            'المكافآت',
            'المرتب النهائي',
        ];
    }

    public function map($data): array
    {
        return [
            $data['employee_name'],
            $data['working_days'],
            $data['absence_days'],
            number_format($data['base_salary'], 2),
            number_format($data['total_penalties'], 2),
            number_format($data['total_bonuses'], 2),
            number_format($data['net_salary'], 2),
        ];
    }
}