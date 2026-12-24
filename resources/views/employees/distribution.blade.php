@extends('layouts.app')

@section('title', 'توزيع الأضاحي')

@section('content')
<div class="container py-4">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="text-center mb-0">🐏 توزيع أضاحي العيد</h3>
        </div>
        <div class="card-body">
            
            {{-- فلتر وبحث --}}
            <form method="GET" action="{{ route('sacrifice.index') }}" class="row mb-4" id="filterForm">
                <div class="col-md-3">
                    <label>المشروع</label>
                    <select name="project_id" class="form-control" onchange="this.form.submit()">
                        <option value="">كل المشاريع</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>القسم</label>
                    <select name="department_id" class="form-control" onchange="this.form.submit()">
                        <option value="">جميع الأقسام</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>🔍 بحث بالاسم أو رقم الموظف</label>
                    <input type="text" name="search" class="form-control" placeholder="اكتب اسم أو رقم الموظف..." 
                           value="{{ request('search') }}" onkeyup="if(event.keyCode==13) this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary form-control">بحث</button>
                        <a href="{{ route('sacrifice.index') }}" class="btn btn-secondary">مسح</a>
                    </div>
                </div>
            </form>
            
            {{-- إحصائيات --}}
            {{-- إحصائيات --}}
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-info text-white text-center">
                        <div class="card-body py-2">
                            <h4 class="mb-0">{{ $employees->count() }}</h4>
                            <small>👥 إجمالي الموظفين</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white text-center">
                        <div class="card-body py-2">
                            <h4 class="mb-0">{{ $distributedCount }}</h4>
                            <small>🐏 تم الصرف (هذا المشروع)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark text-center">
                        <div class="card-body py-2">
                            <h4 class="mb-0">{{ $employees->count() - $distributedCount }}</h4>
                            <small>⏳ متبقي (هذا المشروع)</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white text-center" style="background: linear-gradient(135deg, #dc3545, #c82333);">
                        <div class="card-body py-2">
                            <h4 class="mb-0">🐑 {{ $totalAllSheep }}</h4>
                            <small>📊 إجمالي الأضاحي المنصرفة للكل</small>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- جدول --}}
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">الاسم</th>
                            <th width="15%">القسم</th>
                            <th width="20%">المشروع</th>
                            <th width="15%">رقم الموظف</th>
                            <th width="15%">رقم السيريال</th>
                            <th width="10%">الحالة</th>
                            <th width="10%">صرف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $index => $emp)
                        @php
                            $distributed = \App\Models\SacrificeDistribution::where('employee_id', $emp->id)->first();
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-end">{{ $emp->name }}</td>
                            <td>{{ $emp->department->name ?? '-' }}</td>
                            <td>{{ $emp->project->name ?? '-' }}</td>
                            <td>{{ $emp->job_number ?? 'EMP-'.$emp->id }}</td>
                            <td>
                                @if($distributed)
                                    <span class="badge bg-info">{{ $distributed->serial_number }}</span>
                                @else
                                    <span class="text-muted">---</span>
                                @endif
                            </td>
                            <td>
                                @if($distributed)
                                    <span class="badge bg-secondary">✓ تم</span>
                                @else
                                    <span class="badge bg-success">● لم يصرف</span>
                                @endif
                            </td>
                            <td>
                                @if(!$distributed)
                                    <button onclick="distribute({{ $emp->id }}, '{{ addslashes($emp->name) }}', '{{ addslashes($emp->job_number ?? 'EMP-'.$emp->id) }}', '{{ addslashes($emp->project->name ?? '') }}')" 
                                            class="btn btn-success btn-sm px-3">
                                        🐏 صرف
                                    </button>
                                @else
                                    <button class="btn btn-secondary btn-sm px-3" disabled>✓ تم</button>
                                @endif
                             </td>
                         </tr>
                        @empty
                         <tr>
                            <td colspan="8" class="text-center text-muted py-5">لا يوجد موظفين مطابقين للبحث</td>
                         </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- مودال إدخال السيريال --}}
<div class="modal fade" id="serialModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">🐏 إدخال رقم السيريال</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="modalEmpInfo" class="mb-4 text-center p-3 bg-light rounded"></div>
                <input type="text" id="serialNumber" class="form-control form-control-lg text-center" 
                       placeholder="رقم السيريال" style="font-size: 24px;" autocomplete="off">
                <div id="serialError" class="alert alert-danger text-center mt-3 py-2" style="display: none;">
                    ⚠️ هذا الرقم مستخدم بالفعل!
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button class="btn btn-success px-4" onclick="confirmDistribute()">تأكيد الصرف</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentEmp = {};

function distribute(id, name, job, project) {
    currentEmp = { id, name, job, project };
    $('#modalEmpInfo').html(`<strong class="fs-5">${name}</strong><br><small>رقم: ${job}<br>${project}</small>`);
    $('#serialNumber').val('');
    $('#serialError').hide();
    new bootstrap.Modal(document.getElementById('serialModal')).show();
    setTimeout(() => $('#serialNumber').focus(), 500);
}

function confirmDistribute() {
    let serial = $('#serialNumber').val().trim().toUpperCase();
    if (!serial) return Swal.fire('تنبيه', 'أدخل رقم السيريال', 'warning');
    
    Swal.fire({ 
        title: 'جاري المعالجة...', 
        text: 'يرجى الانتظار',
        allowOutsideClick: false, 
        didOpen: () => { Swal.showLoading(); } 
    });
    
    $.ajax({
        url: "{{ route('sacrifice.distribute') }}",
        method: "POST",
        data: { 
            _token: "{{ csrf_token() }}", 
            employee_id: currentEmp.id, 
            serial_number: serial 
        },
        success: function(res) {
            // اطبع القسيمة
            printVoucher(serial);
            
            // أظهر رسالة نجاح
            Swal.fire({ 
                title: 'تم الصرف', 
                text: `تم صرف ${currentEmp.name}`, 
                icon: 'success', 
                timer: 2000, 
                showConfirmButton: false 
            });
            
            // أقفل المودال
            $('#serialModal').modal('hide');
            
            // انتظر 3 ثواني ثم reload
            setTimeout(function() {
                location.reload();
            }, 3000);
        },
        error: function(xhr) {
            Swal.close();
            console.log('خطأ:', xhr);
            Swal.fire('خطأ', 'حدث خطأ في الحفظ', 'error');
        }
    });
}

function printVoucher(serial) {
    let win = window.open('', '_blank', 'width=800,height=700');
    win.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>قسيمة صرف أضحية - ${currentEmp.name}</title>
            <style>
                @page {
                    size: A4;
                    margin: 1cm;
                }
                
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                
                body {
                    font-family: 'Tajawal', 'Cairo', 'Arial', sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 20px;
                }
                
                .voucher {
                    max-width: 500px;
                    width: 100%;
                    background: white;
                    border-radius: 20px;
                    overflow: hidden;
                    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
                    position: relative;
                }
                
                /* شريط ذهبي زخرفي */
                .gold-bar {
                    height: 8px;
                    background: linear-gradient(90deg, #daa520, #ffd700, #daa520);
                }
                
                .voucher-header {
                    background: linear-gradient(135deg, #1e8449 0%, #27ae60 100%);
                    color: white;
                    text-align: center;
                    padding: 25px 20px;
                    position: relative;
                }
                
                /* نمط هندسي في الخلفية */
                .voucher-header::before {
                    content: "✦ ✦ ✦";
                    position: absolute;
                    bottom: 10px;
                    left: 0;
                    right: 0;
                    font-size: 12px;
                    opacity: 0.3;
                    letter-spacing: 10px;
                }
                
                .voucher-header h2 {
                    font-size: 28px;
                    margin: 0;
                    font-weight: 800;
                    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
                }
                
                .voucher-header h2 i {
                    font-style: normal;
                    display: inline-block;
                    animation: bounce 0.5s ease;
                }
                
                .voucher-header p {
                    font-size: 14px;
                    margin: 10px 0 0;
                    opacity: 0.95;
                }
                
                /* أيقونة الخروف المتألقة */
                .sheep-icon {
                    text-align: center;
                    font-size: 70px;
                    padding: 25px;
                    background: linear-gradient(135deg, #fef9e7 0%, #fdebd0 100%);
                    border-bottom: 3px solid #f0c040;
                    position: relative;
                }
                
                .sheep-icon::before {
                    content: "★";
                    position: absolute;
                    top: 10px;
                    right: 20px;
                    color: #ffd700;
                    font-size: 20px;
                }
                
                .sheep-icon::after {
                    content: "★";
                    position: absolute;
                    bottom: 10px;
                    left: 20px;
                    color: #ffd700;
                    font-size: 20px;
                }
                
                .voucher-body {
                    padding: 30px;
                    background: white;
                }
                
                /* بطاقة المعلومات */
                .info-card {
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    border-radius: 15px;
                    padding: 20px;
                    margin-bottom: 20px;
                    border-right: 5px solid #27ae60;
                }
                
                .info-row {
                    margin-bottom: 15px;
                }
                
                .info-row:last-child {
                    margin-bottom: 0;
                }
                
                .info-label {
                    font-size: 13px;
                    color: #7f8c8d;
                    margin-bottom: 5px;
                    font-weight: 600;
                    letter-spacing: 1px;
                }
                
                .info-label i {
                    margin-left: 5px;
                }
                
                .info-value {
                    font-size: 18px;
                    font-weight: 700;
                    color: #2c3e50;
                }
                
                /* مربع السيريال المميز */
                .serial-box {
                    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
                    text-align: center;
                    padding: 20px;
                    border-radius: 15px;
                    margin: 20px 0;
                    position: relative;
                    overflow: hidden;
                }
                
                .serial-box::before {
                    content: "✧ ✧ ✧";
                    position: absolute;
                    top: 5px;
                    left: 0;
                    right: 0;
                    font-size: 10px;
                    color: rgba(255,255,255,0.2);
                    letter-spacing: 5px;
                }
                
                .serial-label {
                    font-size: 13px;
                    color: #ffd700;
                    margin-bottom: 10px;
                    letter-spacing: 2px;
                }
                
                .serial-number {
                    font-size: 36px;
                    font-weight: 900;
                    letter-spacing: 4px;
                    color: #ffd700;
                    font-family: 'Courier New', 'Monaco', monospace;
                    direction: ltr;
                    text-shadow: 0 0 10px rgba(255,215,0,0.5);
                    word-break: break-all;
                }
                
                /* بطاقة التصريح */
                .authorization {
                    text-align: center;
                    background: linear-gradient(135deg, #fff8e7 0%, #fff3cd 100%);
                    padding: 15px;
                    border-radius: 12px;
                    margin: 20px 0;
                    border: 2px solid #ffd700;
                }
                
                .authorization p {
                    font-size: 14px;
                    color: #856404;
                    margin: 5px 0;
                }
                
                .authorization strong {
                    font-size: 16px;
                    color: #b8860b;
                }
                
                /* منطقة الختم والتاريخ */
                .stamp-area {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-top: 20px;
                    padding: 15px;
                    background: #f8f9fa;
                    border-radius: 12px;
                }
                
                .stamp {
                    text-align: center;
                }
                
                .stamp span:first-child {
                    font-size: 12px;
                    color: #7f8c8d;
                }
                
                .stamp-line {
                    font-family: 'Courier New', monospace;
                    font-size: 14px;
                    letter-spacing: 2px;
                    margin-top: 5px;
                }
                
                .date {
                    text-align: center;
                }
                
                .date span:first-child {
                    font-size: 12px;
                    color: #7f8c8d;
                }
                
                /* تذييل البطاقة */
                .voucher-footer {
                    background: linear-gradient(135deg, #1e8449 0%, #27ae60 100%);
                    color: white;
                    text-align: center;
                    padding: 15px;
                    font-size: 11px;
                }
                
                /* زر الطباعة */
                .print-btn {
                    text-align: center;
                    margin: 20px auto;
                    position: fixed;
                    bottom: 20px;
                    left: 50%;
                    transform: translateX(-50%);
                    z-index: 1000;
                }
                
                .print-btn button {
                    background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%);
                    color: white;
                    border: none;
                    padding: 12px 40px;
                    border-radius: 30px;
                    cursor: pointer;
                    font-size: 16px;
                    font-weight: bold;
                    font-family: inherit;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                    transition: all 0.3s;
                }
                
                .print-btn button:hover {
                    transform: scale(1.02);
                    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
                }
                
                @keyframes bounce {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-5px); }
                }
                
                @media print {
                    body {
                        background: white;
                        padding: 0;
                        margin: 0;
                    }
                    
                    .voucher {
                        box-shadow: none;
                        max-width: 100%;
                    }
                    
                    .print-btn {
                        display: none;
                    }
                    
                    @page {
                        size: A4;
                        margin: 0.8cm;
                    }
                }
            </style>
        </head>
        <body>
            <div class="voucher">
                <div class="gold-bar"></div>
                <div class="voucher-header">
                    <h2>🐏 قسيمة أضحية عيد الأضحى</h2>
                    <p>${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                </div>
                
                <div class="sheep-icon">
                    🐑  🎁  🐏
                </div>
                
                <div class="voucher-body">
                    <div class="info-card">
                        <div class="info-row">
                            <div class="info-label">
                                <i>👤</i> الموظف / الموظفة
                            </div>
                            <div class="info-value">${currentEmp.name}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i>🆔</i> الرقم الوظيفي
                            </div>
                            <div class="info-value">${currentEmp.job}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i>🏢</i> المشروع / القسم
                            </div>
                            <div class="info-value">${currentEmp.project || '—'}</div>
                        </div>
                    </div>
                    
                    <div class="serial-box">
                        <div class="serial-label">🔢 رقم السيريال المعتمد</div>
                        <div class="serial-number">${serial}</div>
                    </div>
                    
                    <div class="authorization">
                        <p>📍 يسمح لحامل هذه القسيمة باستلام</p>
                        <p><strong>خروف أضحية عيد الأضحى المبارك</strong></p>
                        <p>من الجهة المختصة</p>
                    </div>
                    
                    <div class="stamp-area">
                        <div class="stamp">
                            <span>✎ ختم الجهة</span>
                            <div class="stamp-line">_________________</div>
                        </div>
                        <div class="date">
                            <span>📅 تاريخ الصرف</span>
                            <div class="stamp-line">${new Date().toLocaleDateString('en-US')}</div>
                        </div>
                    </div>
                </div>
                
                <div class="voucher-footer">
                    ✦ نظام إدارة الموظفين - شركة هاي بيكس ✦
                </div>
                <div class="gold-bar"></div>
            </div>
            
            <div class="print-btn">
                <button onclick="window.print(); setTimeout(() => window.close(), 500);">
                    🖨️ طباعة القسيمة
                </button>
            </div>
            
            <script>
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 400);
                };
            <\/script>
        </body>
        </html>
    `);
    win.document.close();
}

$('#serialNumber').on('keypress', function(e) {
    if (e.which === 13) confirmDistribute();
});
</script>
@endsection