<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Mathematics Lessons - JS1 LSS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .import-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        .import-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .import-header h1 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .import-header p {
            color: #666;
            margin: 0;
        }
        .import-info {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 14px;
        }
        .import-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        .stat-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #e9ecef;
        }
        .stat-box .number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-box .label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .btn-import {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
        }
        .btn-import:hover {
            background: #764ba2;
        }
        .btn-import:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            display: none;
        }
        .result.success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            display: block;
        }
        .result.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            display: block;
        }
        .result h3 {
            margin-top: 0;
        }
        .details {
            margin-top: 15px;
            font-size: 14px;
        }
        .lesson-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            max-height: 300px;
            overflow-y: auto;
        }
        .lesson-list ol {
            margin: 0;
            padding-left: 20px;
            font-size: 13px;
        }
        .lesson-list li {
            margin: 8px 0;
            color: #555;
        }
        .loading {
            display: none;
            text-align: center;
            margin: 20px 0;
        }
        .loading.show {
            display: block;
        }
        .spinner {
            display: inline-block;
            width: 30px;
            height: 30px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="import-container">
    <div class="import-header">
        <h1>📚 Import Mathematics Lessons</h1>
        <p>JSS1 First Term - Complete Curriculum</p>
    </div>

    <div class="import-info">
        <strong>ℹ️ What will be imported:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>13 complete lessons (Weeks 1-13)</li>
            <li>44 multiple-choice quiz questions</li>
            <li>Learning objectives for each lesson</li>
            <li>Detailed lesson content</li>
        </ul>
    </div>

    <div class="import-stats">
        <div class="stat-box">
            <div class="number">13</div>
            <div class="label">Lessons</div>
        </div>
        <div class="stat-box">
            <div class="number">44</div>
            <div class="label">Quiz Questions</div>
        </div>
    </div>

    <div class="lesson-list">
        <strong>Lessons to be added:</strong>
        <ol>
            <li>Whole Numbers and Numeration</li>
            <li>Basic Operations on Whole Numbers</li>
            <li>Fractions</li>
            <li>Basic Operations on Fractions</li>
            <li>Decimals</li>
            <li>Percentages</li>
            <li>Lowest Common Multiple (LCM)</li>
            <li>Highest Common Factor (HCF)</li>
            <li>Indices and Powers</li>
            <li>Algebraic Expressions</li>
            <li>Simple Equations</li>
            <li>Revision (Week 12)</li>
            <li>Examination (Week 13)</li>
        </ol>
    </div>

    <button class="btn-import" id="importBtn" onclick="startImport()">
        ✅ Import Now
    </button>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p>Importing lessons... Please wait</p>
    </div>

    <div class="result" id="result"></div>
</div>

<script>
function startImport() {
    const btn = document.getElementById('importBtn');
    const loading = document.getElementById('loading');
    const result = document.getElementById('result');
    
    // Disable button and show loading
    btn.disabled = true;
    loading.classList.add('show');
    result.className = 'result';
    result.innerHTML = '';
    
    // Send AJAX request
    fetch('includes/import_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=import_mathematics'
    })
    .then(response => response.json())
    .then(data => {
        loading.classList.remove('show');
        
        if (data.success) {
            result.className = 'result success';
            result.innerHTML = `
                <h3>✅ Import Successful!</h3>
                <div class="details">
                    <p><strong>Lessons Added:</strong> ${data.lessons_count}</p>
                    <p><strong>Quiz Questions Added:</strong> ${data.quizzes_count}</p>
                    <p style="margin-top: 15px; color: #333;">All Mathematics JSS1 First Term lessons have been successfully imported to your database.</p>
                    <p><strong>Next Steps:</strong></p>
                    <ul>
                        <li><a href="admin/lessons.php" style="color: #667eea;">View all lessons in Admin Panel</a></li>
                        <li><a href="admin/quizzes.php" style="color: #667eea;">View and manage quiz questions</a></li>
                        <li>Students can now access these lessons through their dashboard</li>
                    </ul>
                </div>
            `;
            btn.style.background = '#28a745';
            btn.textContent = '✅ Import Complete!';
        } else {
            result.className = 'result error';
            result.innerHTML = `
                <h3>❌ Import Failed</h3>
                <div class="details">
                    <p><strong>Error:</strong> ${data.error || 'Unknown error occurred'}</p>
                    <p>Please try again or check the error logs.</p>
                </div>
            `;
            btn.disabled = false;
            btn.textContent = '❌ Try Again';
        }
    })
    .catch(error => {
        loading.classList.remove('show');
        result.className = 'result error';
        result.innerHTML = `
            <h3>❌ Connection Error</h3>
            <div class="details">
                <p><strong>Error:</strong> ${error.message}</p>
                <p>Make sure your server is running and try again.</p>
            </div>
        `;
        btn.disabled = false;
        btn.textContent = '🔄 Try Again';
    });
}
</script>

</body>
</html>
