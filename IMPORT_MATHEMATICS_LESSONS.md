# How to Add Mathematics JSS1 First Term Lessons

This guide will help you import the 13 weeks of Mathematics lessons for JSS1 First Term into your database.

## File Location
- **SQL File**: `c:\xampp13\htdocs\js1_lss\add_mathematics_jss1_lessons.sql`

## What's Included
✅ **13 Lessons** (Weeks 1-13)
- Week 1: Whole Numbers and Numeration
- Week 2: Basic Operations on Whole Numbers
- Week 3: Fractions
- Week 4: Basic Operations on Fractions
- Week 5: Decimals
- Week 6: Percentages
- Week 7: Lowest Common Multiple (LCM)
- Week 8: Highest Common Factor (HCF)
- Week 9: Indices and Powers
- Week 10: Algebraic Expressions
- Week 11: Simple Equations
- Week 12: Revision (No quiz)
- Week 13: Examination (No quiz)

✅ **Quiz Questions**
- Each lesson (Weeks 1-11) has 4 multiple-choice quiz questions
- Each question has options, correct answer, and explanation
- Total: 44 quiz questions

## Method 1: Using phpMyAdmin (Easiest)

1. **Open phpMyAdmin**
   - Go to: `http://localhost/phpmyadmin`
   - Login with your credentials (default: username: root, no password)

2. **Select your database**
   - Click on `js1_lss_db` in the left sidebar

3. **Go to SQL Tab**
   - Click the "SQL" tab at the top

4. **Open the SQL File**
   - Click "Choose File" or "Browse"
   - Select: `c:\xampp13\htdocs\js1_lss\add_mathematics_jss1_lessons.sql`

5. **Execute**
   - Click "Go" or "Execute" button
   - You should see success messages confirming all lessons and quizzes have been added

## Method 2: Using MySQL Command Line

1. **Open Command Prompt**
   - Press `Win + R`, type `cmd`, press Enter

2. **Navigate to MySQL directory** (if not in PATH)
   - `cd "C:\xampp\mysql\bin"`

3. **Import the SQL file**
   ```
   mysql -u root -p js1_lss_db < "C:\xampp13\htdocs\js1_lss\add_mathematics_jss1_lessons.sql"
   ```
   - If prompted for password, press Enter (default is no password)

4. **Done!**
   - The lessons and quizzes should now be in your database

## Method 3: Using PHP Script (Alternative)

Create a file called `import_lessons.php` in the `js1_lss` folder with this content:

```php
<?php
require_once 'includes/config.php';

// Read the SQL file
$sql_file = file_get_contents('add_mathematics_jss1_lessons.sql');

// Split queries
$queries = array_filter(array_map('trim', explode(';', $sql_file)));

// Execute each query
$success = 0;
$errors = 0;

foreach ($queries as $query) {
    if (!empty($query)) {
        if ($conn->query($query)) {
            $success++;
        } else {
            echo "Error: " . $conn->error . "<br>";
            $errors++;
        }
    }
}

echo "<h2>Import Results</h2>";
echo "<p>Successfully executed: <strong>$success</strong> queries</p>";
if ($errors > 0) {
    echo "<p style='color:red;'>Errors: <strong>$errors</strong></p>";
} else {
    echo "<p style='color:green;'><strong>All lessons and quizzes imported successfully!</strong></p>";
}
?>
```

Then visit: `http://localhost/js1_lss/import_lessons.php`

## Verification

After importing, verify the data:

### Check Lessons in Admin Panel
1. Go to: `http://localhost/js1_lss/admin/lessons.php`
2. Login as admin (username: `admin`, password: `admin123`)
3. You should see all 13 Mathematics lessons listed
4. Click the "?" icon on any lesson to view its quiz questions

### Check Database Directly
In phpMyAdmin:
1. Select database `js1_lss_db`
2. Go to `lessons` table → Click "Browse"
   - You should see 13 new lessons for Mathematics (subject_id = 2)
3. Go to `quizzes` table → Click "Browse"
   - You should see 44 new quiz questions (4 per lesson, weeks 1-11)

## Summary of Added Data

| Week | Topic | Lesson Content | Quiz Questions |
|------|-------|:---:|:---:|
| 1 | Whole Numbers and Numeration | ✓ | 4 |
| 2 | Basic Operations on Whole Numbers | ✓ | 4 |
| 3 | Fractions | ✓ | 4 |
| 4 | Basic Operations on Fractions | ✓ | 4 |
| 5 | Decimals | ✓ | 4 |
| 6 | Percentages | ✓ | 4 |
| 7 | Lowest Common Multiple (LCM) | ✓ | 4 |
| 8 | Highest Common Factor (HCF) | ✓ | 4 |
| 9 | Indices and Powers | ✓ | 4 |
| 10 | Algebraic Expressions | ✓ | 4 |
| 11 | Simple Equations | ✓ | 4 |
| 12 | Revision | ✓ | - |
| 13 | Examination | ✓ | - |

## Adding More Quiz Questions

After importing, you can add more quiz questions through the admin panel:

1. Go to: `http://localhost/js1_lss/admin/quizzes.php`
2. Select a lesson from the dropdown
3. Click "Add Quiz Question"
4. Fill in the question, options, and correct answer
5. Click "Save"

## Troubleshooting

**Error: "Table already exists"**
- This means the lessons table already has some data
- The import will skip existing records

**Error: "Access denied"**
- Check your database connection credentials in `includes/config.php`
- Ensure MySQL is running (XAMPP Control Panel)

**Quizzes not appearing**
- Verify that lesson_id values are correct
- Check that you can see the lessons in the lessons table first

## Need to Reset?

To delete all Mathematics lessons and start over:

```sql
DELETE FROM quizzes WHERE lesson_id IN (
    SELECT lesson_id FROM lessons 
    WHERE subject_id = 2 AND term = 'First Term'
);

DELETE FROM lessons 
WHERE subject_id = 2 AND term = 'First Term';
```

Then reimport the SQL file.
