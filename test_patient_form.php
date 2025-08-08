<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Form Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-data { background: #f5f5f5; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .instructions { background: #e3f2fd; padding: 15px; border-left: 4px solid #2196f3; margin-bottom: 20px; }
        .success { background: #e8f5e8; color: #2e7d2e; padding: 10px; border-radius: 5px; }
        .test-row { display: flex; justify-content: space-between; margin: 5px 0; }
        .persian { direction: rtl; text-align: right; }
    </style>
</head>
<body>
    <h1>🧪 Patient Form Test Data</h1>
    
    <div class="instructions">
        <h3>📱 Mobile Testing Instructions:</h3>
        <ol>
            <li><strong>Open your DCMIS application on mobile</strong></li>
            <li><strong>Go to Patients page</strong></li>
            <li><strong>Click "Create New Patient" button</strong></li>
            <li><strong>Test the modal scrolling</strong> - you should be able to scroll to the bottom</li>
            <li><strong>Use the test data below</strong> to fill the form</li>
            <li><strong>Test Persian numerals</strong> in age field (۲۵, ۳۰, etc.)</li>
        </ol>
    </div>

    <div class="success">
        ✅ <strong>Database Test Complete:</strong> Successfully added 15 patients using PHP script!<br>
        Total patients in database: <strong>21</strong> (including existing patients)
    </div>

    <h2>📋 Test Data for Manual Form Testing</h2>

    <div class="test-data">
        <h4>Test Patient #1 (English)</h4>
        <div class="test-row"><strong>Full Name:</strong> John Smith</div>
        <div class="test-row"><strong>Surname:</strong> Johnson</div>
        <div class="test-row"><strong>Age:</strong> 25 (try typing: ۲۵)</div>
        <div class="test-row"><strong>Sex:</strong> Male</div>
        <div class="test-row"><strong>Marital Status:</strong> Single</div>
        <div class="test-row"><strong>Phone:</strong> 0701234567</div>
        <div class="test-row"><strong>Blood Type:</strong> O+</div>
        <div class="test-row"><strong>Address:</strong> Kabul, Afghanistan</div>
    </div>

    <div class="test-data persian">
        <h4>Test Patient #2 (Persian/RTL)</h4>
        <div class="test-row"><strong>نام:</strong> محمد حسن</div>
        <div class="test-row"><strong>تخلص:</strong> احمدی</div>
        <div class="test-row"><strong>عمر:</strong> ۳۰ (Persian numerals)</div>
        <div class="test-row"><strong>جنسیت:</strong> Male</div>
        <div class="test-row"><strong>حالت مدنی:</strong> Married</div>
        <div class="test-row"><strong>شماره تماس:</strong> ۰۷۰۹۸۷۶۵۴۳</div>
        <div class="test-row"><strong>گروه خون:</strong> A+</div>
        <div class="test-row"><strong>آدرس:</strong> هرات، افغانستان</div>
    </div>

    <div class="test-data">
        <h4>Test Patient #3 (Mobile Scroll Test)</h4>
        <div class="test-row"><strong>Full Name:</strong> Sarah Williams</div>
        <div class="test-row"><strong>Surname:</strong> Davis</div>
        <div class="test-row"><strong>Age:</strong> 42 (test: ۴۲)</div>
        <div class="test-row"><strong>Sex:</strong> Female</div>
        <div class="test-row"><strong>Marital Status:</strong> Divorced</div>
        <div class="test-row"><strong>Phone:</strong> 0705551234</div>
        <div class="test-row"><strong>Blood Type:</strong> B+</div>
        <div class="test-row"><strong>Address:</strong> Mazar-i-Sharif, Afghanistan - This is a longer address to test how it looks in the form and whether all fields are properly accessible when scrolling on mobile devices</div>
    </div>

    <h2>🧪 What to Test:</h2>
    <div class="test-data">
        <h4>Mobile Modal Scrolling:</h4>
        <ul>
            <li>✅ Can you see the modal completely?</li>
            <li>✅ Can you scroll from top to bottom?</li>
            <li>✅ Can you reach the Cancel and Save buttons?</li>
            <li>✅ Does scrolling work smoothly?</li>
        </ul>

        <h4>Persian Number Conversion:</h4>
        <ul>
            <li>✅ Type ۲۵ in age field → should become 25</li>
            <li>✅ Type ۱۲۳ in age field → should become 123</li>
            <li>✅ Type regular numbers → should work normally</li>
        </ul>

        <h4>Form Functionality:</h4>
        <ul>
            <li>✅ Can you save patients successfully?</li>
            <li>✅ Do validation errors show properly?</li>
            <li>✅ Does the modal close after saving?</li>
            <li>✅ Do new patients appear in the list?</li>
        </ul>

        <h4>RTL Layout:</h4>
        <ul>
            <li>✅ Switch to Persian/Pashto language</li>
            <li>✅ Check if forms are properly right-aligned</li>
            <li>✅ Test Persian numbers in RTL mode</li>
        </ul>
    </div>

    <h2>📊 Test Results Summary:</h2>
    <div class="success">
        <strong>✅ Database Creation Test:</strong> PASSED<br>
        <strong>📱 Mobile Modal Test:</strong> Ready for manual testing<br>
        <strong>🔢 Persian Numbers Test:</strong> Ready for manual testing<br>
        <strong>🌐 RTL Layout Test:</strong> Ready for manual testing<br>
    </div>

    <hr>
    <p><em>Use this data to manually test the patient creation form on your mobile device!</em></p>
</body>
</html>