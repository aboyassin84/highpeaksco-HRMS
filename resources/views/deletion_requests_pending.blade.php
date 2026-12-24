@extends('layouts.app')

@section('title', 'طلبات الحذف قيد المراجعة')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        طلبات الحذف قيد المراجعة
                        <span class="badge bg-dark ms-2">{{ $statistics['total'] }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <!-- إحصائيات سريعة -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">إجمالي الطلبات</h6>
                                    <h3>{{ $statistics['total'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">خصومات</h6>
                                    <h3>{{ $statistics['penalties'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">مكافآت</h6>
                                    <h3>{{ $statistics['bonuses'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($pendingRequests->isEmpty())
                        <div class="alert alert-info text-center">
                            <i class="fas fa-check-circle fa-2x mb-3"></i>
                            <h5>لا توجد طلبات حذف معلقة حالياً</h5>
                        </div>
                    @else
                        @php
                            // تجميع الطلبات حسب المشروع
                            $groupedByProject = $pendingRequests->groupBy(function($request) {
                                return $request->requestable->employee->project->name ?? 'مشروع غير معروف';
                            });
                        @endphp

                        <!-- تبويبات المشاريع -->
                        <ul class="nav nav-tabs mb-4" id="projectTabs" role="tablist">
                            @foreach($groupedByProject as $projectName => $projectRequests)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                            id="tab-{{ Str::slug($projectName) }}" 
                                            data-bs-toggle="tab" 
                                            data-bs-target="#content-{{ Str::slug($projectName) }}" 
                                            type="button" 
                                            role="tab">
                                        {{ $projectName }}
                                        <span class="badge bg-secondary ms-2">{{ $projectRequests->count() }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <!-- محتوى التبويبات -->
                        <div class="tab-content" id="projectTabsContent">
                            @foreach($groupedByProject as $projectName => $projectRequests)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                                     id="content-{{ Str::slug($projectName) }}" 
                                     role="tabpanel">
                                    
                                    <!-- ✅ زر الطباعة لكل مشروع -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <span class="badge bg-primary fs-6">
                                                <i class="fas fa-building me-1"></i>
                                                {{ $projectName }}
                                            </span>
                                            <span class="badge bg-info fs-6 ms-2">
                                                <i class="fas fa-list me-1"></i>
                                                {{ $projectRequests->count() }} طلب
                                            </span>
                                        </div>
                                        <button type="button" 
                                                class="btn btn-danger print-project-btn"
                                                data-project="{{ $projectName }}"
                                                data-project-slug="{{ Str::slug($projectName) }}">
                                            <i class="fas fa-print me-2"></i>
                                            🖨️ طباعة هذا المشروع
                                        </button>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover DataTable">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">نوع السجل</th>
                                                    <th class="text-center">الخصم</th>
                                                    <th class="text-center">الموظف</th>
                                                    <th class="text-center">المبلغ</th>
                                                    <th class="text-center">سبب الحذف</th>
                                                    <th class="text-center">طالب الحذف</th>
                                                    <th class="text-center">تاريخ الطلب</th>
                                                    <th class="text-center">الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($projectRequests as $request)
                                                @php
                                                    $typeDetails = '';
                                                    $typeColor = 'secondary';
                                                    $appliedDate = '';
                                                    
                                                    if ($request->requestable instanceof \App\Models\EmployeePenalty) {
                                                        $penalty = $request->requestable;
                                                        $appliedDate = $penalty->applied_date ? \Carbon\Carbon::parse($penalty->applied_date)->format('Y-m-d') : '-';
                                                        
                                                        if ($penalty->penalty) {
                                                            $typeDetails = $penalty->penalty->name;
                                                        } elseif (Str::contains($penalty->notes ?? '', 'غياب بخصم')) {
                                                            $typeDetails = 'غياب';
                                                        } elseif (Str::contains($penalty->notes ?? '', 'انصراف مبكر')) {
                                                            $typeDetails = 'انصراف مبكر';
                                                        } else {
                                                            $typeDetails = 'خصم عام';
                                                        }
                                                        $typeColor = 'danger';
                                                    } elseif ($request->requestable instanceof \App\Models\EmployeeBonus) {
                                                        $bonus = $request->requestable;
                                                        $appliedDate = $bonus->applied_date ? \Carbon\Carbon::parse($bonus->applied_date)->format('Y-m-d') : '-';
                                                        
                                                        if ($bonus->bonus_type === 'overtime') {
                                                            $typeDetails = 'عمل إضافي';
                                                        } elseif ($bonus->bonus_type === 'holiday') {
                                                            $typeDetails = 'عمل في إجازة';
                                                        } elseif ($bonus->bonus_type === 'manual') {
                                                            $typeDetails = 'مكافأة خاصة';
                                                        } else {
                                                            $typeDetails = 'مكافأة عامة';
                                                        }
                                                        $typeColor = 'success';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        @if($request->requestable instanceof \App\Models\EmployeePenalty)
                                                            <span class="badge bg-danger">خصم</span>
                                                        @else
                                                            <span class="badge bg-success">مكافأة</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $typeColor }} bg-opacity-25 text-dark">
                                                            {{ $typeDetails }}
                                                        </span><br>
                                                        <span class="text-muted">
                                                            <i class="fas fa-calendar-alt me-1"></i>
                                                            {{ $appliedDate }}
                                                        </span>
                                                    </td>
                                                    
                                                    <td>
                                                        <strong>{{ $request->requestable->employee->name ?? 'غير معروف' }}</strong>
                                                        @if($request->requestable->employee->job_number ?? false)
                                                            <br><small class="text-muted">📋 {{ $request->requestable->employee->job_number }}</small>
                                                        @endif
                                                        @if($request->requestable->employee->department ?? false)
                                                            <br><small class="text-muted">🏢 {{ $request->requestable->employee->department->name ?? '' }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ number_format($request->requestable->amount ?? 0, 2) }}</strong>
                                                        <span class="currency-badge-{{ strtolower($request->requestable->employee->currency ?? 'LYD') }} ms-1">
                                                            {{ $request->requestable->employee->currency ?? 'LYD' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $request->deletion_reason }}</td>
                                                    <td>{{ $request->requester->name ?? 'غير معروف' }}</td>
                                                    <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                                                    <td>
                                                        <button class="btn btn-success btn-sm approve-btn" 
                                                                data-id="{{ $request->id }}"
                                                                title="موافقة">
                                                            <i class="fas fa-check"></i> موافقة
                                                        </button>
                                                        <button class="btn btn-danger btn-sm reject-btn" 
                                                                data-id="{{ $request->id }}"
                                                                title="رفض">
                                                            <i class="fas fa-times"></i> رفض
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال رفض الطلب -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">رفض طلب الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectForm">
                    @csrf
                    <input type="hidden" name="request_id" id="reject_request_id">
                    <div class="mb-3">
                        <label class="form-label">سبب الرفض</label>
                        <textarea class="form-control" name="review_notes" rows="3" placeholder="اختياري..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmRejectBtn">تأكيد الرفض</button>
            </div>
        </div>
    </div>
</div>

<!-- ستايل إضافي -->
<style>
.nav-tabs .nav-link {
    color: #495057;
    font-weight: 500;
    border: 1px solid transparent;
    border-top-left-radius: 0.5rem;
    border-top-right-radius: 0.5rem;
    padding: 0.75rem 1.5rem;
}
.nav-tabs .nav-link:hover {
    border-color: #e9ecef #e9ecef #dee2e6;
    isolation: isolate;
}
.nav-tabs .nav-link.active {
    color: #ffc107;
    font-weight: bold;
    border-bottom: 3px solid #ffc107;
    background-color: transparent;
}
.nav-tabs .nav-link .badge {
    font-size: 0.75rem;
    padding: 0.35rem 0.65rem;
}
.currency-badge-lyd {
    background-color: #28a745;
    color: white;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
}
.currency-badge-usd {
    background-color: #007bff;
    color: white;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
}
.table td {
    vertical-align: middle;
}
.badge.bg-opacity-25 {
    padding: 5px 10px;
    font-weight: normal;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // موافقة على الطلب
    $('.approve-btn').click(function() {
        const requestId = $(this).data('id');
        if (confirm('هل أنت متأكد من الموافقة على هذا الطلب؟ سيتم حذف السجل نهائياً.')) {
            $.ajax({
                url: '{{ url('/deletion-requests') }}/' + requestId + '/approve',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    review_notes: 'تمت الموافقة'
                },
                success: function(response) {
                    if (response.success) {
                        alert('✅ ' + response.message);
                        location.reload();
                    } else {
                        alert('❌ ' + response.error);
                    }
                },
                error: function(xhr) {
                    alert('❌ حدث خطأ: ' + (xhr.responseJSON?.error || 'غير معروف'));
                }
            });
        }
    });

    // رفض الطلب
    $('.reject-btn').click(function() {
        const requestId = $(this).data('id');
        $('#reject_request_id').val(requestId);
        $('#rejectModal').modal('show');
    });

    $('#confirmRejectBtn').click(function() {
        const requestId = $('#reject_request_id').val();
        const reviewNotes = $('#rejectModal textarea[name="review_notes"]').val();
        
        $.ajax({
            url: '{{ url('/deletion-requests') }}/' + requestId + '/reject',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                review_notes: reviewNotes || 'تم الرفض'
            },
            success: function(response) {
                if (response.success) {
                    $('#rejectModal').modal('hide');
                    alert('✅ ' + response.message);
                    location.reload();
                } else {
                    alert('❌ ' + response.error);
                }
            },
            error: function(xhr) {
                alert('❌ حدث خطأ: ' + (xhr.responseJSON?.error || 'غير معروف'));
            }
        });
    });

        // ================================================================
    // ✅ زر الطباعة الاحترافي - طلب رسمي مضغوط
    // ================================================================
    $('.print-project-btn').on('click', function () {
        let projectSlug = $(this).data('project-slug');
        let projectName = $(this).data('project');
        let $tabPane = $('#content-' + projectSlug);
        
        if ($tabPane.length === 0) {
            alert('لا يوجد بيانات لهذا المشروع.');
            return;
        }

        // ✅ جمع البيانات وتجميعها حسب الموظف
        let employeesData = {};
        let rowsCount = 0;
        
        $tabPane.find('table tbody tr').each(function() {
            let $row = $(this);
            
            let typeBadge = $row.find('td:eq(1)').text().trim();
            let typeDetail = $row.find('td:eq(2) .badge').first().text().trim();
            let appliedDate = $row.find('td:eq(2) .text-muted').text().trim().replace('📅', '').trim();
            
            let employeeCell = $row.find('td:eq(3)');
            let employeeName = employeeCell.find('strong').first().text().trim();
            let jobNumber = '';
            let department = '';
            
            employeeCell.find('small').each(function() {
                let text = $(this).text().trim();
                if (text.startsWith('📋')) jobNumber = text.replace('📋', '').trim();
                if (text.startsWith('🏢')) department = text.replace('🏢', '').trim();
            });
            
            let amount = $row.find('td:eq(4) strong').text().trim();
            let currency = $row.find('td:eq(4) span').text().trim();
            let reason = $row.find('td:eq(5)').text().trim();
            let requester = $row.find('td:eq(6)').text().trim();
            let requestDate = $row.find('td:eq(7)').text().trim();
            
            let empKey = employeeName + '|' + jobNumber;
            
            if (!employeesData[empKey]) {
                employeesData[empKey] = {
                    name: employeeName,
                    jobNumber: jobNumber,
                    department: department,
                    currency: currency,
                    penalties: [],
                    bonuses: [],
                    totalPenalties: 0,
                    totalBonuses: 0
                };
            }
            
            let amountNum = parseFloat(amount.replace(/,/g, '')) || 0;
            
            let record = {
                typeDetail: typeDetail,
                appliedDate: appliedDate,
                amount: amountNum,
                amountFormatted: amount,
                reason: reason,
                requester: requester,
                requestDate: requestDate
            };
            
            if (typeBadge.includes('خصم')) {
                employeesData[empKey].penalties.push(record);
                employeesData[empKey].totalPenalties += amountNum;
            } else {
                employeesData[empKey].bonuses.push(record);
                employeesData[empKey].totalBonuses += amountNum;
            }
            
            rowsCount++;
        });

        if (rowsCount === 0) {
            alert('لا يوجد بيانات للطباعة.');
            return;
        }

        let employeesList = Object.values(employeesData);
        
        let logoUrl = "{{ asset('/img/logoo.jpg') }}";
        let companyName = "{{ config('app.company_name') }}";
        
        // ✅ التواريخ والأرقام بالإنجليزية
        let now = new Date();
        let printDate = now.toLocaleDateString('en-GB'); // DD/MM/YYYY
        let printTime = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }); // HH:MM
        let requestNumber = 'DEL-' + Date.now().toString().slice(-8);

        // حساب الإجماليات العامة (بالإنجليزية)
        let totalPenaltiesAmount = employeesList.reduce((sum, e) => sum + e.totalPenalties, 0);
        let totalBonusesAmount = employeesList.reduce((sum, e) => sum + e.totalBonuses, 0);
        let totalPenaltiesCount = employeesList.reduce((sum, e) => sum + e.penalties.length, 0);
        let totalBonusesCount = employeesList.reduce((sum, e) => sum + e.bonuses.length, 0);
        let totalAmount = totalPenaltiesAmount + totalBonusesAmount;

        // ✅ دالة تنسيق الأرقام بالإنجليزية
        function formatNum(num) {
            return Number(num).toLocaleString('en-US', { 
                minimumFractionDigits: 2, 
                maximumFractionDigits: 2 
            });
        }

        // ✅ بناء صف واحد مضغوط لكل موظف
        let employeesRows = employeesList.map(function(emp, index) {
            // دمج كل الخصومات في سطر واحد
            let penaltiesText = emp.penalties.length > 0 
                ? emp.penalties.map(p => `<span style="display:inline-block; background:#fff5f5; color:#c0392b; padding:2px 6px; border-radius:4px; margin:2px; font-size:9px; border:1px solid #f5b7b1; direction:ltr; unicode-bidi:embed;">
                    ${p.typeDetail} <strong>${formatNum(p.amount)}</strong>
                  </span>`).join('')
                : '<span style="color:#999;">—</span>';

            // دمج كل المكافآت في سطر واحد
            let bonusesText = emp.bonuses.length > 0 
                ? emp.bonuses.map(b => `<span style="display:inline-block; background:#f0f9f4; color:#1e7e34; padding:2px 6px; border-radius:4px; margin:2px; font-size:9px; border:1px solid #a9dfbf; direction:ltr; unicode-bidi:embed;">
                    ${b.typeDetail} <strong>${formatNum(b.amount)}</strong>
                  </span>`).join('')
                : '<span style="color:#999;">—</span>';

            // أسباب الحذف
            let reasonsText = [...emp.penalties, ...emp.bonuses]
                .map(r => r.reason)
                .filter((v, i, a) => a.indexOf(v) === i)
                .join(' | ');

            let net = emp.totalBonuses - emp.totalPenalties;
            let netColor = net >= 0 ? '#1e7e34' : '#c0392b';

            return `
                <tr style="background:${index % 2 === 0 ? '#ffffff' : '#f8f9fa'};">
                    <td style="text-align:center; font-weight:700; border:1px solid #dee2e6; padding:4px; direction:ltr;">${index + 1}</td>
                    <td style="text-align:right; border:1px solid #dee2e6; padding:4px;">
                        <strong style="color:#0d2840; font-size:11px;">${emp.name}</strong>
                        ${emp.jobNumber ? `<br><small style="color:#666; font-size:8px; direction:ltr; display:inline-block;">${emp.jobNumber}</small>` : ''}
                        ${emp.department ? `<br><small style="color:#666; font-size:8px;">${emp.department}</small>` : ''}
                    </td>
                    <td style="text-align:center; border:1px solid #dee2e6; padding:4px; font-size:9px;">
                        ${penaltiesText}
                    </td>
                    <td style="text-align:center; border:1px solid #dee2e6; padding:4px; font-weight:700; color:#c0392b; font-size:10px; direction:ltr;">
                        ${emp.totalPenalties > 0 ? formatNum(emp.totalPenalties) + ' ' + emp.currency : '—'}
                    </td>
                    <td style="text-align:center; border:1px solid #dee2e6; padding:4px; font-size:9px;">
                        ${bonusesText}
                    </td>
                    <td style="text-align:center; border:1px solid #dee2e6; padding:4px; font-weight:700; color:#1e7e34; font-size:10px; direction:ltr;">
                        ${emp.totalBonuses > 0 ? formatNum(emp.totalBonuses) + ' ' + emp.currency : '—'}
                    </td>
                    <td style="text-align:center; border:1px solid #dee2e6; padding:4px; font-weight:800; color:${netColor}; font-size:10px; direction:ltr;">
                        ${formatNum(Math.abs(net))} ${emp.currency}
                    </td>
                    <td style="text-align:right; border:1px solid #dee2e6; padding:4px; font-size:9px; color:#333; max-width:200px;">
                        ${reasonsText || '—'}
                    </td>
                </tr>
            `;
        }).join('');

        // فتح نافذة الطباعة
        let printWindow = window.open('', '_blank');
        if (!printWindow) {
            alert('يرجى السماح بالنوافذ المنبثقة لطباعة التقرير.');
            return;
        }

        printWindow.document.write(`
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <meta charset="UTF-8">
                <title>طلب حذف خصومات - ${projectName}</title>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    body { 
                        font-family: 'Segoe UI', Tahoma, sans-serif; 
                        direction: rtl; 
                        background: white; 
                        padding: 12px 18px; 
                        font-size: 11px;
                        color: #333;
                        line-height: 1.4;
                    }
                    
                    /* ===== رأس التقرير الرسمي ===== */
                    .official-header {
                        text-align: center;
                        border: 3px double #8b0000;
                        padding: 10px 15px;
                        margin-bottom: 12px;
                        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
                        position: relative;
                    }
                    .official-header::before {
                        content: "";
                        position: absolute;
                        top: 0; right: 0; left: 0;
                        height: 4px;
                        background: linear-gradient(90deg, #8b0000 0%, #c9a84c 50%, #8b0000 100%);
                    }
                    .official-header .logo-img { 
                        width: 55px; 
                        display: block; 
                        margin: 0 auto 5px; 
                    }
                    .official-header .company-name { 
                        font-size: 17px; 
                        font-weight: 900; 
                        color: #8b0000; 
                        margin: 2px 0; 
                        letter-spacing: 1px;
                    }
                    .official-header .report-title { 
                        font-size: 15px; 
                        font-weight: 800; 
                        color: #0d2840; 
                        margin: 3px 0;
                        text-decoration: underline;
                    }
                    .official-header .report-sub { 
                        font-size: 11px; 
                        color: #666; 
                        margin: 2px 0; 
                    }
                    .official-header .request-number {
                        position: absolute;
                        top: 10px;
                        left: 15px;
                        font-size: 10px;
                        color: #8b0000;
                        font-weight: 700;
                        background: #fff5f5;
                        padding: 3px 10px;
                        border: 1px solid #8b0000;
                        border-radius: 4px;
                        direction: ltr;
                    }
                    .official-header .print-date {
                        position: absolute;
                        bottom: 10px;
                        left: 15px;
                        font-size: 9px;
                        color: #666;
                        direction: ltr;
                    }

                    /* ===== نموذج الطلب الرسمي ===== */
                    .official-request-box {
                        background: linear-gradient(135deg, #fef9e7 0%, #fcf3cf 100%);
                        border: 3px solid #c9a84c;
                        border-radius: 8px;
                        padding: 12px 18px;
                        margin-bottom: 15px;
                        position: relative;
                    }
                    .official-request-box::before {
                        content: "📋";
                        position: absolute;
                        top: -12px;
                        right: 20px;
                        background: #c9a84c;
                        color: white;
                        padding: 3px 10px;
                        border-radius: 12px;
                        font-size: 11px;
                        font-weight: 700;
                    }
                    .official-request-box .box-title {
                        color: #8b0000;
                        font-size: 13px;
                        font-weight: 900;
                        margin-bottom: 8px;
                        padding-bottom: 5px;
                        border-bottom: 2px dashed #c9a84c;
                    }
                    .official-request-box .request-body {
                        font-size: 11.5px;
                        line-height: 1.8;
                        color: #333;
                        text-align: justify;
                    }
                    .official-request-box .request-body strong {
                        color: #8b0000;
                        font-weight: 800;
                        padding: 0 3px;
                    }
                    .official-request-box .request-body .highlight {
                        background: #fff;
                        padding: 1px 6px;
                        border-radius: 3px;
                        border: 1px solid #c9a84c;
                        color: #8b0000;
                        font-weight: 800;
                        display: inline-block;
                        margin: 0 2px;
                        direction: ltr;
                    }
                    .official-request-box .greeting {
                        font-size: 12px;
                        font-weight: 700;
                        color: #0d2840;
                        margin-bottom: 6px;
                    }
                    .official-request-box .closing {
                        margin-top: 8px;
                        text-align: left;
                        font-size: 11px;
                        color: #555;
                    }

                    /* ===== الإحصائيات ===== */
                    .stats-bar {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 6px;
                        margin-bottom: 12px;
                    }
                    .stats-bar .stat-card {
                        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                        border: 2px solid #dee2e6;
                        border-radius: 6px;
                        padding: 8px;
                        text-align: center;
                        position: relative;
                        overflow: hidden;
                    }
                    .stats-bar .stat-card::before {
                        content: "";
                        position: absolute;
                        top: 0; right: 0; left: 0;
                        height: 3px;
                    }
                    .stats-bar .stat-card.total { border-color: #0d2840; }
                    .stats-bar .stat-card.total::before { background: #0d2840; }
                    .stats-bar .stat-card.total .stat-value { color: #0d2840; }
                    .stats-bar .stat-card.penalties { border-color: #8b0000; background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%); }
                    .stats-bar .stat-card.penalties::before { background: #8b0000; }
                    .stats-bar .stat-card.penalties .stat-value { color: #8b0000; }
                    .stats-bar .stat-card.bonuses { border-color: #1e7e34; background: linear-gradient(135deg, #f0f9f4 0%, #ffffff 100%); }
                    .stats-bar .stat-card.bonuses::before { background: #1e7e34; }
                    .stats-bar .stat-card.bonuses .stat-value { color: #1e7e34; }
                    .stats-bar .stat-label {
                        font-size: 9px;
                        color: #666;
                        display: block;
                        margin-bottom: 2px;
                    }
                    .stats-bar .stat-value {
                        font-size: 14px;
                        font-weight: 900;
                        direction: ltr;
                    }

                    /* ===== الجدول الرئيسي ===== */
                    .main-table {
                        width: 100%;
                        border-collapse: collapse;
                        font-size: 10px;
                        margin-bottom: 12px;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                    }
                    .main-table thead th {
                        background: linear-gradient(135deg, #0d2840 0%, #1a5276 100%);
                        color: white;
                        padding: 6px 4px;
                        text-align: center;
                        font-weight: 800;
                        font-size: 9px;
                        border: 1px solid #0d2840;
                        letter-spacing: 0.3px;
                    }
                    .main-table thead th.penalties-head {
                        background: linear-gradient(135deg, #8b0000 0%, #c0392b 100%);
                        border-color: #8b0000;
                    }
                    .main-table thead th.bonuses-head {
                        background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
                        border-color: #1e7e34;
                    }
                    .main-table tbody td {
                        border: 1px solid #dee2e6;
                        vertical-align: middle;
                        font-size: 10px;
                    }
                    .main-table tbody tr:hover {
                        background: #fff9e6 !important;
                    }

                    /* ===== سطر الإجماليات ===== */
                    .totals-row {
                        background: linear-gradient(135deg, #fef9e7 0%, #fcf3cf 100%) !important;
                        border-top: 3px double #8b0000 !important;
                    }
                    .totals-row td {
                        font-weight: 900 !important;
                        color: #8b0000 !important;
                        padding: 8px 4px !important;
                        font-size: 11px !important;
                        direction: ltr;
                    }

                    /* ===== خانات التوقيع ===== */
                    .signature-section {
                        margin-top: 15px;
                        padding: 12px 20px;
                        background: #f8f9fa;
                        border: 2px solid #c9a84c;
                        border-radius: 6px;
                    }
                    .signature-section .signature-title {
                        text-align: center;
                        color: #8b0000;
                        font-size: 12px;
                        font-weight: 800;
                        margin-bottom: 10px;
                        padding-bottom: 5px;
                        border-bottom: 1px dashed #c9a84c;
                    }
                    .signature-section .signatures {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 40px;
                        max-width: 700px;
                        margin: 0 auto;
                    }
                    .signature-section .sign-box {
                        text-align: center;
                        font-size: 10px;
                    }
                    .signature-section .sign-box .role {
                        font-weight: 800;
                        color: #0d2840;
                        margin-bottom: 5px;
                        font-size: 11px;
                    }
                    .signature-section .sign-box .sign-line {
                        border-bottom: 2px solid #333;
                        height: 35px;
                        margin: 5px 0;
                    }
                    .signature-section .sign-box .name {
                        font-size: 9px;
                        color: #666;
                    }

                    /* ===== التذييل ===== */
                    .footer {
                        text-align: center;
                        font-size: 9px;
                        color: #888;
                        border-top: 2px solid #8b0000;
                        padding-top: 8px;
                        margin-top: 12px;
                    }
                    .footer .approval-stamp {
                        color: #c9a84c;
                        font-size: 11px;
                        font-weight: 800;
                        margin-bottom: 4px;
                    }
                    .footer .print-info {
                        direction: ltr;
                        display: inline-block;
                    }

                    /* ===== إعدادات الطباعة ===== */
                    @page { 
                        margin: 0.8cm; 
                        size: A4 landscape; 
                    }
                    @media print { 
                        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                        .main-table tbody tr { page-break-inside: avoid; }
                    }
                </style>
            </head>
            <body>
                <!-- ===== رأس التقرير ===== -->
                <div class="official-header">
                    <div class="request-number">📄 Request No: ${requestNumber}</div>
                    <div class="print-date">🕐 ${printDate} - ${printTime}</div>
                    <img src="${logoUrl}" class="logo-img" onerror="this.style.display='none'">
                    <div class="company-name">${companyName}</div>
                    <div class="report-title">طلب رسمي لحذف خصومات ومكافآت الموظفين</div>
                    <div class="report-sub">${projectName}</div>
                </div>

                <!-- ===== نموذج الطلب الرسمي ===== -->
                <div class="official-request-box">
                    <div class="box-title">📋 نموذج طلب رسمي</div>
                    <div class="greeting">السيد  / <strong>المدير التنفيذي</strong> المحترم،</div>
                    <div class="request-body">
                        تحية طيبة وبعد،
                        <br>
                        بناءً على مراجعة سجلات <strong>الخصومات والمكافآت</strong> الخاصة بموظفي
                        <span class="highlight">${projectName}</span>،
                        نتقدم لسيادتكم بطلب <strong>الموافقة على حذف</strong> عدد
                        <span class="highlight">${rowsCount}</span> من السجلات
                        الخاصة بـ <span class="highlight">${employeesList.length}</span> موظف،
                        والموضحة تفصيلاً في الجدول المرفق أدناه.
                        <br>
                        يُرجى التكرم بالاطلاع والموافقة، واتخاذ الإجراءات اللازمة نحو
                        <strong>حذف السجلات المذكورة</strong> من قاعدة بيانات الرواتب.
                        <br>
                        <strong style="color:#8b0000;">
                            ⚠️ إجمالي المبالغ المطلوب حذفها: 
                            <span style="direction:ltr; unicode-bidi:embed; display:inline-block;">
                                ${formatNum(totalAmount)}
                            </span>
                            (خصومات: <span style="direction:ltr; unicode-bidi:embed; display:inline-block;">${formatNum(totalPenaltiesAmount)}</span> + 
                            مكافآت: <span style="direction:ltr; unicode-bidi:embed; display:inline-block;">${formatNum(totalBonusesAmount)}</span>)
                        </strong>
                    </div>
                    <div class="closing">
                        وتفضلوا بقبول فائق الاحترام والتقدير،،،<br>
                        <strong>مقدم الطلب: إدارة الموارد البشرية</strong>
                    </div>
                </div>

                <!-- ===== الإحصائيات ===== -->
                <div class="stats-bar">
                    <div class="stat-card total">
                        <span class="stat-label">👥 عدد الموظفين</span>
                        <span class="stat-value">${employeesList.length}</span>
                    </div>
                    <div class="stat-card penalties">
                        <span class="stat-label">🔴 خصومات</span>
                        <span class="stat-value">${totalPenaltiesCount} <small>(${formatNum(totalPenaltiesAmount)})</small></span>
                    </div>
                    <div class="stat-card bonuses">
                        <span class="stat-label">🟢 مكافآت</span>
                        <span class="stat-value">${totalBonusesCount} <small>(${formatNum(totalBonusesAmount)})</small></span>
                    </div>
                    <div class="stat-card total">
                        <span class="stat-label">📋 إجمالي الطلبات</span>
                        <span class="stat-value">${rowsCount}</span>
                    </div>
                </div>

                <!-- ===== الجدول الرئيسي ===== -->
                <table class="main-table">
                    <thead>
                        <tr>
                            <th style="width:3%;">#</th>
                            <th style="width:12%;">اسم الموظف</th>
                            <th class="penalties-head" style="width:20%;">🔴 الخصومات المطلوب حذفها</th>
                            <th class="penalties-head" style="width:8%;">إجمالي الخصم</th>
                            <th class="bonuses-head" style="width:20%;">🟢 المكافآت المطلوب حذفها</th>
                            <th class="bonuses-head" style="width:8%;">إجمالي المكافأة</th>
                            <th style="width:8%;">📊 الصافي</th>
                            <th style="width:21%;">📝 سبب الحذف</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${employeesRows}
                        <!-- سطر الإجماليات -->
                        <tr class="totals-row">
                            <td colspan="3" style="text-align:center; padding:8px;">الإجمالي العام</td>
                            <td style="text-align:center;">${formatNum(totalPenaltiesAmount)}</td>
                            <td style="text-align:center;">${formatNum(totalBonusesAmount)}</td>
                            <td style="text-align:center;">—</td>
                            <td style="text-align:center;">${formatNum(Math.abs(totalBonusesAmount - totalPenaltiesAmount))}</td>
                            <td style="text-align:center;">${rowsCount} طلب</td>
                        </tr>
                    </tbody>
                </table>

                <!-- ===== التوقيعات ===== -->
                <div class="signature-section">
                    <div class="signature-title">✍️ التوقيعات والاعتماد</div>
                    <div class="signatures">
                        <div class="sign-box">
                            <div class="role">مدير إدارة الشؤون الإدارية</div>
                            <div class="sign-line"></div>
                            <div class="name">الاسم: ....................</div>
                            <div class="name">التاريخ: ....................</div>
                        </div>
                        <div class="sign-box">
                            <div class="role">المدير التنفيذي</div>
                            <div class="sign-line"></div>
                            <div class="name">الاسم: ....................</div>
                            <div class="name">التاريخ: ....................</div>
                        </div>
                    </div>
                </div>

                <!-- ===== التذييل ===== -->
                <div class="footer">
                    <div class="approval-stamp">✅ في انتظار موافقة المدير التنفيذي</div>
                    <div class="print-info">
                        Generated on ${printDate} at ${printTime} - System: ${companyName}
                    </div>
                </div>

                <script>
                    window.onload = function() { 
                        window.print(); 
                        setTimeout(function() { window.close(); }, 800); 
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    });
});
</script>
@endsection