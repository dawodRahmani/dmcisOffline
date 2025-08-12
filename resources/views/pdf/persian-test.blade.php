<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نمونه PDF فارسی</title>
</head>
<body>
    <div class="persian-text">
        <h1>سیستم مدیریت کلینیک دندانپزشکی</h1>
        
        <h2>اطلاعات بیمار</h2>
        <table border="1" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px;"><strong>نام:</strong></td>
                <td style="padding: 8px;">{{ $patient_name ?? 'محمد رحیمی' }}</td>
                <td style="padding: 8px;"><strong>نام خانوادگی:</strong></td>
                <td style="padding: 8px;">{{ $patient_family ?? 'احمدی' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px;"><strong>تاریخ تولد:</strong></td>
                <td style="padding: 8px;">{{ $birth_date ?? '۱۳۷۰/۰۵/۱۵' }}</td>
                <td style="padding: 8px;"><strong>شماره تماس:</strong></td>
                <td style="padding: 8px;" class="ltr">{{ $phone ?? '0912-345-6789' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px;"><strong>آدرس:</strong></td>
                <td colspan="3" style="padding: 8px;">{{ $address ?? 'تهران، خیابان ولیعصر، پلاک ۱۲۳' }}</td>
            </tr>
        </table>

        <h2>تاریخچه درمان</h2>
        <p>این بخش شامل تمامی درمان‌های انجام شده برای بیمار می‌باشد.</p>
        
        <table border="1" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th style="padding: 8px;">تاریخ</th>
                    <th style="padding: 8px;">نوع درمان</th>
                    <th style="padding: 8px;">دندان</th>
                    <th style="padding: 8px;">هزینه</th>
                    <th style="padding: 8px;">وضعیت</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 8px;">۱۴۰۳/۰۸/۱۲</td>
                    <td style="padding: 8px;">عصب کشی</td>
                    <td style="padding: 8px;" class="ltr">36</td>
                    <td style="padding: 8px;"><span class="number">2,500,000</span> تومان</td>
                    <td style="padding: 8px;">تکمیل شده</td>
                </tr>
                <tr>
                    <td style="padding: 8px;">۱۴۰۳/۰۸/۰۵</td>
                    <td style="padding: 8px;">پر کردن دندان</td>
                    <td style="padding: 8px;" class="ltr">14</td>
                    <td style="padding: 8px;"><span class="number">850,000</span> تومان</td>
                    <td style="padding: 8px;">تکمیل شده</td>
                </tr>
                <tr>
                    <td style="padding: 8px;">۱۴۰۳/۰۷/۲۸</td>
                    <td style="padding: 8px;">جرم‌گیری</td>
                    <td style="padding: 8px;">تمام دندان‌ها</td>
                    <td style="padding: 8px;"><span class="number">1,200,000</span> تومان</td>
                    <td style="padding: 8px;">تکمیل شده</td>
                </tr>
            </tbody>
        </table>

        <h2>یادداشت‌های پزشک</h2>
        <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
            <p>بیمار نیاز به مراجعه مجدد برای کنترل عصب‌کشی دندان ۳۶ دارد. توصیه می‌شود حداکثر تا ۲ هفته آینده مراجعه نماید.</p>
            <p>استفاده از خمیر دندان فلوراید و نخ دندان روزانه توصیه می‌شود.</p>
        </div>

        <h2>نسخه دارویی</h2>
        <ol style="padding-right: 20px;">
            <li>ایبوپروفن ۴۰۰ میلی‌گرم - ۳ بار در روز (۵ روز)</li>
            <li>آموکسی‌سیلین ۵۰۰ میلی‌گرم - ۳ بار در روز (۷ روز)</li>
            <li>دهان‌شویه ضدباکتری - ۲ بار در روز</li>
        </ol>

        <hr style="margin: 30px 0;">

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p><strong>تاریخ صدور:</strong> {{ $issue_date ?? '۱۴۰۳/۰۸/۱۲' }}</p>
                <p><strong>شماره پرونده:</strong> <span class="number">{{ $file_number ?? '12345' }}</span></p>
            </div>
            <div style="text-align: center;">
                <p>امضای پزشک معالج</p>
                <br><br>
                <p>دکتر {{ $doctor_name ?? 'علی احمدی' }}</p>
                <p>متخصص دندانپزشکی</p>
            </div>
        </div>

        <div style="margin-top: 40px; text-align: center; font-size: 12px; color: #666;">
            <p>کلینیک دندانپزشکی {{ $clinic_name ?? 'نور' }}</p>
            <p>آدرس: {{ $clinic_address ?? 'تهران، خیابان آزادی، پلاک ۴۵۶' }}</p>
            <p>تلفن: <span class="ltr">{{ $clinic_phone ?? '021-1234-5678' }}</span></p>
        </div>
    </div>
</body>
</html>