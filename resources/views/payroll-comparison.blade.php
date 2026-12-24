<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مقارنة الرواتب - {{ $summary['month'] }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            padding: 20px;
            direction: rtl;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        h2 {
            color: #34495e;
            margin: 25px 0 15px;
            padding-right: 10px;
            border-right: 4px solid;
        }
        
        /* ملخص */
        .summary {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-right: 5px solid #2196f3;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .summary-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-top: 4px solid;
        }
        .summary-item.missing { border-color: #e74c3c; }
        .summary-item.new { border-color: #2ecc71; }
        .summary-item.same { border-color: #3498db; }
        .summary-item.diff { border-color: #f39c12; }
        
        /* بطاقات الموظفين */
        .employee-card {
            background: white;
            border: 1px solid #e0e0e0;
            margin: 15px 0;
            padding: 20px;
            border-radius: 8px;
            transition: all 0.3s;
            border-right: 5px solid;
        }
        .employee-card:hover {
            transform: translateX(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }
        .employee-card.missing { border-color: #e74c3c; background: #ffebee; }
        .employee-card.new { border-color: #2ecc71; background: #e8f5e9; }
        .employee-card.same { border-color: #3498db; background: #e3f2fd; }
        .employee-card.diff { border-color: #f39c12; background: #fff3e0; }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin: 0 8px;
            color: white;
        }
        .badge-missing { background: #e74c3c; }
        .badge-new { background: #2ecc71; }
        .badge-same { background: #3498db; }
        .badge-diff { background: #f39c12; }
        
        /* الجدول */
        .comparison-table {
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .comparison-table th {
            background: #f8f9fa;
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: center;
        }
        .comparison-table td {
            padding: 10px;
            border: 1px solid #dee2e6;
            text-align: center;
        }
        .v1-col { background: #ffebee; }
        .v2-col { background: #e8f5e9; }
        
        /* الألوان */
        .positive { color: #27ae60; font-weight: bold; }
        .negative { color: #c0392b; font-weight: bold; }
        .neutral { color: #7f8c8d; }
        
        /* السبب */
        .reason {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 10px;
            border-right: 3px solid #95a5a6;
            font-size: 14px;
            color: #2c3e50;
        }
        
        /* البحث */
        .search-box {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #dfe6e9;
            border-radius: 30px;
            font-size: 16px;
            margin: 20px 0;
            transition: all 0.3s;
        }
        .search-box:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        /* رسالة فارغة */
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            background: #f8f9fa;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 مقارنة رواتب الموظفين - {{ $summary['month'] }}</h1>
        
        <!-- ملخص -->
        <div class="summary">
            <h3>📈 الإحصائيات:</h3>
            <div class="summary-grid">
                <div class="summary-item missing">
                    <div style="font-size: 28px; color: #e74c3c;">{{ $summary['missing_in_v2'] }}</div>
                    <div>❌ مفقود في V2</div>
                    <small>في V1 فقط</small>
                </div>
                <div class="summary-item new">
                    <div style="font-size: 28px; color: #2ecc71;">{{ $summary['new_in_v2'] }}</div>
                    <div>🆕 جديد في V2</div>
                    <small>في V2 فقط</small>
                </div>
                <div class="summary-item same">
                    <div style="font-size: 28px; color: #3498db;">{{ $summary['same_salary'] }}</div>
                    <div>✅ نفس الراتب</div>
                    <small>الفرق أقل من 1 جنيه</small>
                </div>
                <div class="summary-item diff">
                    <div style="font-size: 28px; color: #f39c12;">{{ $summary['different_salary'] }}</div>
                    <div>⚠️ رواتب مختلفة</div>
                    <small>فرق حقيقي</small>
                </div>
            </div>
        </div>
        
        <!-- بحث -->
        <input type="text" id="search" class="search-box" placeholder="🔍 ابحث عن موظف..." 
               onkeyup="searchEmployees()">
        
        <!-- 1. مفقود في V2 -->
        @if(count($results['missing_in_v2']) > 0)
        <div>
            <h2>❌ مفقود في V2 ({{ $summary['missing_in_v2'] }})</h2>
            <p style="color: #7f8c8d;">هؤلاء الموظفين يظهرون في V1 فقط - لم يظهرهم V2</p>
            @foreach($results['missing_in_v2'] as $id => $emp)
            <div class="employee-card missing" data-name="{{ $emp['employee_name'] }}">
                <h3>{{ $emp['employee_name'] }} 
                    <span class="badge badge-missing">مفقود في V2</span>
                    <small style="color: #7f8c8d;">(ID: {{ $id }})</small>
                </h3>
                
                <table class="comparison-table">
                    <tr>
                        <th width="50%">V1 (القديم)</th>
                        <th width="50%">الحالة</th>
                    </tr>
                    <tr>
                        <td class="v1-col">
                            <strong>أيام العمل:</strong> {{ $emp['working_days'] }}<br>
                            <strong>صافي الراتب:</strong> {{ number_format($emp['net_salary'], 2) }} جنيه
                        </td>
                        <td style="color: #e74c3c;">
                            ⚠️ لم يظهر في V2<br>
                            <small>السبب: V2 يشترط check_in/check_out للإجازات</small>
                        </td>
                    </tr>
                </table>
            </div>
            @endforeach
        </div>
        @endif
        
        <!-- 2. جديد في V2 -->
        @if(count($results['new_in_v2']) > 0)
        <div>
            <h2>🆕 جديد في V2 ({{ $summary['new_in_v2'] }})</h2>
            <p style="color: #7f8c8d;">هؤلاء الموظفين يظهرون في V2 فقط - لم يظهرهم V1</p>
            @foreach($results['new_in_v2'] as $id => $emp)
            <div class="employee-card new" data-name="{{ $emp['employee_name'] }}">
                <h3>{{ $emp['employee_name'] }} 
                    <span class="badge badge-new">جديد في V2</span>
                    <small style="color: #7f8c8d;">(ID: {{ $id }})</small>
                </h3>
                
                <table class="comparison-table">
                    <tr>
                        <th width="50%">V2 (الجديد)</th>
                        <th width="50%">السبب</th>
                    </tr>
                    <tr>
                        <td class="v2-col">
                            <strong>أيام العمل:</strong> {{ $emp['working_days'] }}<br>
                            <strong>صافي الراتب:</strong> {{ number_format($emp['net_salary'], 2) }} جنيه
                            @if(isset($emp['leave_days_info']))
                            <br><strong>الإجازات:</strong> 
                            {{ $emp['leave_days_info']['annual'] }} سنوية + 
                            {{ $emp['leave_days_info']['deductible'] }} خصم
                            @endif
                        </td>
                        <td style="color: #27ae60;">
                            ✅ ظهر في V2 بسبب:<br>
                            <small>• حساب الإجازات المحسّن<br>
                            • شرط check_in/check_out</small>
                        </td>
                    </tr>
                </table>
            </div>
            @endforeach
        </div>
        @endif
        
        <!-- 3. نفس الراتب -->
        @if(count($results['same_salary']) > 0)
        <div>
            <h2>✅ نفس الراتب تقريباً ({{ $summary['same_salary'] }})</h2>
            <p style="color: #7f8c8d;">الفرق أقل من 1 جنيه - الاختلاف في أيام العمل فقط</p>
            @foreach($results['same_salary'] as $id => $data)
            <div class="employee-card same" data-name="{{ $data['employee_name'] }}">
                <h3>{{ $data['employee_name'] }} 
                    <span class="badge badge-same">نفس الراتب</span>
                    <small style="color: #7f8c8d;">(ID: {{ $id }})</small>
                </h3>
                
                <table class="comparison-table">
                    <tr>
                        <th>الحقل</th>
                        <th>V1 (القديم)</th>
                        <th>V2 (الجديد)</th>
                        <th>الفرق</th>
                    </tr>
                    <tr>
                        <td><strong>أيام العمل</strong></td>
                        <td>{{ $data['v1']['working_days'] }}</td>
                        <td>{{ $data['v2']['working_days'] }}</td>
                        <td>
                            @if($data['working_days_diff'] > 0)
                                <span class="positive">+{{ $data['working_days_diff'] }}</span>
                            @elseif($data['working_days_diff'] < 0)
                                <span class="negative">{{ $data['working_days_diff'] }}</span>
                            @else
                                <span class="neutral">0</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>صافي الراتب</strong></td>
                        <td>{{ number_format($data['v1']['net_salary'], 2) }}</td>
                        <td>{{ number_format($data['v2']['net_salary'], 2) }}</td>
                        <td>
                            @if($data['salary_diff'] > 0)
                                <span class="positive">+{{ number_format($data['salary_diff'], 2) }}</span>
                            @elseif($data['salary_diff'] < 0)
                                <span class="negative">{{ number_format($data['salary_diff'], 2) }}</span>
                            @else
                                <span class="neutral">0.00</span>
                            @endif
                        </td>
                    </tr>
                </table>
                
                <div class="reason">
                    <strong>🔍 سبب الفرق:</strong> {{ $data['reason'] }}
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        <!-- 4. رواتب مختلفة -->
        @if(count($results['different_salary']) > 0)
        <div>
            <h2>⚠️ رواتب مختلفة ({{ $summary['different_salary'] }})</h2>
            <p style="color: #7f8c8d;">فرق حقيقي في الرواتب - يحتاج مراجعة</p>
            @foreach($results['different_salary'] as $id => $data)
            <div class="employee-card diff" data-name="{{ $data['employee_name'] }}">
                <h3>{{ $data['employee_name'] }} 
                    <span class="badge badge-diff">فرق في الراتب</span>
                    <small style="color: #7f8c8d;">(ID: {{ $id }})</small>
                </h3>
                
                <table class="comparison-table">
                    <tr>
                        <th>الحقل</th>
                        <th>V1 (القديم)</th>
                        <th>V2 (الجديد)</th>
                        <th>الفرق</th>
                    </tr>
                    <tr>
                        <td><strong>أيام العمل</strong></td>
                        <td>{{ $data['v1']['working_days'] }}</td>
                        <td>{{ $data['v2']['working_days'] }}</td>
                        <td>
                            @if($data['working_days_diff'] > 0)
                                <span class="positive">+{{ $data['working_days_diff'] }}</span>
                            @elseif($data['working_days_diff'] < 0)
                                <span class="negative">{{ $data['working_days_diff'] }}</span>
                            @else
                                <span class="neutral">0</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>صافي الراتب</strong></td>
                        <td>{{ number_format($data['v1']['net_salary'], 2) }}</td>
                        <td>{{ number_format($data['v2']['net_salary'], 2) }}</td>
                        <td>
                            @if($data['salary_diff'] > 0)
                                <span class="positive">+{{ number_format($data['salary_diff'], 2) }}</span>
                            @elseif($data['salary_diff'] < 0)
                                <span class="negative">{{ number_format($data['salary_diff'], 2) }}</span>
                            @else
                                <span class="neutral">0.00</span>
                            @endif
                        </td>
                    </tr>
                </table>
                
                <div class="reason">
                    <strong>🔍 سبب الفرق:</strong> {{ $data['reason'] }}
                </div>
                
                <!-- تفاصيل إضافية -->
                @if(isset($data['v2']['leave_days_info']))
                <div style="margin-top: 10px; padding: 10px; background: #e8f4fd; border-radius: 6px;">
                    <strong>📅 إجازات في V2:</strong>
                    سنوية: {{ $data['v2']['leave_days_info']['annual'] }} يوم
                    | خصم: {{ $data['v2']['leave_days_info']['deductible'] }} يوم
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
        
        <!-- رسالة إذا لا توجد بيانات -->
        @if(count($results['missing_in_v2']) == 0 && 
            count($results['new_in_v2']) == 0 && 
            count($results['same_salary']) == 0 && 
            count($results['different_salary']) == 0)
        <div class="empty-message">
            <h3>✅ لا توجد فروق بين V1 و V2</h3>
            <p>جميع البيانات متطابقة في كلا النظامين</p>
        </div>
        @endif
    </div>

    <script>
        // البحث عن الموظفين
        function searchEmployees() {
            const search = document.getElementById('search').value.toLowerCase();
            const cards = document.querySelectorAll('.employee-card');
            
            cards.forEach(card => {
                const name = card.getAttribute('data-name').toLowerCase();
                if (name.includes(search)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        // تحميل أولي
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ صفحة المقارنة جاهزة - ' + new Date().toLocaleString());
        });
    </script>
</body>
</html>