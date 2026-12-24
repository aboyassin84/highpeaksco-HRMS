<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض وظيفي - {{ $candidate->name ?? 'مرشح' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #0f2c4c;
            --primary-main: #1a5276;
            --primary-light: #2e86c1;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --bg-soft: #f8fafc;
            --border-color: #e2e8f0;
            --success-color: #059669;
            --warning-bg: #fffbeb;
            --warning-text: #92400e;
            --font-main: 'Cairo', 'Tajawal', sans-serif;
            --gold: #c9a84c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-main);
            direction: rtl;
            background-color: var(--bg-page);
            color: var(--text-primary);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            line-height: 1.6;
        }

        .offer-container {
            max-width: 210mm;
            width: 100%;
            background: var(--bg-card);
            padding: 30px 35px 25px;
            border-radius: 14px;
            box-shadow: 0 10px 40px rgba(15, 44, 76, 0.08);
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .offer-container::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(180deg, var(--primary-dark), var(--primary-main), var(--primary-light));
        }

        .decorative-line {
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), var(--primary-main), var(--gold), transparent);
            margin: 4px 0 8px;
            position: relative;
        }

        .decorative-line::after {
            content: '✦';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 0 12px;
            color: var(--gold);
            font-size: 14px;
        }

        .alert {
            padding: 10px 18px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-weight: 600;
            border-right: 4px solid;
            font-size: 14px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-color: #059669;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-color: #dc2626;
        }

        /* ===== HEADER ===== */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 12px;
            margin-bottom: 10px;
            position: relative;
            flex-wrap: wrap;
            gap: 10px;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            right: 0;
            width: 80px;
            height: 3px;
            background: var(--primary-main);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--bg-soft);
            box-shadow: 0 3px 10px rgba(15, 44, 76, 0.08);
            background: var(--bg-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .company-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .company-info .company-name {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.2;
        }

        .company-info .company-name-ar {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary-main);
        }

        .company-info .company-sub {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .offer-details {
            text-align: left;
            font-size: 12px;
            color: var(--text-primary);
            background: var(--bg-soft);
            padding: 6px 16px;
            border-radius: 8px;
            border-right: 3px solid var(--primary-main);
            min-width: 140px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.02);
        }

        .offer-details div {
            margin: 2px 0;
            font-weight: 600;
        }

        .offer-details strong {
            color: var(--primary-dark);
            font-weight: 700;
        }

        .offer-details .offer-number {
            color: var(--primary-main);
            font-weight: 800;
            font-family: 'Tajawal', sans-serif;
        }

        .title {
            font-size: 22px;
            font-weight: 800;
            color: var(--primary-dark);
            text-align: center;
            margin: 6px 0 8px;
            position: relative;
        }

        .title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-dark), var(--primary-light));
            margin: 4px auto 0;
            border-radius: 4px;
        }

        .greeting {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
            padding: 8px 18px;
            background: linear-gradient(135deg, #f0f7ff 0%, #f8fafc 100%);
            border-radius: 8px;
            border-right: 4px solid var(--primary-light);
            color: var(--text-primary);
            line-height: 1.8;
        }

        .greeting strong {
            color: var(--primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .content {
            font-size: 15px;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 8px;
            line-height: 1.8;
        }

        .content p {
            margin: 4px 0;
        }

        .content .company-name-highlight {
            color: var(--primary-main);
            font-weight: 800;
        }

        /* ===== DETAILS BOX - GRID Layout ===== */
        .details-box {
            background: var(--bg-soft);
            border-radius: 10px;
            padding: 12px 20px;
            margin: 8px 0 10px;
            border: 1px solid var(--border-color);
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 30px;
        }

        .details-grid .row {
            display: flex;
            padding: 6px 0;
            border-bottom: 1px dashed var(--border-color);
            align-items: center;
        }

        .details-grid .row:nth-last-child(1),
        .details-grid .row:nth-last-child(2) {
            border-bottom: none;
        }

        .details-grid .label {
            min-width: 120px;
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .details-grid .label::before {
            content: '•';
            color: var(--primary-light);
            font-size: 18px;
            line-height: 0;
        }

        .details-grid .value {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 14px;
            flex: 1;
        }

        .details-grid .value .salary {
            color: var(--primary-dark);
            font-size: 18px;
            font-weight: 800;
            font-family: 'Tajawal', sans-serif;
        }

        .details-grid .value .salary-note {
            display: block;
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 500;
            margin-top: 2px;
            background: #fff;
            padding: 2px 10px;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            width: fit-content;
        }

        /* ===== BENEFITS - GRID Layout ===== */
        .benefits-title {
            font-weight: 800;
            font-size: 15px;
            color: var(--primary-dark);
            margin: 8px 0 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 20px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .benefits-grid li {
            padding: 6px 14px;
            background: var(--bg-soft);
            border-radius: 6px;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .benefits-grid li::before {
            content: "✓";
            color: var(--success-color);
            font-weight: 900;
            font-size: 13px;
            flex-shrink: 0;
            background: #d1fae5;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== TERMS ===== */
        .terms-box {
            background: var(--warning-bg);
            padding: 10px 20px;
            border-radius: 8px;
            margin: 10px 0 12px;
            border-right: 4px solid #f59e0b;
        }

        .terms-box .terms-title {
            font-weight: 800;
            color: var(--warning-text);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 3px;
        }

        .terms-box p {
            margin: 3px 0;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 500;
            color: #78350f;
            position: relative;
            padding-right: 14px;
        }

        .terms-box p::before {
            content: '–';
            position: absolute;
            right: 0;
            color: #f59e0b;
            font-weight: 800;
        }

        /* ===== SIGNATURE SECTION ===== */
        .signature-section {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 2px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            position: relative;
        }

        .signature-box {
            text-align: center;
            flex: 1;
            max-width: 220px;
        }

        .signature-box .line {
            width: 100%;
            max-width: 180px;
            border-top: 2px solid var(--primary-dark);
            margin: 0 auto 6px;
            position: relative;
        }

        .signature-box .line::after {
            content: '';
            position: absolute;
            top: -3px;
            right: 50%;
            transform: translateX(50%);
            width: 6px;
            height: 6px;
            background: var(--primary-dark);
            border-radius: 50%;
        }

        .signature-box .label {
            font-size: 14px;
            color: var(--primary-dark);
            font-weight: 700;
        }

        .signature-box .sub-label {
            font-size: 11px;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        /* ===== STAMP ===== */
        .stamp-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 100px;
            position: relative;
            flex-shrink: 0;
        }

        .stamp-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 2px dashed rgba(201, 168, 76, 0.4);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(249, 245, 235, 0.3);
            position: relative;
            padding: 8px;
            transition: all 0.3s ease;
        }

        .stamp-circle:hover {
            border-color: rgba(201, 168, 76, 0.7);
            background: rgba(249, 245, 235, 0.5);
        }

        .stamp-circle .stamp-text {
            font-size: 8px;
            font-weight: 700;
            color: rgba(201, 168, 76, 0.5);
            text-align: center;
            line-height: 1.3;
            letter-spacing: 0.3px;
        }

        .stamp-circle .stamp-text .main-text {
            font-size: 10px;
            font-weight: 800;
            color: rgba(15, 44, 76, 0.3);
            display: block;
            margin-bottom: 2px;
        }

        .stamp-label {
            font-size: 10px;
            color: var(--text-secondary);
            margin-top: 4px;
            font-weight: 600;
        }

        /* ===== FOOTER - التعديل الأساسي هنا ===== */
        .footer {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: var(--text-secondary);
            flex-wrap: wrap;
            gap: 10px;
            font-weight: 500;
            background: var(--bg-soft);
            margin-left: -35px;
            margin-right: -35px;
            margin-bottom: -25px;
            padding-left: 35px;
            padding-right: 35px;
            padding-bottom: 14px;
        }

        /* جهة اليمين: أرقام الهواتف وجهات الاتصال */
        .footer .contact-info {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .footer .contact-info div {
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: flex-start;
        }

        /* جهة اليسار: العناوين */
        .footer .address-info {
            text-align: left;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
        }

        .footer .address-info div {
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: flex-end;
        }

        /* ===== BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 2px solid var(--border-color);
            flex-wrap: wrap;
        }

        .btn-accept {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
            padding: 10px 36px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--font-main);
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        }

        .btn-accept:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
        }

        .btn-reject {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
            padding: 10px 36px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--font-main);
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        .btn-reject:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-box h3 {
            font-size: 20px;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .modal-box textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            font-family: var(--font-main);
            resize: vertical;
            min-height: 100px;
            transition: border-color 0.3s;
        }

        .modal-box textarea:focus {
            outline: none;
            border-color: #dc2626;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 16px;
            justify-content: flex-end;
        }

        .modal-actions button {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-family: var(--font-main);
            font-size: 15px;
        }

        .modal-actions .btn-confirm-reject {
            background: #dc2626;
            color: white;
        }

        .modal-actions .btn-cancel {
            background: #e2e8f0;
            color: #475569;
        }

        .no-print {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 16px;
            width: 100%;
            max-width: 400px;
        }

        .no-print .btn {
            padding: 10px 28px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: var(--font-main);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            width: 100%;
            min-width: 180px;
        }

        .btn-print {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-main));
            color: white;
        }
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 82, 118, 0.3);
        }

        .btn-back {
            background: white;
            color: var(--text-primary);
            border: 2px solid var(--border-color);
        }
        .btn-back:hover {
            background: var(--bg-soft);
            border-color: var(--text-secondary);
            transform: translateY(-2px);
        }

        /* ============================================================ */
        /* ===== PRINT STYLES ===== */
        /* ============================================================ */
        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm 10mm 6mm;
            }

            html, body {
                margin: 0;
                padding: 0;
                background: white !important;
                min-height: auto;
                display: block;
            }

            body {
                padding: 0 !important;
                background: white !important;
            }

            .offer-container {
                box-shadow: none !important;
                padding: 5px 8px 0 !important;
                border-radius: 0 !important;
                border: none !important;
                max-width: 100% !important;
                margin: 0 !important;
                background: white !important;
            }

            .offer-container::before {
                display: none !important;
            }

            .no-print {
                display: none !important;
            }

            .action-buttons {
                display: none !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            /* ===== HEADER ===== */
            .header {
                padding-bottom: 8px !important;
                margin-bottom: 6px !important;
                border-bottom-width: 2px !important;
            }

            .header::after {
                height: 2px !important;
                width: 60px !important;
            }

            .logo-wrapper {
                width: 45px !important;
                height: 45px !important;
                border-width: 1.5px !important;
            }

            .company-info .company-name {
                font-size: 15px !important;
            }
            .company-info .company-name-ar {
                font-size: 11px !important;
            }
            .company-info .company-sub {
                font-size: 9px !important;
            }

            .offer-details {
                font-size: 10px !important;
                padding: 4px 12px !important;
                min-width: 110px !important;
                border-right-width: 2px !important;
            }

            /* ===== TITLE ===== */
            .title {
                font-size: 18px !important;
                margin: 4px 0 5px !important;
            }
            .title::after {
                width: 45px !important;
                height: 2px !important;
                margin: 3px auto 0 !important;
            }

            /* ===== GREETING ===== */
            .greeting {
                font-size: 13px !important;
                padding: 5px 14px !important;
                margin-bottom: 5px !important;
                border-right-width: 3px !important;
                line-height: 1.7 !important;
            }
            .greeting strong {
                font-size: 14px !important;
            }

            /* ===== CONTENT ===== */
            .content {
                font-size: 13px !important;
                margin-bottom: 5px !important;
                line-height: 1.7 !important;
            }
            .content p {
                margin: 2px 0 !important;
            }

            /* ===== DETAILS GRID - طباعة ===== */
            .details-box {
                padding: 8px 14px !important;
                margin: 5px 0 6px !important;
                border-radius: 6px !important;
                border: 1px solid #e2e8f0 !important;
            }

            .details-grid {
                gap: 4px 20px !important;
            }

            .details-grid .row {
                padding: 4px 0 !important;
                border-bottom: 1px dashed #e2e8f0 !important;
            }

            .details-grid .row:nth-last-child(1),
            .details-grid .row:nth-last-child(2) {
                border-bottom: none !important;
            }

            .details-grid .label {
                min-width: 100px !important;
                font-size: 12px !important;
            }

            .details-grid .label::before {
                font-size: 15px !important;
            }

            .details-grid .value {
                font-size: 12px !important;
            }

            .details-grid .value .salary {
                font-size: 16px !important;
            }

            .details-grid .value .salary-note {
                font-size: 9px !important;
                margin-top: 1px !important;
                padding: 1px 8px !important;
            }

            /* ===== BENEFITS GRID - طباعة ===== */
            .benefits-title {
                font-size: 13px !important;
                margin: 5px 0 4px !important;
            }

            .benefits-grid {
                gap: 4px 15px !important;
            }

            .benefits-grid li {
                font-size: 11px !important;
                padding: 4px 10px !important;
                border-radius: 4px !important;
            }

            .benefits-grid li::before {
                width: 16px !important;
                height: 16px !important;
                font-size: 10px !important;
            }

            /* ===== TERMS ===== */
            .terms-box {
                padding: 6px 14px !important;
                margin: 5px 0 7px !important;
                border-right-width: 3px !important;
            }
            .terms-box .terms-title {
                font-size: 12px !important;
                margin-bottom: 1px !important;
            }
            .terms-box p {
                font-size: 11px !important;
                line-height: 1.5 !important;
                margin: 1px 0 !important;
                padding-right: 10px !important;
            }

            /* ===== SIGNATURE - طباعة ===== */
            .signature-section {
                margin-top: 12px !important;
                padding-top: 10px !important;
                gap: 15px !important;
                border-top-width: 2px !important;
            }

            .signature-box {
                flex: 1 !important;
                max-width: 200px !important;
            }

            .signature-box .line {
                max-width: 140px !important;
                margin: 0 auto 4px !important;
                border-top-width: 2px !important;
            }

            .signature-box .line::after {
                width: 5px !important;
                height: 5px !important;
                top: -2.5px !important;
            }

            .signature-box .label {
                font-size: 12px !important;
            }

            .signature-box .sub-label {
                font-size: 10px !important;
            }

            .stamp-area {
                min-width: 80px !important;
                flex-shrink: 0 !important;
            }

            .stamp-circle {
                width: 70px !important;
                height: 70px !important;
                border-width: 2px !important;
                padding: 5px !important;
                border-color: rgba(201, 168, 76, 0.3) !important;
                background: rgba(249, 245, 235, 0.15) !important;
            }

            .stamp-circle .stamp-text {
                font-size: 6px !important;
            }

            .stamp-circle .stamp-text .main-text {
                font-size: 8px !important;
            }

            .stamp-label {
                font-size: 8px !important;
                margin-top: 2px !important;
            }

            /* ===== FOOTER - طباعة (التعديل الأساسي هنا) ===== */
            .footer {
                margin-top: 8px !important;
                padding-top: 8px !important;
                font-size: 9px !important;
                margin-left: -8px !important;
                margin-right: -8px !important;
                margin-bottom: 0 !important;
                padding-left: 8px !important;
                padding-right: 8px !important;
                padding-bottom: 6px !important;
                border-top: 1px solid #e2e8f0 !important;
                background: #f8fafc !important;
                display: flex !important;
                justify-content: space-between !important;
            }

            .footer .contact-info {
                text-align: right !important;
                align-items: flex-start !important;
            }

            .footer .address-info {
                text-align: left !important;
                align-items: flex-end !important;
            }

            .footer .contact-info div,
            .footer .address-info div {
                margin: 1px 0 !important;
                gap: 4px !important;
                font-size: 9px !important;
            }

            .footer .contact-info div {
                justify-content: flex-start !important;
            }

            .footer .address-info div {
                justify-content: flex-end !important;
            }

            /* ===== DECORATIVE LINE ===== */
            .decorative-line {
                margin: 2px 0 4px !important;
                height: 1.5px !important;
            }
            .decorative-line::after {
                font-size: 10px !important;
                padding: 0 8px !important;
                background: white !important;
            }
        }

        /* ============================================================ */
        /* ===== RESPONSIVE ===== */
        /* ============================================================ */
        @media (max-width: 768px) {
            body {
                padding: 10px;
                align-items: flex-start;
            }

            .offer-container {
                padding: 16px 18px;
                border-radius: 10px;
            }

            .header {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }

            .logo-section {
                flex-direction: column;
                gap: 6px;
            }

            .offer-details {
                text-align: center;
                width: 100%;
                border-right: none;
                border-top: 3px solid var(--primary-main);
                padding: 8px 12px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 2px;
            }

            .details-grid .row {
                padding: 4px 0;
            }

            .details-grid .row:nth-last-child(1),
            .details-grid .row:nth-last-child(2) {
                border-bottom: 1px dashed var(--border-color);
            }

            .details-grid .row:last-child {
                border-bottom: none;
            }

            .details-grid .label {
                min-width: auto;
                font-size: 13px;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .signature-section {
                flex-direction: row !important;
                flex-wrap: wrap;
                justify-content: center;
                gap: 16px;
            }

            .signature-box {
                flex: 0 1 40%;
                min-width: 100px;
                max-width: none;
            }

            .stamp-area {
                min-width: 80px;
            }

            .stamp-circle {
                width: 70px;
                height: 70px;
            }

            .footer {
                flex-direction: row !important;
                flex-wrap: wrap;
                justify-content: space-between !important;
                margin-left: -18px;
                margin-right: -18px;
                padding-left: 18px;
                padding-right: 18px;
                text-align: center;
            }

            .footer .contact-info {
                align-items: flex-start !important;
                text-align: right !important;
            }

            .footer .address-info {
                align-items: flex-end !important;
                text-align: left !important;
            }

            .footer .contact-info div,
            .footer .address-info div {
                justify-content: flex-start !important;
            }

            .footer .address-info div {
                justify-content: flex-end !important;
            }

            .no-print {
                max-width: 100%;
                padding: 0 10px;
            }

            .no-print .btn {
                font-size: 14px;
                padding: 8px 18px;
                min-width: 140px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-accept, .btn-reject {
                width: 100%;
                max-width: 260px;
                padding: 10px 24px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .signature-section {
                flex-direction: row !important;
                flex-wrap: wrap;
                justify-content: center;
            }
            .signature-box {
                flex: 0 1 45%;
                min-width: 80px;
                max-width: none;
            }

            .stamp-area {
                min-width: 70px;
            }

            .stamp-circle {
                width: 60px;
                height: 60px;
            }

            .stamp-circle .stamp-text {
                font-size: 6px;
            }

            .stamp-circle .stamp-text .main-text {
                font-size: 8px;
            }

            .no-print .btn {
                font-size: 13px;
                padding: 6px 14px;
                min-width: 100px;
            }

            /* التعديل للشاشات الصغيرة جداً */
            .footer {
                flex-direction: row !important;
                flex-wrap: wrap;
                justify-content: space-between !important;
            }
        }
    </style>
</head>
<body>

<div class="offer-container" id="offerContent">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="decorative-line"></div>

    <!-- ===== HEADER ===== -->
    <div class="header">
        <div class="logo-section">
            <div class="logo-wrapper">
                <img src="{{ asset('img/logoo.jpg') }}" alt="شعار الشركة" class="company-logo" loading="lazy">
            </div>
            <div class="company-info">
                <div class="company-name">{{ config('app.company_name', 'High Peaks Co') }}</div>
                <div class="company-name-ar">{{ config('app.company_name_ar', 'شركة القم العالية القابضة') }}</div>
                <div class="company-sub">للمقاولات والاستثمار العقاري</div>
            </div>
        </div>
        <div class="offer-details">
            <div><strong>التاريخ:</strong> {{ isset($candidate->offer_date) ? \Carbon\Carbon::parse($candidate->offer_date)->format('Y/m/d') : date('Y/m/d') }}</div>
            <div><strong>رقم العرض:</strong> <span class="offer-number">{{ $candidate->offer_number ?? 'OFFER-' . date('Y') . '-' . str_pad($candidate->id ?? 1, 4, '0', STR_PAD_LEFT) }}</span></div>
        </div>
    </div>

    <div class="title">عرض توظيف رسمي</div>

    <div class="greeting">
        السيد/ <strong>{{ $candidate->name ?? 'المرشح' }}</strong><br>
        تحية طيبة وبعد،
    </div>

    <div class="content">
        <p>
            يسر شركة <strong class="company-name-highlight">{{ config('app.company_name_ar', 'شركة القم العالية القابضة') }}</strong> للمقاولات والاستثمار العقاري أن تتقدم إلى سيادتكم بعرض التوظيف التالي:
        </p>
    </div>

    <!-- ===== DETAILS - GRID ===== -->
    <div class="details-box">
        <div class="details-grid">
            <div class="row">
                <span class="label">المسمى الوظيفي:</span>
                <span class="value">{{ $candidate->job_title ?? 'مهندس مدني تنفيذ' }}</span>
            </div>
            <div class="row">
                <span class="label">المدير المباشر:</span>
                <span class="value">مدير المشروع</span>
            </div>
            <div class="row">
                <span class="label">مكان العمل:</span>
                <span class="value">دولة ليبيا</span>
            </div>
            <div class="row">
                <span class="label">أيام وساعات العمل:</span>
                <span class="value">6 أيام/أسبوع - 10 ساعات/يوم</span>
            </div>
            <div class="row">
                <span class="label">الراتب الأساسي:</span>
                <span class="value">
                    <span class="salary">{{ $candidate->currency ?? 'USD' }} {{ number_format($candidate->expected_salary ?? 1400, 0) }}</span>
                    <span class="salary-note">صافي الراتب (يصرف بالدينار الليبي بنفس سعر صرف الدولار)</span>
                </span>
            </div>
            @if(!empty($candidate->project->name))
            <div class="row">
                <span class="label">المشروع:</span>
                <span class="value">{{ $candidate->project->name }}</span>
            </div>
            @endif
        </div>
    </div>

    <!-- ===== BENEFITS - GRID ===== -->
    <div class="benefits-title">
        <span>✨</span> مزايا الوظيفة:
    </div>
    <ul class="benefits-grid">
        <li>توفير تذاكر طيران (ذهاب وعودة)</li>
        <li>توفير السكن والمواصلات داخل ليبيا</li>
        <li>استخراج التصريح الأمني للسفر على نفقة الشركة</li>
        <li>توفير وجبة غذائية أو بذل وجبة وفق سياسة الشركة</li>
        <li>إجازة سنوية (30) يوماً بعد إكمال (11) شهراً</li>
    </ul>

    <!-- ===== TERMS ===== -->
    <div class="terms-box">
        <div class="terms-title">📌 شروط وأحكام عامة:</div>
        <p>فترة تعاقد سنوية تبدأ من تاريخ مباشرة العمل الفعلي.</p>
        <p>في حال الاستقالة قبل إكمال العقد، يلتزم الموظف برد تكاليف التذاكر والتصاريح.</p>
        <p>يرجى التوقيع أدناه تمهيداً لاستكمال إجراءات التعاقد والسفر.</p>
    </div>

    <!-- ===== SIGNATURES ===== -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="line"></div>
            <div class="label">توقيع المرشح</div>
            <div class="sub-label">أقر بموافقتي على الشروط المذكورة أعلاه</div>
        </div>

        <div class="stamp-area">
            <div class="stamp-circle">
                <div class="stamp-text">
                    <span class="main-text"></span>
                </div>
            </div>
            <div class="stamp-label">ختم الشركة المعتمد</div>
        </div>

        <div class="signature-box">
            <div class="line"></div>
            <div class="label">مدير إدارة الشؤون الإدارية</div>
            <div class="sub-label">شركة {{ config('app.company_name_ar', 'القم العالية القابضة') }}</div>
        </div>
    </div>

    <div class="decorative-line" style="margin-top: 8px;"></div>

    <!-- ===== FOOTER ===== -->
    <div class="footer">
        <!-- جهة اليمين: أرقام الهواتف -->
        <div class="contact-info">
            <div>📞 +218-914999999</div>
            <div>📞 +218-943444444</div>
            <div>📧 info@highpeaksco.com</div>
        </div>
        <!-- جهة اليسار: العناوين -->
        <div class="address-info">
            <div>📍 ليبيا - بنغازي / حي القوارشة</div>
            <div>📍 ليبيا - طرابلس / النوفلين</div>
            <div>🏢 قطاع الشؤون الإدارية</div>
        </div>
    </div>

    <!-- ===== ACTION BUTTONS ===== -->
    @if($candidate->offer_status == 'pending')
    <div class="action-buttons">
        <form action="{{ route('candidates.updateOfferStatus', $candidate) }}" method="POST" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="offer_status" value="accepted">
            <button type="submit" class="btn-accept" onclick="return confirm('هل أنت متأكد من قبول العرض؟')">
                ✅ قبول العرض
            </button>
        </form>

        <button type="button" class="btn-reject" onclick="openRejectModal()">
            ❌ رفض العرض
        </button>
    </div>
    @endif
</div>

<!-- ===== REJECT MODAL ===== -->
<div class="modal-overlay" id="rejectModal">
    <div class="modal-box">
        <h3>❌ رفض العرض</h3>
        <p style="color: #64748b; margin-bottom: 10px;">الرجاء كتابة سبب الرفض:</p>
        <form action="{{ route('candidates.updateOfferStatus', $candidate) }}" method="POST" id="rejectForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="offer_status" value="rejected">
            <textarea name="rejection_reason" id="rejection_reason" placeholder="اكتب سبب الرفض..." required></textarea>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeRejectModal()">إلغاء</button>
                <button type="submit" class="btn-confirm-reject">تأكيد الرفض</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== PRINT BUTTONS ===== -->
<div class="no-print">
    <button class="btn btn-print" onclick="window.print()">
        🖨️ طباعة العرض / حفظ PDF
    </button>
    <a href="{{ route('candidates.index') }}" class="btn btn-back">
        ↩️ عودة للقائمة
    </a>
</div>

<script>
    function openRejectModal() {
        document.getElementById('rejectModal').classList.add('active');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('active');
    }

    document.getElementById('rejectModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });
</script>

</body>
</html>